<x-app-layout>
    <x-slot name="header"><h2 class="text-2xl font-black text-slate-800">{{ $attraction ? 'Edit Potensi Desa' : 'Tambah Wisata atau Potensi' }}</h2></x-slot>
    <div class="min-h-screen bg-slate-50 py-10"><div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <form action="{{ $attraction ? route('admin.attractions.update', $attraction) : route('admin.attractions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-3xl bg-white p-7 shadow-sm">
            @csrf @if ($attraction) @method('PUT') @endif
            @if ($errors->any())<div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-800"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <label class="block text-sm font-semibold">Nama lokasi atau potensi<input name="name" value="{{ old('name', $attraction?->name) }}" required class="mt-1 w-full rounded-xl border-slate-300"></label>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-semibold">Kategori<input name="category" value="{{ old('category', $attraction?->category) }}" placeholder="Wisata, budaya, pertanian..." class="mt-1 w-full rounded-xl border-slate-300"></label>
                <label class="block text-sm font-semibold">Lokasi / alamat<input name="location" value="{{ old('location', $attraction?->location) }}" class="mt-1 w-full rounded-xl border-slate-300"></label>
            </div>
            <label class="block text-sm font-semibold">Kontak informasi<input name="contact" value="{{ old('contact', $attraction?->contact) }}" class="mt-1 w-full rounded-xl border-slate-300"></label>
            <label class="block text-sm font-semibold">Deskripsi<textarea name="description" rows="7" required class="mt-1 w-full rounded-xl border-slate-300">{{ old('description', $attraction?->description) }}</textarea></label>
            <label class="block text-sm font-semibold">Foto (maks. 5 MB)<input type="file" name="image" accept="image/*" class="mt-2 block w-full text-sm">@if ($attraction?->image_path)<img src="{{ asset('storage/'.$attraction->image_path) }}" alt="Foto lokasi" class="mt-3 max-h-40 rounded-xl object-cover">@endif</label>
            <label class="flex items-center gap-3 rounded-xl bg-slate-50 p-4 text-sm font-bold"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $attraction?->is_published ?? false)) class="rounded border-slate-300 text-emerald-700">Tampilkan di halaman publik</label>
            <div class="flex justify-end gap-3"><a href="{{ route('admin.attractions.index') }}" class="rounded-xl bg-slate-100 px-5 py-3 font-bold">Batal</a><button class="rounded-xl bg-emerald-700 px-5 py-3 font-bold text-white">Simpan Potensi</button></div>
        </form>
    </div></div>
</x-app-layout>
