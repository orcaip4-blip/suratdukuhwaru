<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Satu Nama</title>
    <style>
        body { font-family: "Times New Roman", serif; font-size: 12pt; line-height: 1.6; }
        h2 { text-align: center; text-decoration: underline; margin-bottom: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .content { margin: 0 40px; }
        .signature { margin-top: 60px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <p><strong>PEMERINTAH DESA {{ strtoupper(config('app.village_name', 'DUKUHWARU')) }}</strong></p>
        <p><strong>KECAMATAN {{ strtoupper(config('app.district_name', 'DUKUHWARU')) }}</strong></p>
        <p><strong>KABUPATEN {{ strtoupper(config('app.regency_name', 'TEGAL')) }}</strong></p>
        <hr>
    </div>

    <h2>SURAT KETERANGAN SATU NAMA</h2>
    <p style="text-align:center;">Nomor: {{ $nomor }}</p>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini, Kepala Desa {{ config('app.village_name', 'Dukuhwaru') }}, Kecamatan {{ config('app.district_name', 'Dukuhwaru') }}, Kabupaten {{ config('app.regency_name', 'Tegal') }}, menerangkan bahwa:</p>

        <table style="margin-left:20px;">
            <tr><td>Nama</td><td>: {{ $surat->user->name }}</td></tr>
            <tr><td>NIK</td><td>: {{ $surat->user->nik }}</td></tr>
            <tr><td>Alamat</td><td>: {{ $surat->user->alamat }}</td></tr>
        </table>

        <p>Adalah benar warga Desa {{ config('app.village_name', 'Dukuhwaru') }} yang bersangkutan mengajukan permohonan Surat Keterangan Catatan Kepolisian (SKCK) untuk keperluan:</p>
        <p style="margin-left:20px;"><em>{{ $surat->keperluan }}</em></p>

        <p>Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="signature">
        <p>{{ config('app.village_name', 'Dukuhwaru') }}, {{ now()->translatedFormat('d F Y') }}</p>
        <p><strong>Kepala Desa {{ config('app.village_name', 'Dukuhwaru') }}</strong></p>
        <br><br><br>
        <p><u>(........................................)</u></p>
    </div>
</body>
</html>
