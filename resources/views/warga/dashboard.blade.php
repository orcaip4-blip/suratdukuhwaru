@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <!-- Sidebar -->
    <div class="col-span-1">
        <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden flex flex-col">
            <a href="{{ route('warga.dashboard') }}" class="px-4 py-3 bg-green-600 text-white font-semibold text-sm">🏠 Dashboard</a>
            <a href="{{ route('warga.surat.create') }}" class="px-4 py-3 text-gray-700 hover:bg-green-50 text-sm border-t border-gray-100 transition">✍️ Ajukan Surat Baru</a>
            <a href="{{ route('warga.surat.index') }}" class="px-4 py-3 text-gray-700 hover:bg-green-50 text-sm border-t border-gray-100 transition">📑 Riwayat Pengajuan</a>
        </div>
    </div>

    <!-- Content -->
    <div class="col-span-1 md:col-span-3 space-y-6">
        <div class="bg-white p-6 rounded-xl shadow border border-gray-200">
            <h3 class="text-2xl font-bold text-green-700 mb-2">Selamat Datang di Portal E‑Surat Digital!👋</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
                Melalui sistem ini, Anda dapat mengurus dokumen birokrasi kependudukan secara mandiri dari rumah tanpa perlu repot antre panjang di kantor desa/kelurahan.
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow border border-gray-200">
            <h5 class="text-lg font-bold text-gray-800 mb-4">📌 Panduan Penggunaan Layanan:</h5>
            <ol class="list-decimal list-inside space-y-3 text-gray-600 text-sm leading-relaxed">
                <li>Klik tombol <span class="font-semibold text-green-600">"Ajukan Surat Baru"</span> pada menu navigasi kiri.</li>
                <li>Pilih jenis klasifikasi surat pelayanan yang diinginkan.</li>
                <li>Tulis deskripsi alasan keperluan permohonan surat secara jelas dan valid.</li>
                <li>Kirim berkas, lalu pantau perkembangan dokumen di halaman <span class="font-semibold text-green-600">"Riwayat Pengajuan"</span>.</li>
                <li>Jika status berubah menjadi <span class="font-semibold text-green-600">Approved</span>, tombol cetak PDF fisik asli instansi otomatis aktif.</li>
            </ol>
        </div>
    </div>
</div>
@endsection