@extends('portal.layout')

@section('title', 'Berita dan Pengumuman')

@section('content')
    <main class="mx-auto max-w-7xl px-5 py-14">
        <p class="text-sm font-bold uppercase tracking-[.18em] text-emerald-700">Informasi desa</p>
        <h1 class="mt-2 text-4xl font-black text-slate-900">Berita dan Pengumuman</h1>
        <p class="mt-3 max-w-2xl leading-7 text-slate-600">Kabar terbaru, agenda kegiatan, dan informasi pelayanan desa.</p>
        <nav class="mt-6 flex flex-wrap gap-2" aria-label="Kategori informasi">
            @foreach (['' => 'Semua', 'berita' => 'Berita', 'pengumuman' => 'Pengumuman'] as $value => $label)
                <a href="{{ route('portal.posts.index', $value ? ['category' => $value] : []) }}" class="rounded-full px-4 py-2 text-sm font-bold {{ $category === ($value ?: null) ? 'bg-emerald-700 text-white' : 'bg-white text-slate-700 ring-1 ring-slate-200 hover:bg-emerald-50' }}">{{ $label }}</a>
            @endforeach
        </nav>
        @if ($posts->isNotEmpty())
            <div class="mt-9 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    @include('portal.partials.post-card', ['post' => $post])
                @endforeach
            </div>
            <div class="mt-8">{{ $posts->links() }}</div>
        @else
            <p class="mt-9 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">Belum ada informasi yang diterbitkan.</p>
        @endif
    </main>
@endsection
