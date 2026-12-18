@extends('layouts.app')

@section('content')
<div class="space-y-5">

    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#1E293B]">
                Data Penduduk
            </h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">
                Kelola data kependudukan, nomor KK, status domisili, dan akun warga.
            </p>
        </div>

        <a
            href="{{ route('admin.residents.create') }}"
            class="inline-flex items-center justify-center gap-2 bg-[#047857] hover:bg-[#064E3B] text-white font-semibold py-2.5 px-4 rounded-xl shadow-soft text-sm transition shrink-0 self-start sm:self-auto"
        >
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Penduduk</span>
        </a>
    </div>

    {{-- Notifikasi Flash & Error --}}
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-[#064E3B] px-4 py-3 rounded-2xl text-sm font-semibold flex items-center gap-2.5">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-[#047857] shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm flex items-center gap-2.5">
            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600 shrink-0"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- Card Utama Filter + Tabel --}}
    <div class="bg-white rounded-2xl shadow-soft border border-[#E2E8F0] overflow-hidden">

        {{-- Form Filter --}}
        <form method="GET" class="p-4 sm:p-5 border-b border-[#E2E8F0] bg-[#F8FAFC]/70 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
            <div class="lg:col-span-4 relative">
                <i data-lucide="search" class="w-4 h-4 text-[#64748B] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, NIK, atau No. KK..."
                    class="w-full h-10 pl-10 pr-3.5 rounded-xl border border-[#E2E8F0] bg-white text-sm text-[#1E293B] placeholder:text-[#64748B] focus:outline-none focus:border-[#047857] focus:ring-2 focus:ring-emerald-600/15"
                >
            </div>

            <div class="lg:col-span-2">
                <select
                    name="status"
                    class="w-full h-10 rounded-xl border border-[#E2E8F0] bg-white px-3 text-sm text-[#1E293B] focus:outline-none focus:border-[#047857] focus:ring-2 focus:ring-emerald-600/15"
                >
                    <option value="">Semua status</option>
                    @foreach (['aktif' => 'Aktif', 'pindah' => 'Pindah', 'meninggal' => 'Meninggal'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <select
                    name="sort"
                    class="w-full h-10 rounded-xl border border-[#E2E8F0] bg-white px-3 text-sm text-[#1E293B] focus:outline-none focus:border-[#047857] focus:ring-2 focus:ring-emerald-600/15"
                >
                    @foreach (['name' => 'Nama', 'nik' => 'NIK', 'created_at' => 'Tanggal input'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('sort', 'name') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <select
                    name="direction"
                    class="w-full h-10 rounded-xl border border-[#E2E8F0] bg-white px-3 text-sm text-[#1E293B] focus:outline-none focus:border-[#047857] focus:ring-2 focus:ring-emerald-600/15"
                >
                    <option value="asc" @selected(request('direction', 'asc') === 'asc')>A-Z / lama</option>
                    <option value="desc" @selected(request('direction', 'asc') === 'desc')>Z-A / baru</option>
                </select>
            </div>

            <div class="lg:col-span-2">
                <button
                    type="submit"
                    class="w-full h-10 rounded-xl bg-[#047857] hover:bg-[#064E3B] text-white font-semibold text-sm px-4 transition cursor-pointer"
                >
                    Terapkan
                </button>
            </div>
        </form>

        {{-- Tabel Data Penduduk --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#E2E8F0]">
                <thead class="bg-[#F8FAFC]">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wider whitespace-nowrap">Nama</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wider whitespace-nowrap">NIK</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wider whitespace-nowrap">Nomor KK</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wider whitespace-nowrap">Lingkungan</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wider whitespace-nowrap">Akun</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wider whitespace-nowrap">Status</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-[#64748B] uppercase tracking-wider whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] bg-white">
                    @forelse ($residents as $resident)
                        @php
                            $statusBadge = match ($resident->status) {
                                'aktif' => 'bg-emerald-50 text-[#047857] border-emerald-200',
                                'pindah' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'meninggal' => 'bg-slate-100 text-slate-600 border-slate-200',
                                default => 'bg-slate-50 text-[#64748B] border-[#E2E8F0]',
                            };
                        @endphp
                        <tr class="hover:bg-emerald-50/30 transition-colors">
                            <td class="px-5 py-4 text-sm font-semibold text-[#1E293B] whitespace-nowrap">{{ $resident->name }}</td>
                            <td class="px-5 py-4 text-sm font-mono text-[#1E293B] whitespace-nowrap">{{ $resident->nik }}</td>
                            <td class="px-5 py-4 text-sm text-[#64748B] tabular-nums whitespace-nowrap">{{ $resident->family?->kk_number ?? ($resident->kk_number ?? '-') }}</td>
                            <td class="px-5 py-4 text-sm text-[#64748B] whitespace-nowrap">{{ $resident->neighborhood?->name ?? 'Belum ditentukan' }}</td>
                            <td class="px-5 py-4 text-sm text-[#64748B] whitespace-nowrap">{{ $resident->user?->email ?? 'Belum terdaftar' }}</td>
                            <td class="px-5 py-4 text-sm whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border capitalize {{ $statusBadge }}">
                                    {{ $resident->status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap text-xs font-semibold">
                                <a href="{{ route('admin.residents.show', $resident) }}" class="text-[#047857] hover:text-[#064E3B] mr-3">Detail</a>
                                <a href="{{ route('admin.residents.edit', $resident) }}" class="text-amber-700 hover:text-amber-800 mr-3">Edit</a>
                                <form action="{{ route('admin.residents.destroy', $resident) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        onclick="return confirm('Hapus data penduduk ini? Akun warga yang terhubung akan tetap ada tetapi tidak lagi tertaut ke registri.')"
                                        class="text-rose-600 hover:text-rose-700 font-semibold cursor-pointer"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-[#64748B]">
                                Belum ada data penduduk yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($residents, 'hasPages') && $residents->hasPages())
            <div class="px-5 py-4 border-t border-[#E2E8F0] bg-[#F8FAFC]/60">
                {{ $residents->links() }}
            </div>
        @endif
    </div>

</div>
@endsection