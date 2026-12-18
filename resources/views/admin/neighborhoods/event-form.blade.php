<x-app-layout>
    <x-slot name="header"><h2 class="font-bold text-2xl text-gray-800">{{ $event ? 'Edit Kegiatan / Informasi' : 'Tambah Kegiatan / Informasi Lingkungan' }}</h2></x-slot>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ $event ? route('admin.neighborhood-events.update', $event) : route('admin.neighborhood-events.store') }}" class="space-y-5 rounded-2xl bg-white p-6 shadow-sm sm:p-8">
                @csrf
                @if ($event)@method('PUT')@endif
                @if ($errors->any())<div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-800">{{ $errors->first() }}</div>@endif
                <div><label class="mb-1 block text-sm font-bold">Kategori informasi</label><select name="category" required class="w-full rounded-xl border-gray-300">@foreach (['activity' => 'Kegiatan warga', 'work_schedule' => 'Jadwal kerja bakti', 'security' => 'Keamanan', 'cleanliness' => 'Kebersihan', 'facility' => 'Fasilitas umum'] as $value => $label)<option value="{{ $value }}" @selected(old('category', $event?->category) === $value)>{{ $label }}</option>@endforeach</select></div>
                <div><label class="mb-1 block text-sm font-bold">Wilayah tujuan</label><select name="neighborhood_id" class="w-full rounded-xl border-gray-300"><option value="">Semua lingkungan</option>@foreach ($neighborhoods as $neighborhood)<option value="{{ $neighborhood->id }}" @selected((string) old('neighborhood_id', $event?->neighborhood_id) === (string) $neighborhood->id)>{{ ['rt' => 'RT', 'rw' => 'RW', 'perumahan' => 'Perumahan'][$neighborhood->type] ?? $neighborhood->type }} {{ $neighborhood->name }}</option>@endforeach</select></div>
                <div><label class="mb-1 block text-sm font-bold">Judul</label><input name="title" value="{{ old('title', $event?->title) }}" required maxlength="180" class="w-full rounded-xl border-gray-300"></div>
                <div><label class="mb-1 block text-sm font-bold">Deskripsi / informasi</label><textarea name="description" rows="5" required maxlength="3000" class="w-full rounded-xl border-gray-300">{{ old('description', $event?->description) }}</textarea></div>
                <div class="grid gap-4 sm:grid-cols-2"><div><label class="mb-1 block text-sm font-bold">Jadwal (opsional)</label><input type="datetime-local" name="starts_at" value="{{ old('starts_at', $event?->starts_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border-gray-300"></div><div><label class="mb-1 block text-sm font-bold">Lokasi</label><input name="location" value="{{ old('location', $event?->location) }}" maxlength="180" class="w-full rounded-xl border-gray-300"></div></div>
                <label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $event?->is_published ?? true))> Tampilkan kepada warga</label>
                <div class="flex justify-end gap-3"><a href="{{ route('admin.neighborhoods.index') }}" class="rounded-xl bg-gray-100 px-5 py-3 text-sm font-bold">Batal</a><button class="rounded-xl bg-purple-700 px-5 py-3 text-sm font-bold text-white">Simpan informasi</button></div>
            </form>
        </div>
    </div>
</x-app-layout>
