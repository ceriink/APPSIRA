<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-bold text-2xl text-gray-800">Transparansi Keuangan Publik</h2>
            <a href="{{ route('warga.dashboard') }}" class="text-sm font-bold text-green-700">Kembali ke dashboard</a>
        </div>
    </x-slot>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <p class="rounded-xl bg-green-50 p-4 text-sm text-green-900">Halaman ini hanya menampilkan transaksi yang secara eksplisit dibagikan oleh admin. Bukti transaksi dan keterangan internal tidak ditampilkan.</p>
            <form method="GET" class="bg-white rounded-2xl p-4 grid sm:grid-cols-3 gap-3">
                <select name="month" class="rounded-xl border-gray-300">@foreach (range(1, 12) as $month)<option value="{{ $month }}" @selected($report['month'] === $month)>{{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}</option>@endforeach</select>
                <input type="number" name="year" value="{{ $report['year'] }}" min="2000" max="2100" class="rounded-xl border-gray-300">
                <button class="rounded-xl bg-green-700 text-sm font-bold text-white">Tampilkan rekap</button>
            </form>
            <section class="grid sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl p-5 shadow-sm"><p class="text-xs uppercase font-bold text-gray-500">Pemasukan publik · {{ $report['period'] }}</p><p class="mt-2 text-xl font-black text-emerald-700">Rp {{ number_format($report['income'], 0, ',', '.') }}</p></div>
                <div class="bg-white rounded-2xl p-5 shadow-sm"><p class="text-xs uppercase font-bold text-gray-500">Pengeluaran publik · {{ $report['period'] }}</p><p class="mt-2 text-xl font-black text-rose-700">Rp {{ number_format($report['expense'], 0, ',', '.') }}</p></div>
                <div class="bg-white rounded-2xl p-5 shadow-sm"><p class="text-xs uppercase font-bold text-gray-500">Saldo transaksi publik hingga akhir bulan</p><p class="mt-2 text-xl font-black text-gray-900">Rp {{ number_format($report['balance'], 0, ',', '.') }}</p></div>
            </section>
            <section class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100"><h3 class="font-extrabold">Riwayat transaksi yang dipublikasikan</h3></div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500"><tr><th class="p-4 text-left">Tanggal</th><th class="p-4 text-left">Jenis</th><th class="p-4 text-left">Kategori / keterangan publik</th><th class="p-4 text-right">Nominal</th></tr></thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($transactions as $transaction)
                                <tr><td class="p-4 whitespace-nowrap">{{ $transaction->transacted_on->format('d-m-Y') }}</td><td class="p-4 {{ $transaction->type === 'income' ? 'text-emerald-700' : 'text-rose-700' }} font-bold">{{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</td><td class="p-4"><strong>{{ $transaction->category }}</strong><p class="text-xs text-gray-500">{{ $transaction->public_note }}</p></td><td class="p-4 text-right font-bold whitespace-nowrap">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="p-10 text-center text-gray-500">Tidak ada transaksi publik pada bulan ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-5">{{ $transactions->links() }}</div>
            </section>
        </div>
    </div>
</x-app-layout>
