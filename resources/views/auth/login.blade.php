<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SIMDES</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
<div class="min-h-screen grid md:grid-cols-2">

    {{-- Panel Kiri: Tema Hijau Desa --}}
    <div class="hidden md:flex flex-col justify-between p-10 lg:p-14 bg-gradient-to-br from-emerald-800 via-emerald-700 to-teal-700 text-white">
        <div>
            <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold tracking-wider uppercase bg-white/15 border border-white/20">
                Sistem Informasi Manajemen Desa
            </span>
            <h1 class="mt-6 text-4xl font-extrabold tracking-tight">SIMDES</h1>
            <p class="mt-3 text-emerald-100 text-base leading-relaxed max-w-md">
                Layanan administrasi desa, pengajuan surat, transparansi kas & iuran, serta informasi warga dalam satu portal yang rapi dan mudah diakses.
            </p>
        </div>

        <div class="text-xs text-emerald-100/80">
            &copy; {{ date('Y') }} SIMDES — Terintegrasi dengan data kependudukan desa.
        </div>
    </div>

    {{-- Panel Kanan: Kartu Form Login --}}
    <div class="flex items-center justify-center p-5 sm:p-8 bg-gradient-to-br from-emerald-50/70 via-slate-50 to-teal-50/60">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-xl shadow-emerald-950/5 border border-emerald-100 overflow-hidden">
            {{-- Aksen Gradien Atas Kartu --}}
            <div class="h-2 w-full bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600"></div>

            <div class="p-7 sm:p-8">
                <div class="md:hidden mb-4">
                    <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800">
                        SIMDES
                    </span>
                </div>

                <h2 class="text-2xl font-extrabold text-slate-900">Masuk ke Akun</h2>
                <p class="mt-1 text-sm text-slate-500">Silakan masukkan detail akun Anda untuk melanjutkan.</p>

                @if ($errors->any())
                    <div class="mt-4 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs font-medium text-rose-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="identifier" class="block text-xs font-bold text-slate-700 mb-1.5">Email atau Username</label>
                        <input
                            id="identifier"
                            type="text"
                            name="identifier"
                            value="{{ old('identifier', old('email')) }}"
                            required
                            autofocus
                            placeholder="admin@sira.com atau username"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-emerald-50/30 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition"
                        >
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold text-slate-700">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">
                                    Lupa password?
                                </a>
                            @endif
                        </div>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-emerald-50/30 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition"
                        >
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full mt-2 py-3 px-4 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-700 hover:from-emerald-700 hover:to-teal-700 shadow-md shadow-emerald-700/20 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 transition cursor-pointer"
                    >
                        Masuk Sekarang
                    </button>
                </form>

                <p class="mt-6 text-center text-xs text-slate-500">
                    Belum punya akun warga?
                    <a href="{{ route('register') }}" class="font-bold text-emerald-700 hover:text-emerald-800 hover:underline">
                        Daftar di sini
                    </a>
                </p>
            </div>
        </div>
    </div>

</div>
</body>
</html>