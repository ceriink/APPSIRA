<x-app-layout>
    <x-slot name="header"><h2 class="text-2xl font-black text-slate-800">{{ $post ? 'Edit Konten' : 'Tulis Berita atau Pengumuman' }}</h2></x-slot>
    <div class="min-h-screen bg-slate-50 py-10"><div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <form action="{{ $post ? route('admin.posts.update', $post) : route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-3xl bg-white p-7 shadow-sm">
            @csrf @if ($post) @method('PUT') @endif
            <p class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-900">Saat konten pertama kali diterbitkan, warga menerima notifikasi dalam aplikasi dan Web Push jika perangkat serta kunci VAPID sudah aktif.</p>
            @if ($errors->any())<div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-800"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <label class="block text-sm font-semibold">Judul<input name="title" value="{{ old('title', $post?->title) }}" required maxlength="255" class="mt-1 w-full rounded-xl border-slate-300"></label>
            <label class="block text-sm font-semibold">Kategori
                <select name="category" required class="mt-1 w-full rounded-xl border-slate-300">
                    <option value="berita" @selected(old('category', $post?->category) === 'berita')>Berita</option>
                    <option value="pengumuman" @selected(old('category', $post?->category) === 'pengumuman')>Pengumuman</option>
                </select>
            </label>
            <label class="block text-sm font-semibold">Ringkasan<input name="excerpt" value="{{ old('excerpt', $post?->excerpt) }}" maxlength="1000" class="mt-1 w-full rounded-xl border-slate-300"></label>
            <label class="block text-sm font-semibold">Isi lengkap<textarea name="body" rows="12" required class="mt-1 w-full rounded-xl border-slate-300">{{ old('body', $post?->body) }}</textarea></label>
            <label class="block text-sm font-semibold">Gambar (maks. 5 MB)<input type="file" name="image" accept="image/*" class="mt-2 block w-full text-sm">@if ($post?->image_path)<img src="{{ asset('storage/'.$post->image_path) }}" alt="Gambar konten saat ini" class="mt-3 max-h-48 rounded-xl object-cover">@endif</label>
            <label class="block text-sm font-semibold">Lampiran (PDF/DOC/XLS, maks. 10 MB)<input type="file" name="attachment" accept=".pdf,.doc,.docx,.xls,.xlsx" class="mt-2 block w-full text-sm">@if ($post?->attachment_path)<a href="{{ asset('storage/'.$post->attachment_path) }}" target="_blank" rel="noopener" class="mt-2 inline-block text-emerald-700 underline">Lihat lampiran saat ini</a>@endif</label>
            <label class="block text-sm font-semibold">Tanggal publikasi<input type="date" name="published_at" value="{{ old('published_at', $post?->published_at?->format('Y-m-d') ?? now()->toDateString()) }}" max="{{ now()->toDateString() }}" class="mt-1 w-full rounded-xl border-slate-300"></label>
            <label class="flex items-center gap-3 rounded-xl bg-slate-50 p-4 text-sm font-bold"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post?->is_published ?? false)) class="rounded border-slate-300 text-emerald-700">Terbitkan sekarang</label>
            <div class="flex justify-end gap-3"><a href="{{ route('admin.posts.index') }}" class="rounded-xl bg-slate-100 px-5 py-3 font-bold">Batal</a><button class="rounded-xl bg-emerald-700 px-5 py-3 font-bold text-white">Simpan Konten</button></div>
        </form>
    </div></div>
</x-app-layout>
