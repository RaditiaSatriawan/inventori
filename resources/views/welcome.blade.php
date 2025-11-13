<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventori Barang - Aplikasi Manajemen Barang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <!-- Header -->
    <header class="flex justify-between items-center px-6 py-4 bg-white shadow-sm">
        <h1 class="text-xl font-bold text-blue-600">Inventori Barang</h1>
        <nav class="flex items-center gap-4">
            <a href="#fitur" class="text-gray-600 hover:text-blue-600">Fitur</a>
            <a href="#tentang" class="text-gray-600 hover:text-blue-600">Tentang</a>

            @auth
                <a href="{{ route('items.index') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="text-blue-600 border border-blue-600 px-4 py-2 rounded-lg hover:bg-blue-50 transition">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    Register
                </a>
            @endauth
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="px-8 py-20 text-center bg-gradient-to-b from-white to-gray-100">
        <h2 class="text-4xl font-extrabold text-gray-900 mb-4">Kelola Barang Lebih Mudah dan Cepat</h2>
        <p class="text-gray-600 text-lg max-w-2xl mx-auto mb-8">
            Inventori Barang membantu Anda mencatat, memantau, dan mengelola stok barang dengan efisien.
        </p>
        <div class="flex justify-center gap-4">
            <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                Mulai Sekarang
            </a>
            <a href="#fitur" class="border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-100 transition">
                Lihat Fitur
            </a>
        </div>
    </section>

    <!-- Fitur Section -->
    <section id="fitur" class="px-6 py-16 max-w-6xl mx-auto">
        <h3 class="text-2xl font-bold text-center text-gray-900 mb-10">Fitur Unggulan</h3>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="text-3xl mb-3">📦</div>
                <h4 class="font-semibold text-lg mb-2">Manajemen Barang</h4>
                <p class="text-gray-600 text-sm">
                    Tambah, ubah, dan hapus barang dengan mudah. Semua data tersimpan aman dan rapi.
                </p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="text-3xl mb-3">👥</div>
                <h4 class="font-semibold text-lg mb-2">Kelola Pengguna</h4>
                <p class="text-gray-600 text-sm">
                    Admin dapat mengatur pengguna, menetapkan peran, dan memantau aktivitas login.
                </p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="text-3xl mb-3">📊</div>
                <h4 class="font-semibold text-lg mb-2">Laporan & Statistik</h4>
                <p class="text-gray-600 text-sm">
                    Dapatkan informasi cepat tentang stok, barang masuk/keluar, dan data ringkas lainnya.
                </p>
            </div>
        </div>
    </section>

    <!-- Tentang -->
    <section id="tentang" class="bg-white border-t py-16 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <h3 class="text-2xl font-bold mb-4">Tentang Aplikasi</h3>
            <p class="text-gray-600 leading-relaxed">
                Aplikasi Inventori Barang dibuat menggunakan <span class="font-semibold">Laravel</span> dan <span class="font-semibold">Tailwind CSS</span> 
                untuk membantu pengelolaan stok secara efisien dan mudah.  
                Cocok digunakan untuk toko, gudang, sekolah, atau instansi yang ingin mendigitalisasi sistem inventarisasi.
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-6 text-center text-gray-500 text-sm border-t">
        © {{ date('Y') }} Inventori Barang. Dibuat dengan ❤️ menggunakan Laravel.
    </footer>

</body>
</html>
