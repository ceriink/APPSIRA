<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-bold text-2xl text-gray-800">Buku Kas Desa</h2>
            <a href="{{ route('admin.cash.create') }}" class="px-4 py-2 rounded-xl bg-purple-700 text-white text-sm font-bold">+ Catat transaksi</a>
        </div>
    </x-slot>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @if (session('success'))<div class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-800">{{ $errors->first() }}</div>@endif
            <section class="grid sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl p-5 shadow-sm"><p class="text-xs uppercase font-bold text-gray-500">Pemasukan terfilter</p><p class="text-xl font-black text-emerald-700 mt-2">Rp {{ number_format($income, 0, ',', '.') }}</p></div>
                <div class="bg-white rounded-2xl p-5 shadow-sm"><p class="text-xs uppercase font-bold text-gray-500">Pengeluaran terfilter</p><p class="text-xl font-black text-rose-700 mt-2">Rp {{ number_format($expense, 0, ',', '.') }}</p></div>
                <div class="bg-white rounded-2xl p-5 shadow-sm"><p class="text-xs uppercase font-bold text-gray-500">Saldo sepanjang filter</p><p class="text-xl font-black text-gray-900 mt-2">Rp {{ number_format($income - $expense, 0, ',', '.') }}</p></div>
            </section>
            <form method="GET" class="bg-white p-4 rounded-2xl grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <select name="type" class="rounded-xl border-gray-300 text-sm"><option value="">Semua jenis</option><option value="income" @selected(request('type') === 'income')>Pemasukan</option><option value="expense" @selected(request('type') === 'expense')>Pengeluaran</option></select>
                <select name="category" class="rounded-xl border-gray-300 text-sm"><option value="">Semua kategori</option>@foreach ($categories as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach</select>
                <input type="date" name="from" value="{{ request('from') }}" class="rounded-xl border-gray-300 text-sm" aria-label="Dari tanggal">
                <input type="date" name="to" value="{{ request('to') }}" class="rounded-xl border-gray-300 text-sm" aria-label="Sampai tanggal">
                <button class="rounded-xl bg-gray-900 text-white text-sm font-bold">Filter transaksi</button>
            </form>
            <section class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500"><tr><th class="p-4 text-left">Tanggal</th><th class="p-4 text-left">Jenis / kategori</th><th class="p-4 text-left">Keterangan internal</th><th class="p-4 text-right">Nominal</th><th class="p-4 text-left">Bukti</th><th class="p-4 text-left">Publikasi</th><th class="p-4"></th></tr></thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($transactions as $transaction)
                                <tr>
                                    <td class="p-4 whitespace-nowrap">{{ $transaction->transacted_on->format('d-m-Y') }}</td>
                                    <td class="p-4"><span class="{{ $transaction->type === 'income' ? 'text-emerald-700' : 'text-rose-700' }} font-bold">{{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</span><span class="block text-xs text-gray-500">{{ $transaction->category }}</span></td>
                                    <td class="p-4 max-w-md">{{ $transaction->description }}</td>
                                    <td class="p-4 text-right font-bold whitespace-nowrap">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                                    <td class="p-4">@if ($transaction->attachment)<a class="text-purple-700 underline" href="{{ route('admin.cash.document', $transaction) }}">Lihat berkas privat</a>@else—@endif</td>
                                    <td class="p-4">
                                        @if ($transaction->dues_id)
                                            <span class="text-xs text-gray-500">Iuran warga (privat)</span>
                                        @else
                                            <details>
                                                <summary class="cursor-pointer text-xs font-bold {{ $transaction->is_public ? 'text-emerald-700' : 'text-gray-500' }}">{{ $transaction->is_public ? 'Dipublikasikan' : 'Privat' }}</summary>
                                                <form method="POST" action="{{ route('admin.cash.visibility', $transaction) }}" class="mt-2 min-w-48 space-y-2">
                                                    @csrf @method('PATCH')
                                                    <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_public" value="1" @checked($transaction->is_public)> Bagikan kepada warga</label>
                                                    <textarea name="public_note" rows="2" maxlength="1000" placeholder="Ringkasan publik yang aman dibagikan" class="w-full rounded-lg border-gray-300 text-xs">{{ $transaction->public_note }}</textarea>
                                                    <button class="rounded-lg bg-purple-700 px-3 py-1.5 text-xs font-bold text-white">Simpan</button>
                                                </form>
                                            </details>
                                        @endif
                                    </td>
                                    <td class="p-4">@unless ($transaction->dues_id)<form method="POST" action="{{ route('admin.cash.destroy', $transaction) }}" onsubmit="return confirm('Hapus transaksi ini?')">@csrf @method('DELETE')<button class="text-xs font-bold text-rose-700">Hapus</button></form>@else<span class="text-xs text-gray-400">Iuran warga</span>@endunless</td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="p-10 text-center text-gray-500">Belum ada transaksi pada filter ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-5">{{ $transactions->links() }}</div>
            </section>
        </div>
    </div>
</x-app-layout>
