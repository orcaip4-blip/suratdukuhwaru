<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Keterangan Domisili</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 p-6">

    <div class="max-w-4xl mx-auto mb-6 flex justify-end print:hidden">
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow transition">
            🖨️ Print / Simpan PDF
        </button>
    </div>

    <div class="max-w-3xl mx-auto bg-white p-12 border border-gray-300 shadow-sm rounded">
        <!-- KOP SURAT -->
        <div class="text-center border-b-4 border-double border-black pb-4 mb-6">
            <h1 class="text-xl font-bold uppercase">Pemerintah Kabupaten Bekasi</h1>
            <h2 class="text-lg font-bold uppercase">Kecamatan Cikarang Pusat</h2>
            <h3 class="text-2xl font-extrabold uppercase text-green-800">Kantor Kepala Desa Dukuhwaru</h3>
            <p class="text-xs italic text-gray-500 mt-1">Jl. Raya Esurat No. 12, Kode Pos 17530</p>
        </div>

        <!-- JUDUL -->
        <div class="text-center mb-8">
            <h4 class="text-lg font-bold uppercase underline">SURAT KETERANGAN DOMISILI</h4>
            <p class="text-sm text-gray-700">Nomor: W.026 / DOM / ______ / 2026</p>
        </div>

        <!-- ISI -->
        <div class="text-sm leading-relaxed space-y-6">
            <p>Pemerintah Desa Dukuhwaru dengan ini menerangkan dengan sebenarnya bahwa individu yang datanya tertulis di bawah ini:</p>

            <table class="w-full ml-4">
                <tr>
                    <td class="w-40 py-2">Nama Warga</td>
                    <td>: .....................................................................................................</td>
                </tr>
                <tr>
                    <td class="py-2">NIK / No. KTP</td>
                    <td>: .....................................................................................................</td>
                </tr>
                <tr>
                    <td class="py-2">Status Pernikahan</td>
                    <td>: .....................................................................................................</td>
                </tr>
                <tr>
                    <td class="py-2">Alamat Asal</td>
                    <td>: .....................................................................................................</td>
                </tr>
            </table>

            <p>Adalah benar merupakan warga yang saat ini bertempat tinggal dan berdomisili sah di wilayah hukum Desa Dukuhwaru. Surat keterangan ini diterbitkan guna keperluan:</p>
            <div class="bg-gray-50 border p-4 rounded italic text-gray-700">
                "{{ $surat->keperluan }}"
            </div>

            <p>Demikian surat keterangan domisili ini diberikan agar dapat dipergunakan dengan penuh tanggung jawab.</p>
        </div>

        <!-- TANDA TANGAN -->
        <div class="mt-20 flex justify-end text-sm">
            <div class="text-center w-64 space-y-20">
                <div>
                    <p>Bekasi, ________________ 2026</p>
                    <p class="font-bold">Kepala Desa Dukuhwaru</p>
                </div>
                <div>
                    <p class="font-bold underline">_______________________</p>
                </div>
            </div>
        </div>
    </div>

</body>

</html>