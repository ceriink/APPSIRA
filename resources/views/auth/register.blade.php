<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Warga — SIMDES</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
<div class="min-h-screen grid md:grid-cols-2">

    {{-- Panel Kiri: Tema Hijau Desa --}}
    <div class="hidden md:flex flex-col justify-between p-10 lg:p-14 bg-gradient-to-br from-emerald-800 via-emerald-700 to-teal-700 text-white">
        <div>
            <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold tracking-wider uppercase bg-white/15 border border-white/20">
                Registrasi Akun Warga
            </span>
            <h1 class="mt-6 text-4xl font-extrabold tracking-tight">SIMDES</h1>
            <p class="mt-3 text-emerald-100 text-base leading-relaxed max-w-md">
                Hubungkan akun Anda dengan NIK dan Nomor Kartu Keluarga yang terdaftar untuk mengajukan surat, memantau tagihan iuran, dan menerima info desa.
            </p>
        </div>

        <div class="rounded-2xl bg-white/10 border border-white/15 p-4 text-xs text-emerald-50 leading-relaxed max-w-md">
            Pastikan <span class="font-bold">NIK</span> dan <span class="font-bold">Nomor KK</span> sesuai dengan data kependudukan agar akun otomatis terhubung ke profil dan keluarga Anda.
        </div>
    </div>

    {{-- Panel Kanan: Kartu Form Register --}}
    <div class="flex items-center justify-center p-5 sm:p-8 bg-gradient-to-br from-emerald-50/70 via-slate-50 to-teal-50/60">
        <div class="w-full max-w-lg bg-white rounded-3xl shadow-xl shadow-emerald-950/5 border border-emerald-100 overflow-hidden">
            {{-- Aksen Gradien Atas Kartu --}}
            <div class="h-2 w-full bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600"></div>

            <div class="p-7 sm:p-8">
                <div class="md:hidden mb-3">
                    <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800">
                        Registrasi Warga
                    </span>
                </div>

                <h2 class="text-2xl font-extrabold text-slate-900">Daftar Akun Warga</h2>
                <p class="mt-1 text-sm text-slate-500">Lengkapi data di bawah sesuai catatan penduduk desa.</p>

                @if ($errors->any())
                    <div class="mt-4 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs font-medium text-rose-700 space-y-1">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap (sesuai data penduduk)</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-emerald-50/30 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition"
                        >
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nik" class="block text-xs font-bold text-slate-700 mb-1.5">NIK</label>
                            <input
                                id="nik"
                                type="text"
                                name="nik"
                                value="{{ old('nik') }}"
                                required
                                maxlength="20"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-emerald-50/30 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition"
                            >
                        </div>

                        <div>
                            <label for="kk_number" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Kartu Keluarga</label>
                            <input
                                id="kk_number"
                                type="text"
                                name="kk_number"
                                value="{{ old('kk_number') }}"
                                required
                                maxlength="20"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-emerald-50/30 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-emerald-50/30 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition"
                        >
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-emerald-50/30 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition"
                            >
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Password</label>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-emerald-50/30 text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition"
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full mt-2 py-3 px-4 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-700 hover:from-emerald-700 hover:to-teal-700 shadow-md shadow-emerald-700/20 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 transition cursor-pointer"
                    >
                        Daftar Sekarang
                    </button>
                </form>

                <p class="mt-6 text-center text-xs text-slate-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-emerald-700 hover:text-emerald-800 hover:underline">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>
    </div>

</div>
</body>
</html>