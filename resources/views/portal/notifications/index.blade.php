@extends('portal.layout')

@section('title', 'Notifikasi')

@section('content')
    <main class="mx-auto max-w-4xl px-5 py-14">
        <p class="text-sm font-bold uppercase tracking-[.18em] text-emerald-700">Informasi terbaru</p>
        <h1 class="mt-2 text-4xl font-black text-slate-900">Notifikasi</h1>
        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
            @if (auth()->user()->role === 'warga')
                <a href="{{ route('portal.notifications.preferences.edit') }}" class="rounded-xl border border-emerald-200 px-4 py-2 text-sm font-bold text-emerald-800 hover:bg-emerald-50">Preferensi notifikasi</a>
            @endif
            @if ($notifications->total() > 0)
                <form method="POST" action="{{ auth()->user()->role === 'admin' ? route('admin.notifications.read-all') : route('portal.notifications.read-all') }}">
                    @csrf
                    @method('PATCH')
                    <button class="rounded-xl bg-emerald-800 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-900">Tandai semua dibaca</button>
                </form>
            @endif
        </div>
        @if (session('success'))
            <p class="mt-5 rounded-xl bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
        @endif
        <div class="mt-8 space-y-4">
            @forelse ($notifications as $notification)
                <article class="rounded-2xl border {{ $notification->read_at ? 'border-slate-200 bg-white' : 'border-emerald-300 bg-emerald-50' }} p-5">
                    <a href="{{ $notification->data['url'] ?? route('portal.posts.index') }}" class="font-extrabold text-slate-900 hover:text-emerald-800">{{ $notification->data['title'] ?? 'Informasi baru' }}</a>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $notification->data['excerpt'] ?? 'Ada informasi terbaru dari desa.' }}</p>
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500">
                        @php
                            $types = \App\Models\NotificationPreference::CATEGORIES;
                            $type = $notification->data['notification_type'] ?? null;
                        @endphp
                        <span>{{ $notification->created_at->format('d M Y, H:i') }} &middot; {{ $types[$type] ?? ucfirst($notification->data['category'] ?? 'Informasi') }}</span>
                        @unless ($notification->read_at)
                            <form method="POST" action="{{ auth()->user()->role === 'admin' ? route('admin.notifications.read', $notification->id) : route('portal.notifications.read', $notification->id) }}">
                                @csrf
                                @method('PATCH')
                                <button class="font-bold text-emerald-800 hover:underline">Tandai sudah dibaca</button>
                            </form>
                        @endunless
                    </div>
                </article>
            @empty
                @if (auth()->user()->role === 'warga')
                    <x-empty-state title="Belum ada notifikasi" description="Berita, tagihan, pembaruan layanan, dan informasi penting akan tampil di sini." action-href="{{ route('portal.notifications.preferences.edit') }}" action-label="Atur preferensi" />
                @else
                    <x-empty-state title="Belum ada notifikasi" description="Pemberitahuan administrasi akan tampil di sini." />
                @endif
            @endforelse
        </div>
        <div class="mt-8">{{ $notifications->links() }}</div>
    </main>
@endsection
