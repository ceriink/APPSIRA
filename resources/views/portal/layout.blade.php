<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $profile->village_name ?: 'Portal Desa') - Portal Desa</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">
    @php
        $isWarga = auth()->check() && auth()->user()->role === 'warga';
        $unreadCount = auth()->check() ? auth()->user()->unreadNotifications()->count() : 0;
    @endphp
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4">
            <a href="{{ route('portal.home') }}" class="flex items-center gap-3">
                @if ($profile->logo_path)
                    <img src="{{ asset('storage/'.$profile->logo_path) }}" alt="Logo {{ $profile->village_name }}" class="h-11 w-11 rounded-xl object-cover">
                @else
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-emerald-700 text-sm font-black text-white">DESA</span>
                @endif
                <span>
                    <span class="block text-sm font-extrabold text-slate-900">{{ $profile->village_name ?: 'Portal Desa' }}</span>
                    <span class="block text-xs text-slate-500">Informasi dan layanan desa</span>
                </span>
            </a>
            <nav class="hidden items-center gap-6 text-sm font-semibold text-slate-600 lg:flex">
                <a href="{{ route('portal.home') }}#profil" class="hover:text-emerald-700">Profil</a>
                <a href="{{ route('portal.posts.index') }}" class="hover:text-emerald-700">Berita</a>
                <a href="{{ route('portal.products.index') }}" class="hover:text-emerald-700">UMKM</a>
                <a href="{{ route('portal.attractions.index') }}" class="hover:text-emerald-700">Wisata & Potensi</a>
                <a href="{{ route('neighborhood-finance.public') }}" class="hover:text-emerald-700">Kas Lingkungan</a>
            </nav>
            <div class="flex items-center gap-2">
                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.notifications.index') }}" class="relative rounded-xl border border-slate-200 px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50" aria-label="Notifikasi">
                            Notifikasi
                            @if ($unreadCount)
                                <span class="ml-1 rounded-full bg-rose-600 px-2 py-0.5 text-xs text-white">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.portal.index') }}" class="rounded-xl border border-emerald-700 px-4 py-2 text-sm font-bold text-emerald-800 hover:bg-emerald-50">Kelola Portal</a>
                    @elseif ($isWarga)
                        <a href="{{ route('portal.notifications.index') }}" class="relative rounded-xl border border-slate-200 px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50" aria-label="Notifikasi">
                            Notifikasi
                            @if ($unreadCount)
                                <span class="ml-1 rounded-full bg-rose-600 px-2 py-0.5 text-xs text-white">{{ $unreadCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('warga.directory.index') }}" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">Direktori</a>
                    @endif
                    <a href="{{ route('dashboard') }}" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-800">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-100">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-800">Daftar</a>
                @endauth
            </div>
        </div>
        <nav class="mx-auto flex max-w-7xl gap-5 overflow-x-auto px-5 pb-3 text-sm font-semibold text-slate-600 lg:hidden" aria-label="Navigasi utama">
            <a href="{{ route('portal.home') }}#profil" class="shrink-0 hover:text-emerald-700">Profil</a>
            <a href="{{ route('portal.posts.index') }}" class="shrink-0 hover:text-emerald-700">Berita</a>
            <a href="{{ route('portal.products.index') }}" class="shrink-0 hover:text-emerald-700">UMKM</a>
            <a href="{{ route('portal.attractions.index') }}" class="shrink-0 hover:text-emerald-700">Wisata & Potensi</a>
            <a href="{{ route('neighborhood-finance.public') }}" class="shrink-0 hover:text-emerald-700">Kas Lingkungan</a>
            @if ($isWarga)<a href="{{ route('warga.directory.index') }}" class="shrink-0 hover:text-emerald-700">Direktori Tetangga</a>@elseif (auth()->check() && auth()->user()->role === 'admin')<a href="{{ route('admin.notifications.index') }}" class="shrink-0 hover:text-emerald-700">Notifikasi @if ($unreadCount)({{ $unreadCount }})@endif</a>@endif
        </nav>
    </header>

    @yield('content')

    <footer class="mt-16 border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-8 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ $profile->village_name ?: 'Portal Desa' }}. Informasi resmi desa.</p>
            <p>{{ $profile->address ?: 'Alamat kantor desa dapat diperbarui melalui panel admin.' }}</p>
        </div>
    </footer>

    @if ($isWarga && config('webpush.public_key') && config('webpush.private_key'))
        <div class="fixed bottom-5 right-5 z-40">
            <button id="enable-push" type="button" class="rounded-full bg-emerald-700 px-5 py-3 text-sm font-bold text-white shadow-xl hover:bg-emerald-800">
                Aktifkan notifikasi
            </button>
            <p id="push-status" class="mt-2 hidden max-w-xs rounded-lg bg-white p-3 text-xs shadow-lg" role="status"></p>
        </div>
        <script>
            const pushButton = document.getElementById('enable-push');
            const pushStatus = document.getElementById('push-status');
            const vapidPublicKey = @json(config('webpush.public_key'));

            function decodeVapidKey(value) {
                const padding = '='.repeat((4 - value.length % 4) % 4);
                const raw = atob((value + padding).replace(/-/g, '+').replace(/_/g, '/'));
                return Uint8Array.from(raw, character => character.charCodeAt(0));
            }

            async function saveSubscription(subscription) {
                const response = await fetch(@json(route('push-subscriptions.store')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({...subscription.toJSON(), contentEncoding: 'aes128gcm'}),
                });
                if (!response.ok) {
                    throw new Error('Pendaftaran notifikasi gagal. Silakan coba lagi.');
                }
                pushButton.textContent = 'Notifikasi aktif';
                pushButton.disabled = true;
                pushStatus.textContent = 'Notifikasi desa berhasil diaktifkan pada perangkat ini.';
                pushStatus.classList.remove('hidden');
            }

            if ('serviceWorker' in navigator && 'PushManager' in window) {
                navigator.serviceWorker.register('/service-worker.js').then(async registration => {
                    const subscription = await registration.pushManager.getSubscription();
                    if (subscription) {
                        await saveSubscription(subscription);
                    }
                }).catch(() => {
                    pushStatus.textContent = 'Peramban tidak dapat menyiapkan notifikasi pada perangkat ini.';
                    pushStatus.classList.remove('hidden');
                });
            } else {
                pushButton.disabled = true;
                pushStatus.textContent = 'Peramban ini belum mendukung Web Push.';
                pushStatus.classList.remove('hidden');
            }

            pushButton.addEventListener('click', async () => {
                try {
                    const registration = await navigator.serviceWorker.ready;
                    const subscription = await registration.pushManager.subscribe({
                        userVisibleOnly: true,
                        applicationServerKey: decodeVapidKey(vapidPublicKey),
                    });
                    await saveSubscription(subscription);
                } catch (error) {
                    pushStatus.textContent = error.message || 'Notifikasi tidak dapat diaktifkan.';
                    pushStatus.classList.remove('hidden');
                }
            });
        </script>
    @endif
</body>
</html>
