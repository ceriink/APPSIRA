@extends('portal.layout')

@section('title', 'Wisata dan Potensi Desa')

@section('content')
    <main class="mx-auto max-w-7xl px-5 py-14">
        <p class="text-sm font-bold uppercase tracking-[.18em] text-emerald-700">Jelajahi desa</p>
        <h1 class="mt-2 text-4xl font-black text-slate-900">Wisata dan Potensi Lokal</h1>
        <p class="mt-3 max-w-2xl leading-7 text-slate-600">Kenali destinasi, budaya, dan potensi unggulan desa.</p>
        @if ($attractions->isNotEmpty())
            <div class="mt-9 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($attractions as $attraction)
                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
                        <a href="{{ route('portal.attractions.show', $attraction->slug) }}">
                            @if ($attraction->image_path)
                                <img src="{{ asset('storage/'.$attraction->image_path) }}" alt="{{ $attraction->name }}" class="h-52 w-full object-cover">
                            @else
                                <div class="grid h-52 place-items-center bg-sky-100 text-5xl" aria-hidden="true">🌿</div>
                            @endif
                            <div class="p-5">
                                <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">{{ $attraction->category ?: 'Potensi desa' }}</p>
                                <h2 class="mt-2 text-xl font-extrabold text-slate-900">{{ $attraction->name }}</h2>
                                <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">{{ $attraction->description }}</p>
                                @if ($attraction->location)<p class="mt-4 text-sm font-semibold text-slate-500">{{ $attraction->location }}</p>@endif
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
            <div class="mt-8">{{ $attractions->links() }}</div>
        @else
            <p class="mt-9 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">Belum ada potensi desa yang dipublikasikan.</p>
        @endif
    </main>
@endsection
