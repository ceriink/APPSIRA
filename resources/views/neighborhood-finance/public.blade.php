@extends('portal.layout')

@section('title', 'Keuangan Lingkungan')

@section('content')
    <main class="mx-auto max-w-7xl space-y-6 px-5 py-10">
        <section class="rounded-3xl bg-emerald-950 p-6 text-white sm:p-9">
            <p class="text-sm font-bold uppercase tracking-[.18em] text-emerald-200">Transparansi lingkungan</p>
            <div class="mt-3 flex flex-wrap items-end justify-between gap-4">
                <div><h1 class="text-3xl font-black sm:text-4xl">Keuangan RT/RW / Perumahan</h1><p class="mt-2 max-w-2xl text-sm leading-6 text-emerald-100">Laporan kas lingkungan yang dibagikan kepada warga. Bukti transaksi dan keterangan internal tidak ditampilkan.</p></div>
                <div class="no-print flex flex-wrap gap-2">
                    <button id="share-report" type="button" class="rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-emerald-950">Bagikan laporan</button>
                    <a target="_blank" rel="noopener noreferrer" href="https://wa.me/?text={{ urlencode('Laporan keuangan lingkungan: '.request()->fullUrl()) }}" class="rounded-xl border border-white/30 px-4 py-2.5 text-sm font-bold text-white">WhatsApp</a>
                </div>
            </div>
            <p id="share-status" class="mt-3 hidden text-sm text-emerald-100" role="status"></p>
        </section>
        <form method="GET" class="no-print grid gap-3 rounded-2xl bg-white p-4 shadow-sm sm:grid-cols-3">
            <select name="month" class="rounded-xl border-gray-300">@foreach (range(1, 12) as $month)<option value="{{ $month }}" @selected($report['month'] === $month)>{{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}</option>@endforeach</select>
            <input type="number" name="year" value="{{ $report['year'] }}" min="2000" max="2100" class="rounded-xl border-gray-300">
            <button class="rounded-xl bg-emerald-800 font-bold text-white">Tampilkan rekap</button>
        </form>
        <section class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-xs font-bold uppercase text-gray-500">Pemasukan publik · {{ $report['period'] }}</p><p class="mt-2 text-xl font-black text-emerald-700">Rp {{ number_format($report['income'], 0, ',', '.') }}</p></div>
            <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-xs font-bold uppercase text-gray-500">Pengeluaran publik · {{ $report['period'] }}</p><p class="mt-2 text-xl font-black text-rose-700">Rp {{ number_format($report['expense'], 0, ',', '.') }}</p></div>
            <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-xs font-bold uppercase text-gray-500">Saldo transaksi yang dibagikan hingga akhir bulan</p><p class="mt-2 text-xl font-black text-gray-900">Rp {{ number_format($report['balance'], 0, ',', '.') }}</p></div>
        </section>
        <section class="rounded-2xl bg-white p-5 shadow-sm sm:p-6">
            <h2 class="font-extrabold">Grafik pemasukan dan pengeluaran · 6 bulan terakhir</h2>
            @php $chartMax = max(1, $cashByMonth->max(fn ($month) => max($month['income'], $month['expense']))); @endphp
            <div class="mt-5 grid grid-cols-3 items-end gap-3 sm:grid-cols-6">
                @foreach ($cashByMonth as $month)
                    <div class="text-center">
                        <div class="flex h-28 items-end justify-center gap-2 border-b border-gray-100">
                            <div title="Pemasukan Rp {{ number_format($month['income'], 0, ',', '.') }}" class="w-5 rounded-t bg-emerald-500" style="height: {{ $month['income'] ? max(3, (int) ($month['income'] / $chartMax * 100)) : 0 }}%"></div>
                            <div title="Pengeluaran Rp {{ number_format($month['expense'], 0, ',', '.') }}" class="w-5 rounded-t bg-rose-400" style="height: {{ $month['expense'] ? max(3, (int) ($month['expense'] / $chartMax * 100)) : 0 }}%"></div>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">{{ $month['label'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="mt-4 flex gap-5 text-xs text-gray-600"><span><i class="mr-1 inline-block h-3 w-3 rounded-sm bg-emerald-500"></i>Pemasukan</span><span><i class="mr-1 inline-block h-3 w-3 rounded-sm bg-rose-400"></i>Pengeluaran</span></div>
        </section>
        <section class="overflow-hidden rounded-2xl bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 p-5">
                <div><h2 class="font-extrabold">Riwayat transaksi · {{ $report['period'] }}</h2><p class="mt-1 text-xs text-gray-500">Hanya data yang dipublikasikan admin.</p></div>
                <div class="no-print flex gap-2">
                    <a href="{{ route('neighborhood-finance.public.export', ['month' => $report['month'], 'year' => $report['year']]) }}" class="rounded-xl bg-emerald-700 px-4 py-2 text-xs font-bold text-white">Unduh CSV / Excel</a>
                    <button onclick="window.print()" class="rounded-xl bg-gray-800 px-4 py-2 text-xs font-bold text-white">Cetak / PDF</button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500"><tr><th class="p-4 text-left">Tanggal</th><th class="p-4 text-left">Jenis</th><th class="p-4 text-left">Kategori / ringkasan</th><th class="p-4 text-right">Nominal</th></tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($transactions as $transaction)
                            <tr><td class="whitespace-nowrap p-4">{{ $transaction->transacted_on->format('d-m-Y') }}</td><td class="p-4 font-bold {{ $transaction->type === 'income' ? 'text-emerald-700' : 'text-rose-700' }}">{{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</td><td class="p-4"><strong>{{ $transaction->category }}</strong><p class="text-xs text-gray-500">{{ $transaction->public_note }}</p></td><td class="whitespace-nowrap p-4 text-right font-bold">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td></tr>
                        @empty
                            <tr><td colspan="4" class="p-10 text-center text-gray-500">Belum ada transaksi publik pada bulan ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="no-print p-5">{{ $transactions->links() }}</div>
        </section>
    </main>
    <script>
        document.getElementById('share-report').addEventListener('click', async () => {
            const status = document.getElementById('share-status');
            try {
                if (navigator.share) {
                    await navigator.share({ title: 'Laporan Keuangan Lingkungan', text: 'Laporan kas lingkungan {{ $report['period'] }}', url: window.location.href });
                    return;
                }
                await navigator.clipboard.writeText(window.location.href);
                status.textContent = 'Tautan laporan berhasil disalin untuk dibagikan.';
            } catch (error) {
                if (error.name !== 'AbortError') status.textContent = 'Tautan belum dapat dibagikan. Salin alamat halaman ini dari peramban.';
            }
            status.classList.remove('hidden');
        });
    </script>
    <style media="print">.no-print, nav, header, footer { display: none !important; } body { background: white !important; } .shadow-sm { box-shadow: none !important; }</style>
@endsection
