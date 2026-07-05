<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Surat Desa</title>
   
    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-green-700 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <span class="font-bold text-xl tracking-wider">🌿 E-SURAT DESA</span>
                </div>

                <!-- User Info + Logout -->
                <div class="flex items-center space-x-4 text-sm font-medium">
                    <span class="bg-green-800 px-3 py-1.5 rounded-md">
                        {{ Auth::user()->name ?? 'Akun Demo' }} ({{ strtoupper(Auth::user()->role ?? 'Warga') }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-md transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Flash Alerts -->
        @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow-sm font-medium">
            ✅ {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg shadow-sm font-medium">
            ❌ {{ session('error') }}
        </div>
        @endif

        @if($errors->any())
        <div class="mb-6 p-4 bg-yellow-100 border border-yellow-400 text-yellow-700 rounded-lg shadow-sm text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Tempat script tambahan dari child view -->
     @push('scripts')
<script>
document.getElementById('jenis_surat').addEventListener('change', function() {
    let jenis = this.value;
    let fields = '';

    if (jenis === 'SKCK') {
        fields = `<label>Nama Pemohon</label>
                  <input type="text" name="nama_pemohon" class="border rounded p-2 w-full" required>`;
    } else if (jenis === 'Kematian') {
        fields = `<label>Nama Almarhum</label>
                  <input type="text" name="nama_meninggal" class="border rounded p-2 w-full" required>
                  <label>Nama Pelapor</label>
                  <input type="text" name="nama_pelapor" class="border rounded p-2 w-full" required>`;
    } else if (jenis === 'Domisili') {
        fields = `<label>Nama Pemohon</label>
                  <input type="text" name="nama_pemohon" class="border rounded p-2 w-full" required>
                  <label>Alamat Domisili</label>
                  <input type="text" name="alamat_domisili" class="border rounded p-2 w-full" required>`;
    } else if (jenis === 'Usaha') {
        fields = `<label>Nama Pemilik Usaha</label>
                  <input type="text" name="nama_usaha" class="border rounded p-2 w-full" required>
                  <label>Jenis Usaha</label>
                  <input type="text" name="jenis_usaha" class="border rounded p-2 w-full" required>`;
    } else if (jenis === 'Satu Nama') {
        fields = `<label>Nama Lengkap</label>
                  <input type="text" name="nama_lengkap" class="border rounded p-2 w-full" required>
                  <label>Alias / Nama Lain</label>
                  <input type="text" name="nama_alias" class="border rounded p-2 w-full" required>`;
    }

    document.getElementById('form-fields').innerHTML = fields;
});
</script>
@endpush
    @stack('scripts')

</body>
</html>
