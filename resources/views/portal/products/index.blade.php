@extends('portal.layout')

@section('title', 'Etalase UMKM Desa')

@section('content')
    <main class="mx-auto max-w-7xl px-5 py-14">
        <p class="text-sm font-bold uppercase tracking-[.18em] text-emerald-700">Ekonomi lokal</p>
        <h1 class="mt-2 text-4xl font-black text-slate-900">Etalase UMKM Desa</h1>
        <p class="mt-3 max-w-2xl leading-7 text-slate-600">Temukan produk unggulan dan dukung usaha warga desa.</p>
        @if ($products->isNotEmpty())
            <div class="mt-9 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($products as $product)
                    @include('portal.partials.product-card', ['product' => $product])
                @endforeach
            </div>
            <div class="mt-8">{{ $products->links() }}</div>
        @else
            <p class="mt-9 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">Belum ada produk UMKM yang dipublikasikan.</p>
        @endif
    </main>
@endsection
