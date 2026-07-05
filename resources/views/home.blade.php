<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem E‑Surat Desa Dukuhwaru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-green-700 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between h-16 items-center">
            <span class="font-bold text-xl tracking-wider">🌿 E‑SURAT DESA</span>
           
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-4 py-12 text-center">
        <h1 class="text-3xl font-bold text-green-700">Selamat Datang di Sistem E‑Surat Desa Dukuhwaru</h1>
        <p class="mt-4 text-gray-700">Layanan surat menyurat online untuk warga dan staff desa.</p>
        <div class="mt-6 space-x-4">
            <a href="{{ route('login') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">Masuk</a>
            <a href="{{ route('register') }}" class="bg-gray-200 hover:bg-gray-300 text-green-700 px-4 py-2 rounded-md">Daftar</a>
        </div>
    </section>

</body>
</html>
