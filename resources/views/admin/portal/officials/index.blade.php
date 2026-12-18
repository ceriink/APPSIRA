<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-2xl font-black text-slate-800">Perangkat Desa</h2>
            <a href="{{ route('admin.officials.create') }}" class="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white">Tambah Perangkat</a>
        </div>
    </x-slot>
    <div class="min-h-screen bg-slate-50 py-10"><div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
        @if (session('success'))<p class="rounded-xl bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('success') }}</p>@endif
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm"><table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-4">Nama</th><th class="px-5 py-4">Jabatan</th><th class="px-5 py-4">Urutan</th><th class="px-5 py-4 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($officials as $official)
                    <tr><td class="px-5 py-4 font-bold">{{ $official->name }}</td><td class="px-5 py-4">{{ $official->position }}</td><td class="px-5 py-4">{{ $official->sort_order }}</td><td class="space-x-3 px-5 py-4 text-right">
                        <a href="{{ route('admin.officials.edit', $official) }}" class="font-bold text-emerald-800">Edit</a>
                        <form action="{{ route('admin.officials.destroy', $official) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="font-bold text-rose-700" onclick="return confirm('Hapus data perangkat ini?')">Hapus</button></form>
                    </td></tr>
                @empty<tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">Belum ada data perangkat desa.</td></tr>@endforelse
            </tbody>
        </table><div class="p-5">{{ $officials->links() }}</div></div>
    </div></div>
</x-app-layout>
