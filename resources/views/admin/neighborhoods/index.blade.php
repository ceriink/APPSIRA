@extends('layouts.app')

@section('content')
@php
    $eventActionUrl = \Illuminate\Support\Facades\Route::has('admin.neighborhoods.events.create')
        ? route('admin.neighborhoods.events.create')
        : (\Illuminate\Support\Facades\Route::has('admin.neighborhoods.events.store')
            ? route('admin.neighborhoods.events.store')
            : '#tambah-informasi');
@endphp

<div class="space-y-6">

    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#1E293B]">
                Direktori RT/RW dan Informasi Lingkungan
            </h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">
                Kelola unit wilayah RT/RW, pengurus, serta agenda dan informasi lokal warga.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            @if ($eventActionUrl !== '#tambah-informasi')
                <a
                    href="{{ $eventActionUrl }}"
                    class="inline-flex items-center justify-center gap-2 bg-white hover:bg-emerald-50 text-[#047857] border border-emerald-200 font-semibold py-2.5 px-4 rounded-xl shadow-soft text-sm transition"
                >
                    <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                    <span>+ Kegiatan / info</span>
                </a>
            @endif

            <a
                href="{{ route('admin.neighborhoods.create') }}"
                class="inline-flex items-center justify-center gap-2 bg-[#047857] hover:bg-[#064E3B] text-white font-semibold py-2.5 px-4 rounded-xl shadow-soft text-sm transition"
            >
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>+ Tambah RT/RW</span>
            </a>
        </div>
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

    {{-- Card Daftar Lingkungan --}}
    <div class="bg-white rounded-2xl shadow-soft border border-[#E2E8F0] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E2E8F0] bg-[#F8FAFC]/60">
            <h2 class="text-base font-bold text-[#1E293B]">Daftar lingkungan</h2>
            <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">
                Hubungkan data penduduk ke unit RT, RW, atau perumahan dari form Data Penduduk. Alamat yang ditampilkan ke warga adalah label lingkungan, bukan alamat rumah.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#E2E8F0]">
                <thead class="bg-[#F8FAFC]">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wider whitespace-nowrap">Unit</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wider whitespace-nowrap">Wilayah Induk</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wider whitespace-nowrap">Ketua</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wider whitespace-nowrap">Kontak Publik</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-[#64748B] uppercase tracking-wider whitespace-nowrap">Penduduk</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-[#64748B] uppercase tracking-wider whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] bg-white">
                    @forelse ($neighborhoods as $neighborhood)
                        <tr class="hover:bg-emerald-50/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-[#1E293B]">{{ $neighborhood->name }}</div>
                                <div class="text-xs text-[#64748B] mt-0.5">
                                    {{ $neighborhood->area_label ?: 'Label wilayah belum diisi' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-[#64748B] whitespace-nowrap">
                                {{ $neighborhood->parent?->name ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-[#64748B] whitespace-nowrap">
                                {{ $neighborhood->leader_name ?: 'Belum diisi' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-[#64748B] whitespace-nowrap">
                                {{ $neighborhood->public_contact ?: 'Privat' }}
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-[#1E293B] tabular-nums whitespace-nowrap">
                                {{ $neighborhood->residents_count ?? 0 }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap text-xs font-semibold">
                                <a
                                    href="{{ route('admin.neighborhoods.edit', $neighborhood) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-[#047857] hover:text-[#064E3B] hover:bg-emerald-50 transition"
                                >
                                    <i data-lucide="square-pen" class="w-3.5 h-3.5"></i>
                                    <span>Edit</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-[#64748B]">
                                Belum ada data unit RT/RW atau lingkungan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Card Kegiatan dan Informasi Lingkungan --}}
    <div id="tambah-informasi" class="bg-white rounded-2xl shadow-soft border border-[#E2E8F0] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E2E8F0] bg-[#F8FAFC]/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-[#1E293B]">Kegiatan dan informasi lingkungan</h2>
                <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">
                    Jadwal kerja bakti, keamanan, kebersihan, dan fasilitas umum.
                </p>
            </div>

            @if ($eventActionUrl !== '#tambah-informasi')
                <a
                    href="{{ $eventActionUrl }}"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#047857] hover:text-[#064E3B] transition shrink-0"
                >
                    <span>Tambah informasi</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            @endif
        </div>

        <div class="p-6">
            @if (!empty($events) && count($events) > 0)
                <div class="divide-y divide-[#E2E8F0]">
                    @foreach ($events as $event)
                        <div class="py-3.5 first:pt-0 last:pb-0 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <div>
                                <div class="text-sm font-bold text-[#1E293B]">{{ $event->title }}</div>
                                <div class="text-xs text-[#64748B] mt-0.5">
                                    {{ $event->neighborhood?->name ?? 'Semua Lingkungan' }}
                                    @if (!empty($event->event_date))
                                        • {{ $event->event_date }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-6 text-center text-sm text-[#64748B]">
                    Belum ada kegiatan atau informasi.
                </div>
            @endif
        </div>
    </div>

</div>
@endsection