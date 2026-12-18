@extends('portal.layout')

@section('title', $product->name)

@section('content')
    <main class="mx-auto max-w-5xl px-5 py-12">
        <a href="{{ route('portal.products.index') }}" class="text-sm font-bold text-emerald-800 hover:underline">&larr; Kembali ke UMKM</a>
        <article class="mt-6 grid overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm md:grid-cols-2">
            @if ($product->image_path)
                <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" class="h-full min-h-72 w-full object-cover">
            @else
                <div class="grid min-h-72 place-items-center bg-amber-100 text-7xl" aria-hidden="true">🌾</div>
            @endif
            <div class="p-7 sm:p-10">
                <p class="text-sm font-bold uppercase tracking-wider text-emerald-700">{{ $product->category ?: 'Produk lokal' }}</p>
                <h1 class="mt-2 text-3xl font-black text-slate-900">{{ $product->name }}</h1>
                <p class="mt-2 text-lg font-bold text-emerald-800">{{ $product->price ? 'Rp '.number_format($product->price, 0, ',', '.') : 'Hubungi pemilik untuk harga' }}</p>
                <p class="mt-6 whitespace-pre-line leading-7 text-slate-600">{{ $product->description }}</p>
                <dl class="mt-8 space-y-3 border-t border-slate-100 pt-6 text-sm">
                    <div><dt class="inline font-bold">UMKM:</dt> <dd class="inline">{{ $product->business_name }}</dd></div>
                    <div><dt class="inline font-bold">Pemilik:</dt> <dd class="inline">{{ $product->owner_name }}</dd></div>
                    <div><dt class="inline font-bold">Kontak:</dt> <dd class="inline">{{ $product->contact }}</dd></div>
                </dl>
            </div>
        </article>
    </main>
@endsection
