<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class SuratController extends Controller
{
    public function index()
    {
        // Menampilkan seluruh riwayat berkas masuk
        $surats = Surat::with('user')->latest()->get();
        return view('staff.dashboard', compact('surats'));
    }

    // ACC otomatis generate PDF dari template surat
    public function approve($id)
    {
        $surat = Surat::findOrFail($id);

        // Auto-numbering logic
        $count = Surat::where('jenis_surat', $surat->jenis_surat)
            ->whereYear('created_at', now()->year)
            ->where('status', 'approved')
            ->count() + 1;

        $bulanRomawi = [1 => 'I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];

        $nomor = str_pad($count, 3, '0', STR_PAD_LEFT)
            . '/' . strtoupper(str_replace(' ', '', $surat->jenis_surat))
            . '/' . $bulanRomawi[now()->month]
            . '/' . now()->year;

        // Tentukan template sesuai jenis surat
        switch ($surat->jenis_surat) {
            case 'SKCK':     $template = 'surat.skck'; break;
            case 'Domisili': $template = 'surat.domisili'; break;
            case 'Usaha':    $template = 'surat.usaha'; break;
            case 'Kematian': $template = 'surat.kematian'; break;
            default:
                throw new \Exception("Template surat tidak ditemukan untuk jenis: " . $surat->jenis_surat);
        }

        // Generate PDF dari Blade template
        $pdf = Pdf::loadView($template, compact('surat','nomor'));

        $fileName = 'surat_' . $surat->id . '.pdf';
        $path = 'surat_acc/' . $fileName;

        // Simpan ke storage/app/public/surat_acc
        Storage::disk('public')->put($path, $pdf->output());

        // Update surat
        $surat->update([
            'status' => 'approved',
            'nomor_surat' => $nomor,
            'file_pdf' => $path,
            'catatan_admin' => null
        ]);

        return redirect()->back()->with('success', 'Surat berhasil di-ACC dan PDF otomatis dibuat! Nomor: ' . $nomor);
    }

    // Tambahan: staff bisa download/print PDF lewat route
    public function downloadPdf($id)
    {
        $surat = Surat::findOrFail($id);
        $path = storage_path('app/public/' . $surat->file_pdf);

        if (!file_exists($path)) {
            abort(404, 'File PDF tidak ditemukan');
        }

        // tampilkan di browser (print-friendly)
        return response()->file($path);

        // kalau mau langsung download:
        // return response()->download($path);
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:255'
        ]);

        $surat = Surat::findOrFail($id);

        $surat->update([
            'status' => 'rejected',
            'catatan_admin' => $request->catatan_admin,
            'file_pdf' => null,
            'nomor_surat' => null
        ]);

        return redirect()->back()->with('success', 'Surat berhasil ditolak.');
    }
}
