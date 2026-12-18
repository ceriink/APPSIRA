<article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
    <a href="{{ route('portal.posts.show', $post->slug) }}" class="block">
        @if ($post->image_path)
            <img src="{{ asset('storage/'.$post->image_path) }}" alt="{{ $post->title }}" class="h-44 w-full object-cover">
        @else
            <div class="grid h-44 place-items-center bg-emerald-100 text-sm font-bold uppercase tracking-widest text-emerald-800">{{ $post->category }}</div>
        @endif
        <div class="p-5">
            <div class="flex items-center justify-between gap-3">
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold capitalize text-emerald-800">{{ $post->category }}</span>
                <time class="text-xs text-slate-500">{{ optional($post->published_at)->format('d M Y') }}</time>
            </div>
            <h3 class="mt-3 line-clamp-2 text-lg font-extrabold text-slate-900">{{ $post->title }}</h3>
            <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">{{ $post->excerpt ?: str($post->body)->limit(130) }}</p>
        </div>
    </a>
</article>
