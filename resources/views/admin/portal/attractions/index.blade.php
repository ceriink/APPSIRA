<x-app-layout>
    <x-slot name="header"><div class="flex flex-wrap items-center justify-between gap-3"><h2 class="text-2xl font-black text-slate-800">Wisata dan Potensi Desa</h2><a href="{{ route('admin.attractions.create') }}" class="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white">Tambah Potensi</a></div></x-slot>
    <div class="min-h-screen bg-slate-50 py-10"><div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
        @if (session('success'))<p class="rounded-xl bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('success') }}</p>@endif
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm"><table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-4">Nama</th><th class="px-5 py-4">Kategori</th><th class="px-5 py-4">Lokasi</th><th class="px-5 py-4">Status</th><th class="px-5 py-4 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($attractions as $attraction)
                    <tr><td class="px-5 py-4 font-bold">{{ $attraction->name }}</td><td class="px-5 py-4">{{ $attraction->category ?: '-' }}</td><td class="px-5 py-4">{{ $attraction->location ?: '-' }}</td><td class="px-5 py-4">{{ $attraction->is_published ? 'Terbit' : 'Draft' }}</td><td class="space-x-3 px-5 py-4 text-right">
                        <a href="{{ route('admin.attractions.edit', $attraction) }}" class="font-bold text-emerald-800">Edit</a>
                        <form action="{{ route('admin.attractions.destroy', $attraction) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="font-bold text-rose-700" onclick="return confirm('Hapus informasi ini?')">Hapus</button></form>
                    </td></tr>
                @empty<tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada wisata atau potensi desa.</td></tr>@endforelse
            </tbody>
        </table><div class="p-5">{{ $attractions->links() }}</div></div>
    </div></div>
</x-app-layout>
