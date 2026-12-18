<x-app-layout>
    <x-slot name="header"><h2 class="font-bold text-2xl text-gray-800">Catat Transaksi Kas Desa</h2></x-slot>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('admin.cash.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-gray-100 space-y-5">
                @csrf
                @if ($errors->any())
                    <div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-700">{{ $errors->first() }}</div>
                @endif
                <div>
                    <label class="block text-sm font-bold mb-1">Jenis transaksi</label>
                    <select name="type" required class="w-full rounded-xl border-gray-300">
                        <option value="income" @selected(old('type') === 'income')>Pemasukan</option>
                        <option value="expense" @selected(old('type') === 'expense')>Pengeluaran</option>
                    </select>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold mb-1">Kategori</label>
                        <input name="category" value="{{ old('category') }}" required maxlength="120" placeholder="Contoh: Operasional" class="w-full rounded-xl border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Nominal (Rp)</label>
                        <input type="number" name="amount" value="{{ old('amount') }}" min="1" required class="w-full rounded-xl border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Tanggal transaksi</label>
                        <input type="date" name="transacted_on" value="{{ old('transacted_on', now()->toDateString()) }}" required class="w-full rounded-xl border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Bukti transaksi</label>
                        <input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx" class="w-full text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Keterangan</label>
                    <textarea name="description" rows="4" required maxlength="5000" class="w-full rounded-xl border-gray-300">{{ old('description') }}</textarea>
                </div>
                <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-4 space-y-3">
                    <label class="flex items-start gap-3 text-sm font-bold text-emerald-900">
                        <input type="checkbox" name="is_public" value="1" @checked(old('is_public')) class="mt-1 rounded border-emerald-300 text-emerald-700">
                        Publikasikan ringkasan transaksi ini kepada warga
                    </label>
                    <p class="text-xs text-emerald-800">Nominal, tanggal, dan kategori akan terlihat. Keterangan internal, bukti transaksi, dan identitas pencatat tetap privat.</p>
                    <div>
                        <label class="block text-sm font-bold mb-1">Ringkasan publik</label>
                        <textarea name="public_note" rows="2" maxlength="1000" placeholder="Contoh: Perbaikan lampu jalan lingkungan" class="w-full rounded-xl border-gray-300">{{ old('public_note') }}</textarea>
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.cash.index') }}" class="px-5 py-3 rounded-xl bg-gray-100 font-bold text-sm">Batal</a>
                    <button class="px-5 py-3 rounded-xl bg-purple-700 text-white font-bold text-sm">Simpan transaksi</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
