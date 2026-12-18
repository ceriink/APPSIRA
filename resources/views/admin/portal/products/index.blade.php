<x-app-layout>
    <x-slot name="header"><div class="flex flex-wrap items-center justify-between gap-3"><h2 class="text-2xl font-black text-slate-800">Etalase Produk UMKM</h2><a href="{{ route('admin.products.create') }}" class="rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white">Tambah Produk</a></div></x-slot>
    <div class="min-h-screen bg-slate-50 py-10"><div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
        @if (session('success'))<p class="rounded-xl bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('success') }}</p>@endif
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm"><table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-4">Produk / UMKM</th><th class="px-5 py-4">Pemilik</th><th class="px-5 py-4">Harga</th><th class="px-5 py-4">Status</th><th class="px-5 py-4 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($products as $product)
                    <tr><td class="px-5 py-4"><strong>{{ $product->name }}</strong><span class="mt-1 block text-xs text-slate-500">{{ $product->business_name }}</span></td><td class="px-5 py-4">{{ $product->owner_name }}</td><td class="px-5 py-4">{{ $product->price ? 'Rp '.number_format($product->price, 0, ',', '.') : '-' }}</td><td class="px-5 py-4">{{ $product->is_published ? 'Terbit' : 'Draft' }}</td><td class="space-x-3 px-5 py-4 text-right">
                        <a href="{{ route('admin.products.edit', $product) }}" class="font-bold text-emerald-800">Edit</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">@csrf @method('DELETE')<button class="font-bold text-rose-700" onclick="return confirm('Hapus produk ini?')">Hapus</button></form>
                    </td></tr>
                @empty<tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada produk UMKM.</td></tr>@endforelse
            </tbody>
        </table><div class="p-5">{{ $products->links() }}</div></div>
    </div></div>
</x-app-layout>
