<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-bold text-2xl text-gray-800">Kas Lingkungan RT/RW / Perumahan</h2>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.neighborhood-finance.report') }}" class="rounded-xl bg-gray-100 px-4 py-2 text-sm font-bold text-gray-700">Rekap bulanan</a>
                <a href="{{ route('admin.neighborhood-finance.create') }}" class="rounded-xl bg-[#047857] px-4 py-2 text-sm font-bold text-white">+ Catat transaksi</a>
            </div>
        </div>
    </x-slot>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if (session('success'))<div class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-800">{{ $errors->first() }}</div>@endif
            <p class="rounded-xl border border-green-100 bg-green-50 p-4 text-sm text-green-900">Buku kas lingkungan tersimpan terpisah dari keuangan desa. Bukti dan keterangan internal hanya dapat dilihat admin; warga melihat transaksi yang Anda publikasikan secara khusus.</p>
            <section class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-xs font-bold uppercase text-gray-500">Saldo kas lingkungan</p><p class="mt-2 text-2xl font-black text-gray-900">Rp {{ number_format($balance, 0, ',', '.') }}</p><p class="mt-1 text-xs text-gray-500">Saldo keseluruhan</p></div>
                <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-xs font-bold uppercase text-gray-500">Pemasukan pada filter</p><p class="mt-2 text-2xl font-black text-emerald-700">Rp {{ number_format($income, 0, ',', '.') }}</p></div>
                <div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-xs font-bold uppercase text-gray-500">Pengeluaran pada filter</p><p class="mt-2 text-2xl font-black text-rose-700">Rp {{ number_format($expense, 0, ',', '.') }}</p></div>
            </section>
            <section class="rounded-2xl bg-white p-5 shadow-sm">
                <h3 class="font-extrabold text-gray-900">Grafik pemasukan dan pengeluaran · 6 bulan</h3>
                @php $chartMax = max(1, $cashByMonth->max(fn ($month) => max($month['income'], $month['expense']))); @endphp
                <div class="mt-4 grid min-h-40 grid-cols-3 items-end gap-3 sm:grid-cols-6">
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
                <div class="mt-3 flex gap-5 text-xs text-gray-600"><span><i class="mr-1 inline-block h-3 w-3 rounded-sm bg-emerald-500"></i>Pemasukan</span><span><i class="mr-1 inline-block h-3 w-3 rounded-sm bg-rose-400"></i>Pengeluaran</span></div>
            </section>
            <form method="GET" class="grid gap-3 rounded-2xl bg-white p-4 sm:grid-cols-2 lg:grid-cols-5">
                <select name="month" class="rounded-xl border-gray-300 text-sm"><option value="">Semua bulan</option>@foreach (range(1, 12) as $month)<option value="{{ $month }}" @selected(request('month') == $month)>{{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}</option>@endforeach</select>
                <input type="number" name="year" value="{{ request('year') }}" min="2000" max="2100" placeholder="Tahun" class="rounded-xl border-gray-300 text-sm">
                <select name="type" class="rounded-xl border-gray-300 text-sm"><option value="">Semua jenis</option><option value="income" @selected(request('type') === 'income')>Pemasukan</option><option value="expense" @selected(request('type') === 'expense')>Pengeluaran</option></select>
                <select name="category" class="rounded-xl border-gray-300 text-sm"><option value="">Semua kategori</option>@foreach ($categories as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach</select>
                <button class="rounded-xl bg-gray-900 text-sm font-bold text-white">Filter transaksi</button>
            </form>
            <section class="overflow-hidden rounded-2xl bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500"><tr><th class="p-4 text-left">Tanggal</th><th class="p-4 text-left">Jenis / kategori</th><th class="p-4 text-left">Keterangan internal</th><th class="p-4 text-right">Nominal</th><th class="p-4 text-left">Bukti</th><th class="p-4 text-left">Publikasi</th><th class="p-4 text-left">Pencatat / perubahan</th><th class="p-4"></th></tr></thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($transactions as $transaction)
                                <tr class="align-top">
                                    <td class="whitespace-nowrap p-4">{{ $transaction->transacted_on->format('d-m-Y') }}</td>
                                    <td class="p-4"><strong class="{{ $transaction->type === 'income' ? 'text-emerald-700' : 'text-rose-700' }}">{{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</strong><span class="block text-xs text-gray-500">{{ $transaction->category }}</span></td>
                                    <td class="max-w-sm p-4">{{ $transaction->description }}</td>
                                    <td class="whitespace-nowrap p-4 text-right font-bold">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                                    <td class="p-4">@if ($transaction->attachment)<a class="whitespace-nowrap font-bold text-purple-700 underline" href="{{ route('admin.neighborhood-finance.document', $transaction) }}">Unduh bukti privat</a>@else—@endif</td>
                                    <td class="min-w-52 p-4">
                                        <details>
                                            <summary class="cursor-pointer text-xs font-bold {{ $transaction->is_public ? 'text-emerald-700' : 'text-gray-500' }}">{{ $transaction->is_public ? 'Dibagikan' : 'Privat' }}</summary>
                                            <form method="POST" action="{{ route('admin.neighborhood-finance.visibility', $transaction) }}" class="mt-2 space-y-2">
                                                @csrf @method('PATCH')
                                                <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_public" value="1" @checked($transaction->is_public)> Bagikan kepada warga</label>
                                                <textarea name="public_note" rows="2" maxlength="1000" placeholder="Ringkasan publik yang aman dibagikan" class="w-full rounded-lg border-gray-300 text-xs">{{ $transaction->public_note }}</textarea>
                                                <button class="rounded-lg bg-purple-700 px-3 py-1.5 text-xs font-bold text-white">Simpan</button>
                                            </form>
                                        </details>
                                    </td>
                                    <td class="p-4 text-xs text-gray-600"><div>{{ $transaction->admin?->name ?? '—' }}</div>@if ($transaction->updater)<div class="mt-1 text-gray-400">Diubah oleh {{ $transaction->updater->name }}</div>@endif</td>
                                    <td class="whitespace-nowrap p-4 text-right"><a href="{{ route('admin.neighborhood-finance.edit', $transaction) }}" class="text-xs font-bold text-purple-700">Edit</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="p-10 text-center text-gray-500">Belum ada transaksi pada filter ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-5">{{ $transactions->links() }}</div>
            </section>
        </div>
    </div>
</x-app-layout>
