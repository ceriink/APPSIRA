@extends('layouts.app')

@section('content')
<div class="max-w-3xl space-y-6">

    {{-- Header Halaman --}}
    <div>
        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#1E293B]">
            Profil dan pengaturan akun
        </h1>
        <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">
            Kelola informasi identitas dan kontak utama yang terhubung dengan akun Anda.
        </p>
    </div>

    {{-- Notifikasi Sukses --}}
    @if (session('status') === 'profile-updated' || session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-[#064E3B] px-4 py-3 rounded-2xl text-sm font-semibold flex items-center gap-2.5">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-[#047857] shrink-0"></i>
            <span>{{ session('success') ?? 'Perubahan profil berhasil disimpan.' }}</span>
        </div>
    @endif

    {{-- Card Form Informasi Profil --}}
    <div class="bg-white rounded-2xl shadow-soft border border-[#E2E8F0] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E2E8F0] bg-[#F8FAFC]/70">
            <h2 class="text-base font-bold text-[#1E293B]">Informasi profil</h2>
            <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">
                Perbarui nama, email, dan nomor telepon akun Anda.
            </p>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="p-6 space-y-5">
            @csrf
            @method('PATCH')

            {{-- Nama Lengkap --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-[#1E293B] mb-1.5">
                    Nama lengkap
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#64748B]">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </span>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name', $user->name ?? auth()->user()->name) }}"
                        required
                        autocomplete="name"
                        placeholder="Masukkan nama lengkap"
                        class="w-full pl-10 pr-4 py-2.5 text-sm text-[#1E293B] bg-[#F8FAFC]/60 focus:bg-white rounded-xl border @error('name') border-rose-400 focus:ring-rose-500/20 focus:border-rose-500 @else border-[#CBD5E1] focus:border-[#047857] focus:ring-4 focus:ring-emerald-500/15 @enderror outline-none transition"
                    >
                </div>
                @error('name')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nomor Telepon --}}
            <div>
                <label for="phone" class="block text-sm font-semibold text-[#1E293B] mb-1.5">
                    Nomor telepon
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#64748B]">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                    </span>
                    <input
                        id="phone"
                        name="phone"
                        type="text"
                        value="{{ old('phone', $user->phone ?? auth()->user()->phone) }}"
                        autocomplete="tel"
                        placeholder="Contoh: 081234567890"
                        class="w-full pl-10 pr-4 py-2.5 text-sm text-[#1E293B] tabular-nums bg-[#F8FAFC]/60 focus:bg-white rounded-xl border @error('phone') border-rose-400 focus:ring-rose-500/20 focus:border-rose-500 @else border-[#CBD5E1] focus:border-[#047857] focus:ring-4 focus:ring-emerald-500/15 @enderror outline-none transition"
                    >
                </div>
                @error('phone')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Alamat Email --}}
            <div>
                <label for="email" class="block text-sm font-semibold text-[#1E293B] mb-1.5">
                    Alamat email
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#64748B]">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </span>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $user->email ?? auth()->user()->email) }}"
                        required
                        autocomplete="username"
                        placeholder="nama@contoh.com"
                        class="w-full pl-10 pr-4 py-2.5 text-sm text-[#1E293B] bg-[#F8FAFC]/60 focus:bg-white rounded-xl border @error('email') border-rose-400 focus:ring-rose-500/20 focus:border-rose-500 @else border-[#CBD5E1] focus:border-[#047857] focus:ring-4 focus:ring-emerald-500/15 @enderror outline-none transition"
                    >
                </div>
                @error('email')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="pt-3 border-t border-[#E2E8F0] flex items-center justify-end gap-3">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 bg-[#047857] hover:bg-[#064E3B] active:bg-[#064E3B] text-white text-xs sm:text-sm font-semibold tracking-wide uppercase px-5 py-2.5 rounded-xl shadow-soft transition cursor-pointer"
                >
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan perubahan</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection