<x-app-layout>
    <x-slot name="header"><h2 class="text-2xl font-black text-slate-800">{{ $official ? 'Edit Perangkat Desa' : 'Tambah Perangkat Desa' }}</h2></x-slot>
    <div class="min-h-screen bg-slate-50 py-10"><div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <form action="{{ $official ? route('admin.officials.update', $official) : route('admin.officials.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-3xl bg-white p-7 shadow-sm">
            @csrf @if ($official) @method('PUT') @endif
            @if ($errors->any())<div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-800"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <label class="block text-sm font-semibold">Nama lengkap<input name="name" value="{{ old('name', $official?->name) }}" required class="mt-1 w-full rounded-xl border-slate-300"></label>
            <label class="block text-sm font-semibold">Jabatan<input name="position" value="{{ old('position', $official?->position) }}" required class="mt-1 w-full rounded-xl border-slate-300"></label>
            <label class="block text-sm font-semibold">Biografi singkat<textarea name="bio" rows="4" class="mt-1 w-full rounded-xl border-slate-300">{{ old('bio', $official?->bio) }}</textarea></label>
            <label class="block text-sm font-semibold">Urutan tampil<input type="number" min="0" name="sort_order" value="{{ old('sort_order', $official?->sort_order ?? 0) }}" class="mt-1 w-full rounded-xl border-slate-300"></label>
            <label class="block text-sm font-semibold">Foto (maks. 5 MB)<input type="file" name="photo" accept="image/*" class="mt-2 block w-full text-sm">@if ($official?->photo_path)<img src="{{ asset('storage/'.$official->photo_path) }}" alt="Foto perangkat" class="mt-3 h-24 rounded-lg object-cover">@endif</label>
            <div class="flex justify-end gap-3"><a href="{{ route('admin.officials.index') }}" class="rounded-xl bg-slate-100 px-5 py-3 font-bold">Batal</a><button class="rounded-xl bg-emerald-700 px-5 py-3 font-bold text-white">Simpan</button></div>
        </form>
    </div></div>
</x-app-layout>
