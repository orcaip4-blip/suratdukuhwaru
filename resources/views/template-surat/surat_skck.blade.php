<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat {{ strtoupper($surat->jenis_surat) }}</title>
</head>
<body>
    <h2 style="text-align:center;">SURAT KETERANGAN {{ strtoupper($surat->jenis_surat) }}</h2>
    <p>Nomor: {{ $nomor }}</p>
    <p>Nama: {{ $surat->user->name }}</p>
    <p>NIK: {{ $surat->user->nik }}</p>
    <p>Keperluan: {{ $surat->keperluan }}</p>
    <br>
    <p>Purwokerto, {{ now()->translatedFormat('d F Y') }}</p>
    <p><strong>Staff Desa</strong></p>
    
</body>
</html>
