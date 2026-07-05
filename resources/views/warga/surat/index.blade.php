@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <!-- Sidebar -->
    <div class="col-span-1">
        <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden flex flex-col">
            <a href="{{ route('warga.dashboard') }}" class="px-4 py-3 text-gray-700 hover:bg-green-50 text-sm transition">🏠 Dashboard</a>
            <a href="{{ route('warga.surat.create') }}" class="px-4 py-3 text-gray-700 hover:bg-green-50 text-sm border-t border-gray-200 transition">✍️ Ajukan Surat Baru</a>
            <a href="{{ route('warga.surat.index') }}" class="px-4 py-3 bg-green-600 text-white font-semibold text-sm">📑 Riwayat Pengajuan</a>
        </div>
    </div>

    <!-- Data Table -->
    <div class="col-span-1 md:col-span-3">
        <div class="bg-white p-6 rounded-xl shadow border border-gray-200">
            <h4 class="text-xl font-bold text-green-700 mb-6">📜 Log Riwayat Permohonan Berkas</h4>

            <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 text-xs sm:text-sm">
                    <thead class="bg-green-50 text-green-700 uppercase text-xs font-semibold tracking-wider">
                        <tr>
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            <th class="px-4 py-3 text-left">Jenis Surat</th>
                            <th class="px-4 py-3 text-left">Alasan Keperluan</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-left">Koreksi Staff</th>
                            <th class="px-4 py-3 text-center">Aksi Berkas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white text-gray-700">
                        @forelse($surats as $surat)
                        <tr class="hover:bg-green-50 transition">
                            <td class="px-4 py-4 whitespace-nowrap text-xs text-gray-500">{{ $surat->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-4 font-bold text-gray-900 whitespace-nowrap">{{ $surat->jenis_surat }}</td>
                            <td class="px-4 py-4 max-w-xs break-words">{{ $surat->keperluan }}</td>
                            <td class="px-4 py-4 text-center whitespace-nowrap">
                                @if($surat->status === 'pending')
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">⏳ Pending</span>
                                @elseif($surat->status === 'approved')
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">✅ Approved</span>
                                @else
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800">❌ Rejected</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-xs italic text-gray-500">{{ $surat->catatan_admin ?? '-' }}</td>
                            <td class="px-4 py-4 text-center whitespace-nowrap space-y-1 sm:space-y-0 sm:space-x-1">
                                @if($surat->status === 'approved')
                                <!-- Tombol Opsional: Download jika ada file PDF fisik dari staff -->
                                @if($surat->file_pdf)
                                <a href="{{ route('warga.surat.download', $surat->id) }}" class="inline-flex items-center px-2.5 py-1.5 bg-green-600 text-white rounded text-xs font-semibold shadow hover:bg-green-700 transition">
                                    📥 PDF Staff
                                </a>
                                @endif
                                @else
                                <span class="text-gray-400 text-xs italic">Belum tersedia</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-400">Anda belum pernah mengirim permohonan surat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection