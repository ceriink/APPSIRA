<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-bold text-2xl text-gray-800">Rekap Laporan Bulanan</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.monthly-reports.export', ['month' => $report['month'], 'year' => $report['year']]) }}" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-sm font-bold">Ekspor Excel (CSV)</a>
                <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-gray-800 text-white text-sm font-bold">Cetak / PDF</button>
            </div>
        </div>
    </x-slot>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <form method="GET" class="no-print bg-white p-4 rounded-2xl grid sm:grid-cols-3 gap-3">
                <select name="month" class="rounded-xl border-gray-300">@foreach (range(1, 12) as $month)<option value="{{ $month }}" @selected($report['month'] === $month)>{{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}</option>@endforeach</select>
                <input type="number" name="year" value="{{ $report['year'] }}" min="2000" max="2100" class="rounded-xl border-gray-300">
                <button class="rounded-xl bg-purple-700 text-white font-bold">Tampilkan rekap</button>
            </form>
            <section class="bg-white rounded-2xl p-6 shadow-sm">
                <h3 class="font-black text-xl mb-5">Rekap {{ $report['period'] }}</h3>
                <div class="grid sm:grid-cols-2 gap-x-8">
                    <dl class="divide-y">
                        <div class="py-3 flex justify-between gap-4"><dt>Penduduk baru terdaftar</dt><dd class="font-bold">{{ $report['resident_additions'] }}</dd></div>
                        <div class="py-3 flex justify-between gap-4"><dt>Penduduk pindah</dt><dd class="font-bold">{{ $report['resident_moves'] }}</dd></div>
                        <div class="py-3 flex justify-between gap-4"><dt>Penduduk meninggal</dt><dd class="font-bold">{{ $report['resident_deaths'] }}</dd></div>
                        <div class="py-3 flex justify-between gap-4"><dt>Penduduk aktif kembali</dt><dd class="font-bold">{{ $report['resident_reactivated'] }}</dd></div>
                        <div class="py-3 flex justify-between gap-4"><dt>Pengajuan surat masuk</dt><dd class="font-bold">{{ $report['letters_submitted'] }}</dd></div>
                        <div class="py-3 flex justify-between gap-4"><dt>Surat siap cetak/keluar</dt><dd class="font-bold">{{ $report['letters_issued'] }}</dd></div>
                    </dl>
                    <dl class="divide-y">
                        <div class="py-3 flex justify-between gap-4"><dt>Pemasukan</dt><dd class="font-bold text-emerald-700">Rp {{ number_format($report['income'], 0, ',', '.') }}</dd></div>
                        <div class="py-3 flex justify-between gap-4"><dt>Pengeluaran</dt><dd class="font-bold text-rose-700">Rp {{ number_format($report['expense'], 0, ',', '.') }}</dd></div>
                        <div class="py-3 flex justify-between gap-4"><dt>Saldo kas akhir</dt><dd class="font-bold">Rp {{ number_format($report['balance'], 0, ',', '.') }}</dd></div>
                        <div class="py-3 flex justify-between gap-4"><dt>Iuran dibayar bulan ini</dt><dd class="font-bold">Rp {{ number_format($report['dues_paid'], 0, ',', '.') }}</dd></div>
                        <div class="py-3 flex justify-between gap-4"><dt>Total tunggakan hingga bulan ini</dt><dd class="font-bold text-amber-700">Rp {{ number_format($report['dues_arrears'], 0, ',', '.') }}</dd></div>
                    </dl>
                </div>
            </section>
            <section class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b font-extrabold">Detail transaksi kas</div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50"><tr><th class="p-4 text-left">Tanggal</th><th class="p-4 text-left">Jenis</th><th class="p-4 text-left">Kategori / keterangan</th><th class="p-4 text-right">Nominal</th></tr></thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($transactions as $transaction)
                                <tr><td class="p-4">{{ $transaction->transacted_on->format('d-m-Y') }}</td><td class="p-4">{{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</td><td class="p-4">{{ $transaction->category }} — {{ $transaction->description }}</td><td class="p-4 text-right">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="p-8 text-center text-gray-500">Tidak ada transaksi kas bulan ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
    <style media="print">.no-print, nav, header { display: none !important; } body { background: white !important; } .shadow-sm { box-shadow: none !important; }</style>
</x-app-layout>
