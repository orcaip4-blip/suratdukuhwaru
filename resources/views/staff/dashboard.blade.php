@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded-xl shadow border border-gray-200">
    <!-- Section Title -->
    <div class="flex flex-col sm:flex-row justify-between sm:items-center mb-6 gap-3">
        <h3 class="text-xl font-bold text-green-700 flex items-center">📊 Monitor Berkas Pengajuan Masuk (Staff)</h3>
        <span class="inline-block bg-green-600 text-white text-xs font-bold px-3 py-1.5 rounded-full self-start shadow-sm">
            Total Antrean: {{ $surats->count() }} Surat
        </span>
    </div>

    <!-- Data Table Panel -->
    <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 text-xs sm:text-sm">
            <thead class="bg-green-600 text-white uppercase text-xs font-semibold tracking-wider">
                <tr>
                    <th class="px-4 py-3 text-left">Warga Pemohon</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-left">Jenis Surat</th>
                    <th class="px-4 py-3 text-left">Keperluan Alasan</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-center" style="min-width: 220px;">Tindakan / Validasi Petugas</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white text-gray-700">
                @forelse($surats as $surat)
                <tr class="hover:bg-green-50 transition">
                    <td class="px-4 py-4 whitespace-nowrap">
                        <span class="block font-bold text-gray-900 text-sm">{{ $surat->user->name }}</span>
                        <span class="block text-xs text-gray-400 font-medium">NIK: {{ $surat->user->nik }}</span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-xs text-gray-500">{{ $surat->created_at->format('d M Y - H:i') }}</td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        <span class="bg-gray-100 text-gray-800 font-semibold px-2 py-1 rounded text-xs border border-gray-200 shadow-sm">{{ $surat->jenis_surat }}</span>
                    </td>
                    <td class="px-4 py-4 max-w-xs break-words text-xs sm:text-sm">{{ $surat->keperluan }}</td>
                    <td class="px-4 py-4 text-center whitespace-nowrap">
                        @if($surat->status === 'pending')
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800">⏳ Pending</span>
                        @elseif($surat->status === 'approved')
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">✅ Approved</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">❌ Rejected</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-center">
                        @if($surat->status === 'pending')
                            <!-- Tombol ACC langsung tanpa upload PDF -->
                            <form action="{{ route('staff.surat.approve', $surat->id) }}" method="POST" class="mb-2">
                                @csrf
                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-2 px-3 rounded shadow transition text-center flex items-center justify-center gap-1" onclick="return confirm('Setujui pengajuan ini dan buat PDF otomatis?')">
                                    ✅ ACC & Buat PDF
                                </button>
                            </form>

                            <!-- Form Validasi Pembatalan/Reject Berkas Permohonan -->
                            <form action="{{ route('staff.surat.reject', $surat->id) }}" method="POST" class="p-3 border rounded-lg bg-gray-50 border-gray-200 text-left">
                                @csrf
                                <div class="flex items-center space-x-2">
                                    <input type="text" name="catatan_admin" class="w-full p-1.5 border text-xs bg-white rounded focus:outline-none" placeholder="Alasan berkas ditolak..." required>
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-1.5 px-3 rounded transition shadow">
                                        Tolak
                                    </button>
                                </div>
                            </form>
                        @elseif($surat->status === 'approved')
                            <div class="flex flex-col gap-2">
                                <div class="p-2 bg-green-100 border border-green-200 rounded text-xs font-medium text-green-800">
                                    ✅ Selesai No: {{ $surat->nomor_surat }}
                                </div>
                                <a href="{{ asset('storage/' . $surat->file_pdf) }}" target="_blank"
                                   class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-1.5 px-3 rounded shadow transition inline-block">
                                    📥 Download PDF
                                </a>
                            </div>
                        @else
                            <div class="p-2 bg-red-100 border border-red-200 rounded text-xs italic text-red-800 font-medium">
                                ❌ Ditolak, Alasan: {{ $surat->catatan_admin }}
                            </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-400 font-medium">Belum ada pengajuan dokumen dari warga manapun.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
