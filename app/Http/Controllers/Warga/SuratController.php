<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SuratController extends Controller
{
    // Halaman daftar surat milik warga
    public function index()
    {
        $surats = Surat::where('user_id', Auth::id())->latest()->get();
        return view('warga.surat.index', compact('surats'));
    }

    // Halaman form pengajuan surat
    public function create()
    {
        return view('warga.surat.create');
    }

    // Simpan pengajuan surat
    public function store(Request $request)
    {
        // Validasi umum
        $request->validate([
            'jenis_surat' => 'required|string',
            'keperluan'   => 'required|string|max:255',
        ]);

        // Validasi tambahan sesuai jenis surat
        switch ($request->jenis_surat) {
            case 'SKCK':
                $request->validate(['nama_pemohon' => 'required|string|max:255']);
                break;
            case 'Kematian':
                $request->validate([
                    'nama_meninggal' => 'required|string|max:255',
                    'nama_pelapor'   => 'required|string|max:255',
                ]);
                break;
            case 'Domisili':
                $request->validate([
                    'nama_pemohon'    => 'required|string|max:255',
                    'alamat_domisili' => 'required|string|max:255',
                ]);
                break;
            case 'Usaha':
                $request->validate([
                    'nama_usaha' => 'required|string|max:255',
                    'jenis_usaha'=> 'required|string|max:255',
                ]);
                break;
            case 'Satu Nama':
                $request->validate([
                    'nama_lengkap' => 'required|string|max:255',
                    'nama_alias'   => 'required|string|max:255',
                ]);
                break;
        }

        // Simpan data surat ke database
        Surat::create([
            'user_id'        => Auth::id(),
            'jenis_surat'    => $request->jenis_surat,
            'keperluan'      => $request->keperluan,
            'nama_pemohon'   => $request->nama_pemohon ?? null,
            'nama_meninggal' => $request->nama_meninggal ?? null,
            'nama_pelapor'   => $request->nama_pelapor ?? null,
            'alamat_domisili'=> $request->alamat_domisili ?? null,
            'nama_usaha'     => $request->nama_usaha ?? null,
            'jenis_usaha'    => $request->jenis_usaha ?? null,
            'nama_lengkap'   => $request->nama_lengkap ?? null,
            'nama_alias'     => $request->nama_alias ?? null,
            'status'         => 'pending',
        ]);

        return redirect()->route('warga.surat.index')->with('success', 'Surat berhasil diajukan!');
    }

    // Cetak surat (hanya jika sudah disetujui staff)
    public function cetak($id)
    {
        $surat = Surat::where('user_id', Auth::id())->findOrFail($id);

        if ($surat->status !== 'approved') {
            return redirect()->back()->with('error', 'Surat belum disetujui oleh Staff, belum bisa dicetak.');
        }

        // Mapping view template sesuai jenis surat
        $viewName = match ($surat->jenis_surat) {
            'SKCK'     => 'template-surat.skck',
            'Kematian' => 'template-surat.kematian',
            'Usaha'    => 'template-surat.usaha',
            'Domisili' => 'template-surat.domisili',
            'Satu Nama'=> 'template-surat.satu_nama',
        };

        return view($viewName, compact('surat'));
    }

    // Download PDF surat (jika sudah disetujui staff)
    public function download($id)
    {
        $surat = Surat::where('user_id', Auth::id())->findOrFail($id);

        if ($surat->status !== 'approved' || !$surat->file_pdf) {
            return redirect()->back()->with('error', 'File PDF dari Staff belum tersedia.');
        }

        $path = Storage::disk('public')->path($surat->file_pdf);
        $namaFile = 'Surat-' . str_replace(' ', '-', $surat->jenis_surat) . '-' . $surat->id . '.pdf';

        return response()->download($path, $namaFile);
    }
}
