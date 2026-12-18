<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard — SIMDES' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            dark: '#064E3B',
                            primary: '#047857',
                            accent: '#10B981',
                            surface: '#F8FAFC',
                            card: '#FFFFFF',
                            ink: '#1E293B',
                            muted: '#64748B',
                            line: '#E2E8F0',
                        }
                    },
                    boxShadow: {
                        soft: '0 1px 3px 0 rgba(15, 23, 42, 0.04), 0 1px 2px -1px rgba(15, 23, 42, 0.03)',
                        cardHover: '0 10px 25px -5px rgba(6, 78, 59, 0.08), 0 4px 10px -6px rgba(15, 23, 42, 0.04)',
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            background-color: #F8FAFC;
            color: #1E293B;
            font-family: "Plus Jakarta Sans", "Inter", system-ui, sans-serif;
        }
        .sidebar-scroll::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.16);
            border-radius: 9999px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.28);
        }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#1E293B] antialiased overflow-x-hidden" x-data="{ mobileSidebarOpen: false }">
<div class="min-h-screen flex">

    {{-- Backdrop Mobile Drawer --}}
    <div
        x-show="mobileSidebarOpen"
        x-transition.opacity
        @click="mobileSidebarOpen = false"
        class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-[1px] lg:hidden"
        style="display: none;"
    ></div>

    {{-- Sidebar Kiri --}}
    @include('layouts.navigation')

    {{-- Wrapper Kanan (Header + Konten) --}}
    <div class="flex-1 min-w-0 lg:pl-64 flex flex-col">

        {{-- Header Dashboard Minimalis --}}
        <header class="sticky top-0 z-20 h-16 bg-white/95 backdrop-blur border-b border-[#E2E8F0] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 shadow-soft">
            <div class="flex items-center gap-3 flex-1 max-w-xl">
                <button
                    type="button"
                    @click="mobileSidebarOpen = true"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-[#E2E8F0] bg-white text-[#1E293B] hover:bg-emerald-50 hover:text-[#047857] hover:border-emerald-200 transition"
                    aria-label="Buka menu navigasi"
                >
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>

                @php
                    $authUser = auth()->user();
                    $isAdmin = ($authUser->role ?? '') === 'admin';
                    $searchAction = ($isAdmin && \Illuminate\Support\Facades\Route::has('admin.search'))
                        ? route('admin.search')
                        : url()->current();
                    $searchValue = request('q', '');
                @endphp

                <form method="GET" action="{{ $searchAction }}" class="flex items-center gap-2 w-full">
                    <div class="relative flex-1">
                        <i data-lucide="search" class="w-4 h-4 text-[#64748B] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input
                            type="text"
                            name="q"
                            value="{{ $searchValue }}"
                            placeholder="Cari data warga, surat, kas, atau kegiatan..."
                            class="w-full h-10 pl-10 pr-3.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] text-sm text-[#1E293B] placeholder:text-[#64748B] focus:outline-none focus:bg-white focus:border-[#047857] focus:ring-2 focus:ring-emerald-600/15 transition"
                        >
                    </div>
                    <button
                        type="submit"
                        class="h-10 px-4 rounded-xl bg-[#047857] hover:bg-[#064E3B] text-white text-xs sm:text-sm font-semibold transition shrink-0 cursor-pointer"
                    >
                        Cari
                    </button>
                </form>
            </div>

            {{-- Notifikasi + Identitas Admin + Dropdown Profil --}}
            <div class="flex items-center gap-2.5 sm:gap-3.5 shrink-0">
                @php
                    $unreadCount = 0;
                    $recentNotifications = collect();
                    try {
                        if ($authUser && method_exists($authUser, 'unreadNotifications')) {
                            $unreadCount =$authUser->unreadNotifications()->count();
                            $recentNotifications =$authUser->notifications()->latest()->take(5)->get();
                        }
                    } catch (\Throwable $e) {$unreadCount = 0;
                        $recentNotifications = collect();
                    }

                    $notifRoute = $isAdmin
                        ? (\Illuminate\Support\Facades\Route::has('admin.notifications.index') ? route('admin.notifications.index') : '#')
                        : (\Illuminate\Support\Facades\Route::has('portal.notifications.index') ? route('portal.notifications.index') : '#');
                @endphp

                {{-- Dropdown Notifikasi --}}
                <div class="relative" x-data="{ openNotif: false }" @click.outside="openNotif = false">
                    <button
                        type="button"
                        @click="openNotif = !openNotif"
                        class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl border border-[#E2E8F0] bg-white text-[#1E293B] hover:bg-emerald-50/70 hover:border-emerald-200 hover:text-[#047857] transition cursor-pointer"
                        aria-label="Notifikasi"
                    >
                        <i data-lucide="bell" class="w-4 h-4"></i>
                        @if ($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center">
                                {{ $unreadCount > 99 ? '99+' :$unreadCount }}
                            </span>
                        @endif
                    </button>

                    <div
                        x-show="openNotif"
                        x-transition
                        class="absolute right-0 mt-2 w-80 rounded-2xl bg-white border border-[#E2E8F0] shadow-cardHover overflow-hidden z-50"
                        style="display: none;"
                    >
                        <div class="px-4 py-3 border-b border-[#E2E8F0] flex items-center justify-between bg-[#F8FAFC]">
                            <span class="text-xs font-bold text-[#1E293B]">Notifikasi Terbaru</span>
                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-[#047857]">
                                {{ $unreadCount }} belum dibaca
                            </span>
                        </div>
                        <div class="divide-y divide-[#E2E8F0] max-h-72 overflow-y-auto">
                            @forelse ($recentNotifications as $notif)
                                @php
                                    $msg = $notif->data['message'] ?? $notif->data['title'] ?? 'Pembaruan sistem desa';
                                @endphp
                                <div class="px-4 py-3 text-xs {{ is_null($notif->read_at) ? 'bg-emerald-50/40' : 'bg-white' }}">
                                    <p class="font-medium text-[#1E293B] leading-snug">{{ $msg }}</p>
                                    <span class="text-[11px] text-[#64748B] mt-1 block">{{ optional($notif->created_at)->diffForHumans() }}</span>
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-[#64748B]">
                                    Belum ada notifikasi baru.
                                </div>
                            @endforelse
                        </div>
                        <a href="{{ $notifRoute }}" class="block px-4 py-2.5 text-center text-xs font-semibold text-[#047857] hover:bg-emerald-50/60 border-t border-[#E2E8F0] transition">
                            Lihat Semua Notifikasi
                        </a>
                    </div>
                </div>

                {{-- Dropdown Profil Admin --}}
                <div class="relative" x-data="{ openProfile: false }" @click.outside="openProfile = false">
                    <button
                        type="button"
                        @click="openProfile = !openProfile"
                        class="flex items-center gap-2.5 pl-1.5 pr-2.5 py-1 rounded-xl border border-transparent hover:border-[#E2E8F0] hover:bg-[#F8FAFC] transition cursor-pointer"
                    >
                        <div class="w-9 h-9 rounded-xl bg-[#064E3B] text-white text-xs font-bold flex items-center justify-center shrink-0">
                            {{ strtoupper(mb_substr($authUser->name ?? 'AD', 0, 2)) }}
                        </div>
                        <div class="hidden md:block text-left leading-tight">
                            <div class="text-xs font-bold text-[#1E293B] max-w-[140px] truncate">{{ $authUser->name ?? 'Administrator' }}</div>
                            <div class="text-[11px] font-medium text-[#64748B]">{{ ucfirst($authUser->role ?? 'Admin') }}</div>
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-[#64748B] hidden sm:block"></i>
                    </button>

                    <div
                        x-show="openProfile"
                        x-transition
                        class="absolute right-0 mt-2 w-52 rounded-2xl bg-white border border-[#E2E8F0] shadow-cardHover py-1.5 z-50"
                        style="display: none;"
                    >
                        <div class="px-3.5 py-2 border-b border-[#E2E8F0]">
                            <div class="text-xs font-bold text-[#1E293B] truncate">{{ $authUser->name ?? 'Administrator' }}</div>
                            <div class="text-[11px] text-[#64748B] truncate">{{ $authUser->email ?? '' }}</div>
                        </div>

                        @if (\Illuminate\Support\Facades\Route::has('profile.edit'))
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-xs font-medium text-[#1E293B] hover:bg-emerald-50/70 hover:text-[#047857] transition">
                                <i data-lucide="user-cog" class="w-4 h-4 text-[#64748B]"></i>
                                <span>Pengaturan Profil</span>
                            </a>
                        @endif

                        @if (\Illuminate\Support\Facades\Route::has('logout'))
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-3.5 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                    <i data-lucide="log-out" class="w-4 h-4"></i>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </header>

        {{-- Konten Utama --}}
        <main id="dashboard-main" class="flex-1 px-4 sm:px-6 lg:px-8 py-6 space-y-6">
            @isset($header)
                <div class="mb-2">
                    {{ $header }}
                </div>
            @endisset

            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) {
            window.lucide.createIcons();
        }
    });
</script>
@stack('scripts')
</body>
</html>