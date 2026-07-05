@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <!-- Sidebar -->
    <div class="col-span-1">
        <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden flex flex-col">
            <a href="{{ route('warga.dashboard') }}" class="px-4 py-3 text-gray-700 hover:bg-green-50 text-sm transition">🏠 Dashboard</a>
            <a href="{{ route('warga.surat.create') }}" class="px-4 py-3 bg-green-600 text-white font-semibold text-sm">✍️ Ajukan Surat Baru</a>
            <a href="{{ route('warga.surat.index') }}" class="px-4 py-3 text-gray-700 hover:bg-green-50 text-sm border-t border-gray-200 transition">📑 Riwayat Pengajuan</a>
        </div>
    </div>

    <!-- Form Area -->
    <div class="col-span-1 md:col-span-3">
        <div class="bg-white p-6 rounded-xl shadow border border-gray-200">
            <h4 class="text-xl font-bold text-green-700 mb-6">✨ Buat Permohonan Surat Baru</h4>

            <form action="{{ route('warga.surat.store') }}" method="POST">
                @csrf

                <!-- Pilih jenis surat -->
                <label for="jenis_surat">Jenis Surat</label>
                <select id="jenis_surat" name="jenis_surat" class="border rounded p-2 w-full" required>
                    <option value="">-- Pilih Jenis Surat --</option>
                    <option value="SKCK">SKCK</option>
                    <option value="Kematian">Surat Kematian</option>
                    <option value="Domisili">Surat Domisili</option>
                    <option value="Usaha">Surat Usaha</option>
                    <option value="Satu Nama">Surat Keterangan Satu Nama</option>
                </select>
            
                <!-- Field dinamis -->
                <div id="form-fields" class="mt-4"></div>

                <!-- Field keperluan -->
                <div class="mt-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">📝 Deskripsi Lengkap Keperluan</label>
                    <textarea name="keperluan" rows="5" class="w-full p-2.5 border rounded-lg text-sm focus:ring-2 focus:ring-green-500 focus:outline-none" placeholder="Tuliskan alasan pengajuan secara detail. Contoh: Sebagai lampiran persyaratan pendaftaran kerja BUMN." required></textarea>
                    @error('keperluan')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol -->
                <div class="flex items-center space-x-3 pt-4">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold py-2 px-5 rounded-lg shadow transition">
                        🚀 Kirim Pengajuan
                    </button>
                    <a href="{{ route('warga.dashboard') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium py-2 px-4 rounded-lg border border-gray-200">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
