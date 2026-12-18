@extends('layouts.app')

@section('content')
@php
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Facades\Schema;

    $formatRp = fn($val) => 'Rp ' . number_format((float) ($val ?? 0), 0, ',', '.');

    $hasResidents = Schema::hasTable('residents');
    $hasFamilies = Schema::hasTable('families');
    $hasLetters = Schema::hasTable('letter_requests');
    $hasComplaints = Schema::hasTable('complaints');
    $hasCash = Schema::hasTable('cash_transactions');
    $hasDues = Schema::hasTable('dues');
    $hasEvents = Schema::hasTable('neighborhood_events');

    $totalResidents = $totalResidents ?? ($hasResidents ? DB::table('residents')->count() : 0);
    $totalFamilies = $totalFamilies ?? ($hasFamilies ? DB::table('families')->count() : 0);
    $activeResidents = $activeResidents ?? ($hasResidents ? DB::table('residents')->where('status', 'aktif')->count() : 0);

    $totalLetters = $totalLetters ?? ($hasLetters ? DB::table('letter_requests')->count() : 0);
    $pendingLetters = $pendingLetters ?? ($hasLetters ? DB::table('letter_requests')->whereIn('status', ['waiting', 'verified', 'menunggu', 'diproses'])->count() : 0);
    $openComplaints = $openComplaints ?? ($hasComplaints ? DB::table('complaints')->whereIn('status', ['diterima', 'diproses', 'open'])->count() : 0);

    $totalIncome = $totalIncome ?? ($hasCash ? DB::table('cash_transactions')->where('type', 'income')->sum('amount') : 0);
    $totalExpense = $totalExpense ?? ($hasCash ? DB::table('cash_transactions')->where('type', 'expense')->sum('amount') : 0);
    $cashBalance = $cashBalance ?? ((float) $totalIncome - (float) $totalExpense);

    $duesPaid = $duesPaid ?? ($hasDues ? DB::table('dues')->where('status', 'paid')->sum('amount') : 0);
    $duesUnpaid = $duesUnpaid ?? ($hasDues ? DB::table('dues')->whereIn('status', ['unpaid', 'pending'])->sum('amount') : 0);

    // Data Grafik Arus Kas 6 Bulan Terakhir dari Database
    $months = collect();
    for ($i = 5; $i >= 0; $i--) {
        $dt = now()->subMonthsNoOverflow($i);
        $months->push([
            'key' => $dt->format('Y-m'),
            'label' => $dt->translatedFormat('M Y'),
            'income' => 0.0,
            'expense' => 0.0,
        ]);
    }

    $monthMap = $months->keyBy('key')->map(fn($m) => (object) $m);

    if ($hasCash && Schema::hasColumn('cash_transactions', 'transacted_on')) {
        $startDate = now()->subMonthsNoOverflow(5)->startOfMonth()->toDateString();
        $rows = DB::table('cash_transactions')
            ->select('type', 'amount', 'transacted_on')
            ->whereDate('transacted_on', '>=', $startDate)
            ->get();

        foreach ($rows as $row) {
            if (!empty($row->transacted_on)) {
                $ym = date('Y-m', strtotime((string) $row->transacted_on));
                if ($monthMap->has($ym)) {
                    $entry = $monthMap->get($ym);
                    if ($row->type === 'income') {
                        $entry->income += (float) $row->amount;
                    } elseif ($row->type === 'expense') {
                        $entry->expense += (float) $row->amount;
                    }
                }
            }
        }
    }

    $chartLabels = $monthMap->pluck('label')->values();
    $chartIncome = $monthMap->pluck('income')->values();
    $chartExpense = $monthMap->pluck('expense')->values();
    $hasCashChartData = $chartIncome->sum() > 0 || $chartExpense->sum() > 0;

    // Statistik Penduduk (L/P/KK)
    $hasGender = $hasResidents && Schema::hasColumn('residents', 'gender');
    $maleCount = $maleCount ?? ($hasGender ? DB::table('residents')->whereIn('gender', ['L', 'laki-laki', 'male'])->count() : 0);
    $femaleCount = $femaleCount ?? ($hasGender ? DB::table('residents')->whereIn('gender', ['P', 'perempuan', 'female'])->count() : 0);

    // Status Pengajuan Surat
    $letterWaiting = $letterWaiting ?? ($hasLetters ? DB::table('letter_requests')->whereIn('status', ['waiting', 'menunggu'])->count() : 0);
    $letterProcessing = $letterProcessing ?? ($hasLetters ? DB::table('letter_requests')->whereIn('status', ['verified', 'diproses', 'processing'])->count() : 0);
    $letterDone = $letterDone ?? ($hasLetters ? DB::table('letter_requests')->whereIn('status', ['done', 'completed', 'selesai', 'approved'])->count() : 0);
    $letterRejected = $letterRejected ?? ($hasLetters ? DB::table('letter_requests')->whereIn('status', ['rejected', 'ditolak'])->count() : 0);

    // Aktivitas Terbaru
    $recentActivities = collect();
    if (!empty($recentActivitiesFromController) && count($recentActivitiesFromController) > 0) {
        $recentActivities = collect($recentActivitiesFromController)->take(6);
    } elseif ($hasCash) {
        $txRows = DB::table('cash_transactions')->latest('id')->take(5)->get();
        foreach ($txRows as $tx) {
            $recentActivities->push([
                'category' => 'Transaksi kas',
                'title' => ($tx->type === 'income' ? 'Pemasukan kas: ' : 'Pengeluaran kas: ') . ($tx->description ?? $tx->category ?? 'Transaksi'),
                'meta' => $formatRp($tx->amount ?? 0),
                'time' => $tx->transacted_on ?? $tx->created_at ?? null,
            ]);
        }
    }

    // Agenda Kegiatan
    $agendaItems = collect();
    if (!empty($upcomingEvents) && count($upcomingEvents) > 0) {
        $agendaItems = collect($upcomingEvents)->take(5);
    } elseif ($hasEvents) {
        $agendaItems = DB::table('neighborhood_events')->latest('id')->take(4)->get()->map(function ($ev) {
            return [
                'type' => $ev->category ?? 'Kegiatan lingkungan',
                'title' => $ev->title ?? $ev->name ?? 'Agenda Lingkungan',
                'date' => $ev->event_date ?? $ev->date ?? $ev->created_at ?? null,
            ];
        });
    }

    $financeHref = Route::has('admin.neighborhood-finance.index')
        ? route('admin.neighborhood-finance.index')
        : (Route::has('admin.cash.index') ? route('admin.cash.index') : url('/admin/neighborhood-finance'));

    $rtHref = Route::has('admin.neighborhoods.index')
        ? route('admin.neighborhoods.index')
        : url('/admin/neighborhoods');

    $portalHref = Route::has('admin.portal.index')
        ? route('admin.portal.index')
        : url('/admin/portal');

    $reportHref = Route::has('admin.activity.index')
        ? route('admin.activity.index')
        : url('/admin/activity');

    $statCards = [
        ['label' => 'Total Penduduk', 'value' => number_format((int) $totalResidents, 0, ',', '.'), 'sub' => 'Seluruh warga terdaftar', 'icon' => 'users', 'tone' => 'emerald', 'isMoney' => false],
        ['label' => 'Kepala Keluarga', 'value' => number_format((int) $totalFamilies, 0, ',', '.'), 'sub' => 'Kartu keluarga terdata', 'icon' => 'home', 'tone' => 'emerald', 'isMoney' => false],
        ['label' => 'Penduduk Aktif', 'value' => number_format((int) $activeResidents, 0, ',', '.'), 'sub' => 'Warga berstatus aktif', 'icon' => 'user-check', 'tone' => 'emerald', 'isMoney' => false],
        ['label' => 'Pengajuan Surat', 'value' => number_format((int) $totalLetters, 0, ',', '.'), 'sub' => 'Total permohonan masuk', 'icon' => 'file-text', 'tone' => 'teal', 'isMoney' => false],
        ['label' => 'Surat Perlu Diproses', 'value' => number_format((int) $pendingLetters, 0, ',', '.'), 'sub' => 'Menunggu tindakan admin', 'icon' => 'clock', 'tone' => 'amber', 'isMoney' => false],
        ['label' => 'Aspirasi Perlu Tindak Lanjut', 'value' => number_format((int) $openComplaints, 0, ',', '.'), 'sub' => 'Masukan warga berjalan', 'icon' => 'message-square-text', 'tone' => 'teal', 'isMoney' => false],
        ['label' => 'Pemasukan Kas', 'value' => $formatRp($totalIncome), 'sub' => 'Akumulasi dana masuk', 'icon' => 'arrow-up-right', 'tone' => 'emerald', 'isMoney' => true],
        ['label' => 'Pengeluaran Kas', 'value' => $formatRp($totalExpense), 'sub' => 'Akumulasi dana keluar', 'icon' => 'arrow-down-right', 'tone' => 'rose', 'isMoney' => true],
        ['label' => 'Saldo Kas', 'value' => $formatRp($cashBalance), 'sub' => 'Posisi kas bersih saat ini', 'icon' => 'wallet', 'tone' => 'emerald', 'isMoney' => true],
        ['label' => 'Iuran Diterima', 'value' => $formatRp($duesPaid), 'sub' => 'Tagihan warga lunas', 'icon' => 'badge-check', 'tone' => 'emerald', 'isMoney' => true],
        ['label' => 'Tagihan Tertunggak', 'value' => $formatRp($duesUnpaid), 'sub' => 'Menunggu pelunasan', 'icon' => 'receipt', 'tone' => 'amber', 'isMoney' => true],
    ];

    $toneClasses = [
        'emerald' => 'bg-emerald-50 text-[#047857] border-emerald-100',
        'teal' => 'bg-teal-50 text-teal-700 border-teal-100',
        'amber' => 'bg-amber-50 text-amber-700 border-amber-100',
        'rose' => 'bg-rose-50 text-rose-600 border-rose-100',
    ];
@endphp

<div class="space-y-6" x-data="{ loadingStats: true }" x-init="setTimeout(() => loadingStats = false, 180)">

    {{-- Judul Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#1E293B]">
                Dashboard Administrasi Desa
            </h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">
                Ringkasan kependudukan, administrasi surat, arus kas, dan layanan warga SIMDES.
            </p>
        </div>
        <div class="inline-flex items-center gap-2 text-xs font-medium text-[#64748B] bg-white border border-[#E2E8F0] px-3 py-1.5 rounded-xl self-start sm:self-auto shadow-soft">
            <span class="w-2 h-2 rounded-full bg-[#10B981]"></span>
            <span>Data tersinkronisasi</span>
        </div>
    </div>

    {{-- 1. Statistik Dashboard (11 Kartu Seragam) --}}
    <section aria-label="Statistik Utama">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach ($statCards as $card)
                @php $badgeStyle = $toneClasses[$card['tone']] ?? $toneClasses['emerald']; @endphp
                <div
                    :class="loadingStats ? 'opacity-75 translate-y-1' : 'opacity-100 translate-y-0'"
                    class="h-full bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-soft hover:shadow-cardHover hover:border-emerald-200 hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between"
                >
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-xs font-medium uppercase tracking-wide text-[#64748B] leading-snug">
                            {{ $card['label'] }}
                        </span>
                        <div class="w-9 h-9 rounded-xl border {{ $badgeStyle }} flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $card['icon'] }}" class="w-4 h-4"></i>
                        </div>
                    </div>

                    <div class="mt-3">
                        <div class="{{ $card['isMoney'] ? 'text-lg sm:text-xl whitespace-nowrap' : 'text-2xl' }} font-bold tracking-tight text-[#1E293B] tabular-nums">
                            {{ $card['value'] }}
                        </div>
                        <div class="text-xs text-[#64748B] mt-1">
                            {{ $card['sub'] }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 2. Grafik Arus Kas Enam Bulan Terakhir --}}
    <section aria-label="Grafik Arus Kas">
        <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5 sm:p-6 shadow-soft">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-[#1E293B]">
                        Arus Kas Enam Bulan Terakhir
                    </h2>
                    <p class="text-xs sm:text-sm text-[#64748B] mt-0.5">
                        Perbandingan pemasukan dan pengeluaran kas berdasarkan periode transaksi tercatat.
                    </p>
                </div>

                <a
                    href="{{ $financeHref }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-[#047857] hover:bg-[#064E3B] text-white text-xs sm:text-sm font-semibold transition shrink-0 self-start"
                >
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                    <span>Kelola Transaksi</span>
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-5 mb-4 text-xs font-medium text-[#1E293B]">
                <span class="inline-flex items-center gap-2">
                    <span class="w-3 h-3 rounded-sm bg-[#10B981]"></span>
                    <span>Pemasukan</span>
                </span>
                <span class="inline-flex items-center gap-2">
                    <span class="w-3 h-3 rounded-sm bg-[#FB7185]"></span>
                    <span>Pengeluaran</span>
                </span>
            </div>

            @if ($hasCashChartData)
                <div class="relative h-64 sm:h-72 w-full">
                    <canvas id="cashFlowChart"></canvas>
                </div>
            @else
                <div class="rounded-xl border border-dashed border-[#E2E8F0] bg-[#F8FAFC] py-10 px-4 text-center">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#047857] flex items-center justify-center mx-auto mb-2.5">
                        <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                    </div>
                    <p class="text-sm font-semibold text-[#1E293B]">Belum ada transaksi kas dalam 6 bulan terakhir</p>
                    <p class="text-xs text-[#64748B] mt-1">
                        Grafik akan otomatis tampil setelah pemasukan atau pengeluaran kas dicatat pada sistem.
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- 3. Visualisasi Tambahan --}}
    <section aria-label="Ringkasan Operasional Tambahan" class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- A. Statistik Penduduk --}}
        <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5 sm:p-6 shadow-soft flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-[#1E293B]">Statistik Penduduk</h3>
                        <p class="text-xs text-[#64748B]">Komposisi jenis kelamin dan kepala keluarga</p>
                    </div>
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 text-[#047857] flex items-center justify-center">
                        <i data-lucide="pie-chart" class="w-4 h-4"></i>
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-3 mt-4">
                    <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3.5">
                        <div class="text-xs font-medium text-[#64748B]">Laki-laki</div>
                        <div class="text-xl font-bold text-[#1E293B] tabular-nums mt-1">{{ number_format((int) $maleCount, 0, ',', '.') }}</div>
                    </div>
                    <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3.5">
                        <div class="text-xs font-medium text-[#64748B]">Perempuan</div>
                        <div class="text-xl font-bold text-[#1E293B] tabular-nums mt-1">{{ number_format((int) $femaleCount, 0, ',', '.') }}</div>
                    </div>
                    <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3.5">
                        <div class="text-xs font-medium text-[#64748B]">Kepala Keluarga</div>
                        <div class="text-xl font-bold text-[#1E293B] tabular-nums mt-1">{{ number_format((int) $totalFamilies, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- B. Status Pengajuan Surat --}}
        <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5 sm:p-6 shadow-soft flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-[#1E293B]">Status Pengajuan Surat</h3>
                        <p class="text-xs text-[#64748B]">Distribusi alur verifikasi dan penyelesaian surat warga</p>
                    </div>
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 text-[#047857] flex items-center justify-center">
                        <i data-lucide="file-check-2" class="w-4 h-4"></i>
                    </span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4">
                    <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
                        <div class="text-xs font-medium text-[#64748B]">Menunggu</div>
                        <div class="text-lg font-bold text-[#1E293B] tabular-nums mt-1">{{ number_format((int) $letterWaiting, 0, ',', '.') }}</div>
                    </div>
                    <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
                        <div class="text-xs font-medium text-[#64748B]">Diproses</div>
                        <div class="text-lg font-bold text-[#1E293B] tabular-nums mt-1">{{ number_format((int) $letterProcessing, 0, ',', '.') }}</div>
                    </div>
                    <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
                        <div class="text-xs font-medium text-[#64748B]">Selesai</div>
                        <div class="text-lg font-bold text-[#047857] tabular-nums mt-1">{{ number_format((int) $letterDone, 0, ',', '.') }}</div>
                    </div>
                    <div class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
                        <div class="text-xs font-medium text-[#64748B]">Ditolak</div>
                        <div class="text-lg font-bold text-rose-600 tabular-nums mt-1">{{ number_format((int) $letterRejected, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- C. Aktivitas Terbaru --}}
        <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5 sm:p-6 shadow-soft">
            <div class="flex items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="text-base font-bold text-[#1E293B]">Aktivitas Terbaru</h3>
                    <p class="text-xs text-[#64748B]">Pengajuan surat, data warga, aspirasi, dan transaksi kas</p>
                </div>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-[#047857] flex items-center justify-center">
                    <i data-lucide="history" class="w-4 h-4"></i>
                </span>
            </div>

            @if ($recentActivities->count() > 0)
                <div class="divide-y divide-[#E2E8F0]">
                    @foreach ($recentActivities as $act)
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <span class="inline-block text-[11px] font-semibold text-[#047857]">{{ $act['category'] }}</span>
                                <p class="text-xs sm:text-sm font-medium text-[#1E293B] truncate">{{ $act['title'] }}</p>
                            </div>
                            <span class="text-xs font-semibold text-[#64748B] whitespace-nowrap tabular-nums">{{ $act['meta'] }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl border border-dashed border-[#E2E8F0] bg-[#F8FAFC] py-7 px-4 text-center text-xs text-[#64748B]">
                    Belum ada aktivitas terbaru yang tercatat.
                </div>
            @endif
        </div>

        {{-- D. Agenda Kegiatan --}}
        <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5 sm:p-6 shadow-soft">
            <div class="flex items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="text-base font-bold text-[#1E293B]">Agenda Kegiatan</h3>
                    <p class="text-xs text-[#64748B]">Rapat warga, kerja bakti, dan kegiatan lingkungan</p>
                </div>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-[#047857] flex items-center justify-center">
                    <i data-lucide="calendar-days" class="w-4 h-4"></i>
                </span>
            </div>

            @if ($agendaItems->count() > 0)
                <div class="divide-y divide-[#E2E8F0]">
                    @foreach ($agendaItems as $agenda)
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <span class="inline-block text-[11px] font-semibold text-[#047857]">{{ $agenda['type'] ?? 'Kegiatan lingkungan' }}</span>
                                <p class="text-xs sm:text-sm font-medium text-[#1E293B] truncate">{{ $agenda['title'] ?? 'Agenda Desa' }}</p>
                            </div>
                            @if (!empty($agenda['date']))
                                <span class="text-xs text-[#64748B] whitespace-nowrap">{{ $agenda['date'] }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl border border-dashed border-[#E2E8F0] bg-[#F8FAFC] py-7 px-4 text-center text-xs text-[#64748B]">
                    Belum ada jadwal rapat warga, kerja bakti, atau kegiatan lingkungan mendatang.
                </div>
            @endif
        </div>
    </section>

    {{-- 4. Kartu Akses Fitur di Bagian Bawah (4 Kartu Seragam) --}}
    <section aria-label="Akses Cepat Fitur">
        <div class="mb-3.5">
            <h2 class="text-base sm:text-lg font-bold text-[#1E293B]">Akses Fitur Utama</h2>
            <p class="text-xs sm:text-sm text-[#64748B]">Buka modul pengelolaan laporan, keuangan lingkungan, wilayah, dan portal publik.</p>
        </div>

        @php
            $featureCards = [
                [
                    'title' => 'Rekap Laporan Bulanan',
                    'desc' => 'Mutasi penduduk, surat, kas, iuran, dan tunggakan.',
                    'icon' => 'clipboard-list',
                    'href' => $reportHref,
                ],
                [
                    'title' => 'Kas RT/RW / Perumahan',
                    'desc' => 'Kelola transaksi dan laporan keuangan lingkungan secara terpisah.',
                    'icon' => 'wallet',
                    'href' => $financeHref,
                ],
                [
                    'title' => 'Direktori RT/RW',
                    'desc' => 'Atur lingkungan, pengurus, dan informasi kegiatan.',
                    'icon' => 'map-pinned',
                    'href' => $rtHref,
                ],
                [
                    'title' => 'Berita, UMKM, dan Potensi Desa',
                    'desc' => 'Kelola konten yang ditampilkan pada portal publik.',
                    'icon' => 'newspaper',
                    'href' => $portalHref,
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            @foreach ($featureCards as $feat)
                <a
                    href="{{ $feat['href'] }}"
                    class="group h-full bg-white rounded-2xl border border-[#E2E8F0] p-5 shadow-soft hover:shadow-cardHover hover:border-[#10B981]/60 hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between"
                >
                    <div>
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#047857] border border-emerald-100 flex items-center justify-center mb-4">
                            <i data-lucide="{{ $feat['icon'] }}" class="w-5 h-5"></i>
                        </div>
                        <h3 class="text-sm sm:text-base font-bold text-[#1E293B] group-hover:text-[#047857] transition-colors">
                            {{ $feat['title'] }}
                        </h3>
                        <p class="text-xs sm:text-sm text-[#64748B] mt-1.5 leading-relaxed">
                            {{ $feat['desc'] }}
                        </p>
                    </div>

                    <div class="mt-5 pt-3 border-t border-[#E2E8F0]/70 flex items-center justify-between text-xs font-semibold text-[#047857]">
                        <span>Lihat Detail</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform duration-150"></i>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

</div>
@endsection

@push('scripts')
@if ($hasCashChartData)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('cashFlowChart');
        if (!canvas || !window.Chart) return;

        const labels = @json($chartLabels);
        const incomeData = @json($chartIncome);
        const expenseData = @json($chartExpense);

        const formatRupiah = (value) => {
            return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
        };

        new window.Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: incomeData,
                        backgroundColor: '#10B981',
                        hoverBackgroundColor: '#047857',
                        borderRadius: 6,
                        maxBarThickness: 28,
                    },
                    {
                        label: 'Pengeluaran',
                        data: expenseData,
                        backgroundColor: '#FB7185',
                        hoverBackgroundColor: '#F43F5E',
                        borderRadius: 6,
                        maxBarThickness: 28,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1E293B',
                        titleColor: '#FFFFFF',
                        bodyColor: '#F8FAFC',
                        padding: 12,
                        cornerRadius: 10,
                        callbacks: {
                            label: (ctx) => ` ${ctx.dataset.label}: ${formatRupiah(ctx.parsed.y)}`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        border: {
                            color: '#E2E8F0'
                        },
                        ticks: {
                            color: '#64748B',
                            font: {
                                family: '"Plus Jakarta Sans", Inter, sans-serif',
                                size: 11
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: {
                            display: false,
                            dash: [4, 4]
                        },
                        grid: {
                            color: '#E2E8F0'
                        },
                        ticks: {
                            color: '#64748B',
                            font: {
                                family: '"Plus Jakarta Sans", Inter, sans-serif',
                                size: 11
                            },
                            callback: (val) => formatRupiah(val)
                        }
                    }
                }
            }
        });
    });
</script>
@endif
@endpush