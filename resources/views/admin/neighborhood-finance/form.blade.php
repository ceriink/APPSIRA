<x-app-layout>
    <x-slot name="header"><h2 class="font-bold text-2xl text-gray-800">{{ $transaction ? 'Edit Transaksi Lingkungan' : 'Catat Transaksi Lingkungan' }}</h2></x-slot>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" enctype="multipart/form-data" action="{{ $transaction ? route('admin.neighborhood-finance.update', $transaction) : route('admin.neighborhood-finance.store') }}" class="space-y-5 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">
                @csrf
                @if ($transaction)@method('PUT')@endif
                @if ($errors->any())<div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-800">{{ $errors->first() }}</div>@endif
                <div class="rounded-xl bg-purple-50 p-4 text-sm text-purple-900">Modul ini terpisah dari keuangan desa. Contoh kategori: iuran keamanan, kebersihan, sampah, perbaikan fasilitas, dan kegiatan lingkungan.</div>
                <div>
                    <label class="mb-1 block text-sm font-bold">Jenis transaksi</label>
                    <select name="type" required class="w-full rounded-xl border-gray-300"><option value="income" @selected(old('type', $transaction?->type) === 'income')>Pemasukan</option><option value="expense" @selected(old('type', $transaction?->type) === 'expense')>Pengeluaran</option></select>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="mb-1 block text-sm font-bold">Kategori</label><input name="category" value="{{ old('category', $transaction?->category) }}" required maxlength="120" placeholder="Contoh: Iuran kebersihan" class="w-full rounded-xl border-gray-300"></div>
                    <div><label class="mb-1 block text-sm font-bold">Nominal (Rp)</label><input type="number" name="amount" value="{{ old('amount', $transaction?->amount) }}" min="1" max="1000000000000" required class="w-full rounded-xl border-gray-300"></div>
                    <div><label class="mb-1 block text-sm font-bold">Tanggal transaksi</label><input type="date" name="transacted_on" value="{{ old('transacted_on', $transaction?->transacted_on?->toDateString() ?? now()->toDateString()) }}" required class="w-full rounded-xl border-gray-300"></div>
                    <div><label class="mb-1 block text-sm font-bold">Bukti transaksi</label><input type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx" class="w-full text-sm"><p class="mt-1 text-xs text-gray-500">Maksimal 10 MB. Disimpan privat dan hanya admin dapat mengunduh.</p>@if ($transaction?->attachment)<a href="{{ route('admin.neighborhood-finance.document', $transaction) }}" class="mt-2 inline-block text-xs font-bold text-purple-700">Unduh bukti saat ini</a>@endif</div>
                </div>
                <div><label class="mb-1 block text-sm font-bold">Keterangan internal</label><textarea name="description" rows="4" required maxlength="5000" class="w-full rounded-xl border-gray-300">{{ old('description', $transaction?->description) }}</textarea></div>
                <section class="space-y-3 rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                    <label class="flex items-start gap-3 text-sm font-bold text-emerald-900"><input type="checkbox" name="is_public" value="1" @checked(old('is_public', $transaction?->is_public)) class="mt-1 rounded border-emerald-300 text-emerald-700"> Bagikan transaksi ini kepada warga</label>
                    <p class="text-xs text-emerald-800">Nominal, tanggal, dan kategori akan terlihat di laporan publik. Keterangan internal dan bukti transaksi tetap privat.</p>
                    <div><label class="mb-1 block text-sm font-bold">Ringkasan publik</label><textarea name="public_note" rows="2" maxlength="1000" placeholder="Contoh: Iuran warga untuk layanan kebersihan bulan ini." class="w-full rounded-xl border-gray-300">{{ old('public_note', $transaction?->public_note) }}</textarea></div>
                </section>
                <div class="flex justify-end gap-3"><a href="{{ route('admin.neighborhood-finance.index') }}" class="rounded-xl bg-gray-100 px-5 py-3 text-sm font-bold">Batal</a><button class="rounded-xl bg-purple-700 px-5 py-3 text-sm font-bold text-white">Simpan transaksi</button></div>
            </form>
        </div>
    </div>
</x-app-layout>
