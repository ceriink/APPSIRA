@extends('portal.layout')

@section('title', $attraction->name)

@section('content')
    <main class="mx-auto max-w-4xl px-5 py-12">
        <a href="{{ route('portal.attractions.index') }}" class="text-sm font-bold text-emerald-800 hover:underline">&larr; Kembali ke potensi desa</a>
        <article class="mt-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            @if ($attraction->image_path)
                <img src="{{ asset('storage/'.$attraction->image_path) }}" alt="{{ $attraction->name }}" class="max-h-[34rem] w-full object-cover">
            @endif
            <div class="p-7 sm:p-10">
                <p class="text-sm font-bold uppercase tracking-wider text-emerald-700">{{ $attraction->category ?: 'Potensi desa' }}</p>
                <h1 class="mt-2 text-3xl font-black text-slate-900">{{ $attraction->name }}</h1>
                @if ($attraction->location)<p class="mt-3 font-semibold text-slate-500">{{ $attraction->location }}</p>@endif
                <p class="mt-7 whitespace-pre-line leading-8 text-slate-700">{{ $attraction->description }}</p>
                @if ($attraction->contact)<p class="mt-6 border-t border-slate-100 pt-5 text-sm"><strong>Kontak informasi:</strong> {{ $attraction->contact }}</p>@endif
            </div>
        </article>
    </main>
@endsection
