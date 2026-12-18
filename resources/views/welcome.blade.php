<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sistem Informasi RT</title>

        <!-- Fonts & Tailwind CSS (menggunakan Vite / CDN) -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-50 font-sans antialiased min-h-screen flex flex-col justify-between">

        <!-- Header / Navigasi Atas -->
        <header class="max-w-7xl mx-auto w-full px-6 py-6 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-purple-600 to-blue-600 flex items-center justify-center text-white font-black text-xl shadow-md">
                    RT
                </div>
                <span class="font-extrabold text-xl text-gray-800 tracking-tight">Portal Warga RT</span>
            </div>

            <div>
                @if (Route::has('login'))
                    <div class="space-x-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="font-bold text-sm bg-purple-700 text-white px-5 py-2.5 rounded-xl shadow-md hover:bg-purple-800 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="font-bold text-sm text-gray-700 hover:text-purple-700 px-4 py-2 transition">Masuk</a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="font-bold text-sm bg-purple-700 hover:bg-purple-800 text-white px-5 py-2.5 rounded-xl shadow-lg shadow-purple-600/20 transition">Daftar Akun</a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </header>

        <!-- Hero Section Utama -->
        <main class="max-w-7xl mx-auto px-6 py-10 w-full">
            <div class="bg-gradient-to-r from-purple-700 via-pink-600 to-blue-600 rounded-3xl shadow-2xl p-10 md:p-16 text-white relative overflow-hidden flex flex-col md:flex-row items-center justify-between">
                
                <!-- Efek Blur Dekoratif -->
                <div class="absolute -right-10 -bottom-10 w-72 h-72 bg-white opacity-10 rounded-full blur-3xl"></div>
                <div class="absolute -left-10 -top-10 w-72 h-72 bg-purple-400 opacity-20 rounded-full blur-3xl"></div>

                <!-- Teks Kiri -->
                <div class="relative z-10 max-w-xl mb-8 md:mb-0">
                    <span class="bg-white/20 text-white text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider backdrop-blur-md">Layanan Mandiri Warga</span>
                    <h1 class="text-4xl md:text-5xl font-black mt-4 mb-4 leading-tight">Selamat Datang di Portal Layanan RT</h1>
                    <p class="text-pink-100 text-base md:text-lg mb-8 leading-relaxed">
                        Kemudahan dalam mengurus administrasi surat menyurat, penyampaian aspirasi atau pengaduan, serta transparansi iuran warga secara real-time.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-white text-purple-700 font-extrabold px-6 py-3 rounded-2xl shadow-lg hover:bg-gray-100 transition">Buka Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="bg-white text-purple-700 font-extrabold px-6 py-3.5 rounded-2xl shadow-xl hover:bg-gray-100 transition">Masuk ke Akun</a>
                            <a href="{{ route('register') }}" class="bg-purple-900/40 border border-white/30 text-white font-extrabold px-6 py-3.5 rounded-2xl backdrop-blur-md hover:bg-purple-900/60 transition">Daftar Warga Baru</a>
                        @endauth
                    </div>
                </div>

                <!-- Ikon / Ilustrasi Kanan -->
                <div class="relative z-10 grid grid-cols-2 gap-4 w-full md:w-auto">
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 p-6 rounded-3xl text-center shadow-lg">
                        <div class="text-3xl mb-2">📄</div>
                        <h4 class="font-bold text-sm">Surat Online</h4>
                        <p class="text-xs text-purple-200 mt-1">Ajukan kapan saja</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 p-6 rounded-3xl text-center shadow-lg">
                        <div class="text-3xl mb-2">💬</div>
                        <h4 class="font-bold text-sm">Pengaduan</h4>
                        <p class="text-xs text-purple-200 mt-1">Cepat & Transparan</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 p-6 rounded-3xl text-center shadow-lg">
                        <div class="text-3xl mb-2">💰</div>
                        <h4 class="font-bold text-sm">Iuran Warga</h4>
                        <p class="text-xs text-purple-200 mt-1">Catatan akurat</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 p-6 rounded-3xl text-center shadow-lg">
                        <div class="text-3xl mb-2">👥</div>
                        <h4 class="font-bold text-sm">Data Warga</h4>
                        <p class="text-xs text-purple-200 mt-1">Terverifikasi RT</p>
                    </div>
                </div>

            </div>
        </main>

        <!-- Footer -->
        <footer class="max-w-7xl mx-auto w-full px-6 py-8 text-center text-sm text-gray-400 border-t border-gray-100">
            &copy; {{ date('Y') }} Sistem Informasi RT. Dibuat untuk kemudahan warga.
        </footer>

    </body>
</html>