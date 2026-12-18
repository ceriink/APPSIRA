<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-bold text-2xl text-gray-800">Rekap Keuangan Lingkungan</h2>
            <div class="no-print flex gap-2">
                <a href="{{ route('admin.neighborhood-finance.export', ['month' => $report['month'], 'year' => $report['year']]) }}" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-bold text-white">Unduh CSV / Excel</a>
                <button onclick="window.print()" class="rounded-xl bg-gray-800 px-4 py-2 text-sm font-bold text-white">Cetak / Simpan PDF</button>
            </div>
        </div>
    </x-slot>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-6xl space-y-5 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="no-print grid gap-3 rounded-2xl bg-white p-4 sm:grid-cols-3">
                <select name="month" class="rounded-xl border-gray-300">@foreach (range(1, 12) as $month)<option value="{{ $month }}" @selected($report['month'] === $month)>{{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}</option>@endforeach</select>
                <input type="number" name="year" value="{{ $report['year'] }}" min="2000" max="2100" class="rounded-xl border-gray-300">
                <button class="rounded-xl bg-[#047857] font-bold text-white">Tampilkan laporan</button>
            </form>
            <section class="rounded-2xl bg-white p-6 shadow-sm">
                <h3 class="mb-5 text-xl font-black">Rekap {{ $report['period'] }}</h3>
                <dl class="divide-y">
                    <div class="flex justify-between gap-4 py-3"><dt>Pemasukan bulan ini</dt><dd class="font-bold text-emerald-700">Rp {{ number_format($report['income'], 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between gap-4 py-3"><dt>Pengeluaran bulan ini</dt><dd class="font-bold text-rose-700">Rp {{ number_format($report['expense'], 0, ',', '.') }}</dd></div>
                    <div class="flex justify-between gap-4 py-3"><dt>Saldo kas akhir bulan</dt><dd class="font-black">Rp {{ number_format($report['balance'], 0, ',', '.') }}</dd></div>
                </dl>
            </section>
            <section class="overflow-hidden rounded-2xl bg-white shadow-sm">
                <div class="border-b border-gray-100 p-5 font-extrabold">Riwayat penggunaan dana dan pemasukan</div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm"><thead class="bg-gray-50"><tr><th class="p-4 text-left">Tanggal</th><th class="p-4 text-left">Jenis</th><th class="p-4 text-left">Kategori / keterangan</th><th class="p-4 text-right">Nominal</th></tr></thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($report['transactions'] as $transaction)
                                <tr><td class="whitespace-nowrap p-4">{{ $transaction->transacted_on->format('d-m-Y') }}</td><td class="p-4 font-bold {{ $transaction->type === 'income' ? 'text-emerald-700' : 'text-rose-700' }}">{{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</td><td class="p-4">{{ $transaction->category }} — {{ $transaction->description }}</td><td class="whitespace-nowrap p-4 text-right font-bold">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="p-8 text-center text-gray-500">Belum ada transaksi pada bulan ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
    <style media="print">.no-print, nav, header { display: none !important; } body { background: white !important; } .shadow-sm { box-shadow: none !important; }</style>
</x-app-layout>
