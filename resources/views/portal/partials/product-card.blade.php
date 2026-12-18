@php
    $productSlug = $product->slug ?: \Illuminate\Support\Str::slug($product->name).'-'.$product->id;
@endphp

<article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
    <a href="{{ route('portal.products.show', $productSlug) }}" class="block">
        @if ($product->image_path)
            <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" class="h-40 w-full object-cover">
        @else
            <div class="grid h-40 place-items-center bg-amber-100 text-4xl" aria-hidden="true">🌾</div>
        @endif
        <div class="p-4">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">{{ $product->business_name }}</p>
            <h3 class="mt-1 font-extrabold text-slate-900">{{ $product->name }}</h3>
            <p class="mt-2 text-sm font-bold text-slate-600">{{ $product->price ? 'Rp '.number_format($product->price, 0, ',', '.') : 'Hubungi pemilik' }}</p>
        </div>
    </a>
</article>