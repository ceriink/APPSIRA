<x-app-layout>
    <x-slot name="header"><div class="flex flex-wrap items-center justify-between gap-3"><h2 class="text-2xl font-black text-slate-800">Berita dan Pengumuman</h2><a href="{{ route('admin.posts.create') }}" class="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white">Tulis Konten</a></div></x-slot>
    <div class="min-h-screen bg-slate-50 py-10"><div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
        @if (session('success'))<p class="rounded-xl bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('success') }}</p>@endif
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm"><table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-4">Judul</th><th class="px-5 py-4">Kategori</th><th class="px-5 py-4">Tanggal</th><th class="px-5 py-4">Status</th><th class="px-5 py-4 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($posts as $post)
                    <tr><td class="px-5 py-4 font-bold">{{ $post->title }}</td><td class="px-5 py-4 capitalize">{{ $post->category }}</td><td class="px-5 py-4">{{ optional($post->published_at)->format('d M Y') ?: '-' }}</td><td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $post->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $post->is_published ? 'Terbit' : 'Draft' }}</span></td><td class="space-x-3 px-5 py-4 text-right">
                        @if ($post->is_published)<a href="{{ route('portal.posts.show', $post->slug) }}" class="font-bold text-slate-600">Lihat</a>@endif
                        <a href="{{ route('admin.posts.edit', $post) }}" class="font-bold text-emerald-800">Edit</a>
                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="font-bold text-rose-700" onclick="return confirm('Hapus konten ini?')">Hapus</button></form>
                    </td></tr>
                @empty<tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada konten. Draft tidak dikirim sebagai notifikasi.</td></tr>@endforelse
            </tbody>
        </table><div class="p-5">{{ $posts->links() }}</div></div>
    </div></div>
</x-app-layout>
