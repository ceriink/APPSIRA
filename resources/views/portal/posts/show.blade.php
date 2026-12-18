@extends('portal.layout')

@section('title', $post->title)

@section('content')
    <main class="mx-auto max-w-4xl px-5 py-12">
        <a href="{{ route('portal.posts.index') }}" class="text-sm font-bold text-emerald-800 hover:underline">&larr; Kembali ke berita</a>
        <article class="mt-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            @if ($post->image_path)
                <img src="{{ asset('storage/'.$post->image_path) }}" alt="{{ $post->title }}" class="max-h-[34rem] w-full object-cover">
            @endif
            <div class="p-6 sm:p-10">
                <div class="flex flex-wrap items-center gap-3 text-sm">
                    <span class="rounded-full bg-emerald-50 px-3 py-1 font-bold capitalize text-emerald-800">{{ $post->category }}</span>
                    <time class="text-slate-500">{{ optional($post->published_at)->format('d F Y') }}</time>
                </div>
                <h1 class="mt-5 text-3xl font-black leading-tight text-slate-900 sm:text-4xl">{{ $post->title }}</h1>
                @if ($post->excerpt)<p class="mt-5 text-lg leading-8 text-slate-600">{{ $post->excerpt }}</p>@endif
                <div class="mt-8 whitespace-pre-line border-t border-slate-100 pt-7 leading-8 text-slate-700">{{ $post->body }}</div>
                @if ($post->attachment_path)
                    <a href="{{ asset('storage/'.$post->attachment_path) }}" target="_blank" rel="noopener" class="mt-6 inline-flex rounded-xl bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-800">Unduh lampiran</a>
                @endif
            </div>
        </article>
    </main>
@endsection
