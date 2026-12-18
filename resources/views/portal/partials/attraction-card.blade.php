@php
    $attractionSlug = $attraction->slug ?: \Illuminate\Support\Str::slug($attraction->name).'-'.$attraction->id;
@endphp

<a href="{{ route('portal.attractions.show', $attractionSlug) }}" class="flex overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:shadow-md">
    @if ($attraction->image_path)
        <img src="{{ asset('storage/'.$attraction->image_path) }}" alt="{{ $attraction->name }}" class="h-32 w-32 shrink-0 object-cover">
    @else
        <div class="grid h-32 w-32 shrink-0 place-items-center bg-sky-100 text-3xl" aria-hidden="true">🌿</div>
    @endif
    <span class="p-4">
        <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">{{ $attraction->category ?: 'Potensi desa' }}</span>
        <span class="mt-1 block font-extrabold text-slate-900">{{ $attraction->name }}</span>
        <span class="mt-2 block line-clamp-2 text-sm text-slate-600">{{ $attraction->location ?: str($attraction->description)->limit(80) }}</span>
    </span>
</a>