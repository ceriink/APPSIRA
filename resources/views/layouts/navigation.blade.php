@php
    $user = auth()->user();
    $isAdmin = ($user->role ?? '') === 'admin';

    $unreadCount = 0;
    try {
        if ($user && method_exists($user, 'unreadNotifications')) {
            $unreadCount = $user->unreadNotifications()->count();
        }
    } catch (\Throwable $e) {
        $unreadCount = 0;
    }

    $resolveHref = function (?string $routeName, array $params = [], string $fallback = '#') {
        if ($routeName && \Illuminate\Support\Facades\Route::has($routeName)) {
            return route($routeName, $params);
        }
        return $fallback;
    };

    $isRouteActive = function (array $patterns) {
        foreach ($patterns as $pattern) {
            if (request()->routeIs($pattern)) {
                return true;
            }
        }
        return false;
    };

    $linkClass = function (bool $active) {
        return $active
            ? 'flex items-center justify-between gap-2.5 px-3.5 py-2.5 rounded-xl bg-white text-[#064E3B] font-semibold text-sm shadow-soft transition-all duration-150'
            : 'flex items-center justify-between gap-2.5 px-3.5 py-2.5 rounded-xl text-emerald-50/85 hover:bg-white/10 hover:text-white font-medium text-sm transition-all duration-150';
    };

    $iconClass = function (bool $active) {
        return $active ? 'w-4 h-4 text-[#047857] shrink-0' : 'w-4 h-4 text-emerald-300/80 shrink-0';
    };
@endphp

<aside
    :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-0 left-0 z-40 w-64 shrink-0 bg-[#064E3B] text-white flex flex-col justify-between transition-transform duration-200 ease-out border-r border-emerald-950/40"
    aria-label="Navigasi Utama SIMDES"
>
    {{-- Bagian Atas & Daftar Menu (Dapat Di-scroll) --}}
    <div class="flex-1 overflow-y-auto sidebar-scroll">
        {{-- Identitas Aplikasi --}}
        <div class="h-16 px-5 flex items-center justify-between border-b border-white/10">
            <a href="{{ $resolveHref('dashboard', [], url('/admin/dashboard')) }}" class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-[#10B981]/20 border border-[#10B981]/40 text-emerald-200 font-bold text-xs flex items-center justify-center shrink-0">
                    SD
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-extrabold tracking-tight text-white truncate">SIMDES</div>
                    <div class="text-[11px] text-emerald-200/75 truncate">Manajemen Desa &amp; Warga</div>
                </div>
            </a>

            <button
                type="button"
                @click="mobileSidebarOpen = false"
                class="lg:hidden p-1.5 rounded-lg text-emerald-200 hover:bg-white/10 hover:text-white transition"
                aria-label="Tutup sidebar"
            >
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        {{-- Menu Terkelompok --}}
        <nav class="px-3 py-4 space-y-5">
            <div>
                <div class="px-3.5 mb-2 text-[11px] font-semibold uppercase tracking-wider text-emerald-300/70">
                    Utama
                </div>
                <div class="space-y-1">
                    @php $dashActive = $isRouteActive(['dashboard', 'admin.dashboard', 'warga.dashboard']); @endphp
                    <a href="{{ $resolveHref('dashboard', [], url('/admin/dashboard')) }}" class="{{ $linkClass($dashActive) }}">
                        <span class="flex items-center gap-2.5 min-w-0">
                            <i data-lucide="layout-dashboard" class="{{ $iconClass($dashActive) }}"></i>
                            <span class="truncate">Dashboard</span>
                        </span>
                    </a>

                    @if ($isAdmin)
                        @php $portalActive = $isRouteActive(['admin.portal.*', 'admin.posts.*', 'admin.officials.*', 'admin.products.*', 'admin.attractions.*']); @endphp
                        <a href="{{ $resolveHref('admin.portal.index') }}" class="{{ $linkClass($portalActive) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <i data-lucide="globe" class="{{ $iconClass($portalActive) }}"></i>
                                <span class="truncate">Portal Desa</span>
                            </span>
                        </a>
                    @else
                        @php $homeActive = $isRouteActive(['home']); @endphp
                        <a href="{{ $resolveHref('home', [], url('/')) }}" class="{{ $linkClass($homeActive) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <i data-lucide="globe" class="{{ $iconClass($homeActive) }}"></i>
                                <span class="truncate">Portal Desa</span>
                            </span>
                        </a>
                    @endif
                </div>
            </div>

            @if ($isAdmin)
                <div>
                    <div class="px-3.5 mb-2 text-[11px] font-semibold uppercase tracking-wider text-emerald-300/70">
                        Kependudukan &amp; Layanan
                    </div>
                    <div class="space-y-1">
                        @php $resActive = $isRouteActive(['admin.residents.*']); @endphp
                        <a href="{{ $resolveHref('admin.residents.index') }}" class="{{ $linkClass($resActive) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <i data-lucide="users" class="{{ $iconClass($resActive) }}"></i>
                                <span class="truncate">Data Penduduk</span>
                            </span>
                        </a>

                        @php $citActive = $isRouteActive(['admin.citizens.*']); @endphp
                        <a href="{{ $resolveHref('admin.citizens.index') }}" class="{{ $linkClass($citActive) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <i data-lucide="user-check" class="{{ $iconClass($citActive) }}"></i>
                                <span class="truncate">Akun Warga</span>
                            </span>
                        </a>

                        @php $rtActive = $isRouteActive(['admin.neighborhoods.*', 'admin.neighborhood-events.*']); @endphp
                        <a href="{{ $resolveHref('admin.neighborhoods.index') }}" class="{{ $linkClass($rtActive) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <i data-lucide="map-pinned" class="{{ $iconClass($rtActive) }}"></i>
                                <span class="truncate">Data RT/RW</span>
                            </span>
                        </a>
                    </div>
                </div>

                <div>
                    <div class="px-3.5 mb-2 text-[11px] font-semibold uppercase tracking-wider text-emerald-300/70">
                        Keuangan &amp; Monitoring
                    </div>
                    <div class="space-y-1">
                        @php $finActive = $isRouteActive(['admin.neighborhood-finance.*']); @endphp
                        <a href="{{ $resolveHref('admin.neighborhood-finance.index') }}" class="{{ $linkClass($finActive) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <i data-lucide="wallet" class="{{ $iconClass($finActive) }}"></i>
                                <span class="truncate">Kas Lingkungan</span>
                            </span>
                        </a>

                        @php $notifActive = $isRouteActive(['admin.notifications.*']); @endphp
                        <a href="{{ $resolveHref('admin.notifications.index') }}" class="{{ $linkClass($notifActive) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <i data-lucide="bell" class="{{ $iconClass($notifActive) }}"></i>
                                <span class="truncate">Notifikasi</span>
                            </span>
                            @if ($unreadCount > 0)
                                <span class="px-2 py-0.5 text-[11px] font-bold rounded-full {{ $notifActive ? 'bg-[#047857] text-white' : 'bg-rose-500 text-white' }}">
                                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                </span>
                            @endif
                        </a>

                        @php $actActive = $isRouteActive(['admin.activity.*']); @endphp
                        <a href="{{ $resolveHref('admin.activity.index') }}" class="{{ $linkClass($actActive) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <i data-lucide="activity" class="{{ $iconClass($actActive) }}"></i>
                                <span class="truncate">Aktivitas</span>
                            </span>
                        </a>
                    </div>
                </div>
            @else
                <div>
                    <div class="px-3.5 mb-2 text-[11px] font-semibold uppercase tracking-wider text-emerald-300/70">
                        Layanan Warga
                    </div>
                    <div class="space-y-1">
                        @php $wNotifActive = $isRouteActive(['portal.notifications.*']); @endphp
                        <a href="{{ $resolveHref('portal.notifications.index') }}" class="{{ $linkClass($wNotifActive) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <i data-lucide="bell" class="{{ $iconClass($wNotifActive) }}"></i>
                                <span class="truncate">Notifikasi</span>
                            </span>
                            @if ($unreadCount > 0)
                                <span class="px-2 py-0.5 text-[11px] font-bold rounded-full {{ $wNotifActive ? 'bg-[#047857] text-white' : 'bg-rose-500 text-white' }}">
                                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                </span>
                            @endif
                        </a>

                        @php $dirActive = $isRouteActive(['warga.directory.*']); @endphp
                        <a href="{{ $resolveHref('warga.directory.index') }}" class="{{ $linkClass($dirActive) }}">
                            <span class="flex items-center gap-2.5 min-w-0">
                                <i data-lucide="contact" class="{{ $iconClass($dirActive) }}"></i>
                                <span class="truncate">Direktori Tetangga</span>
                            </span>
                        </a>
                    </div>
                </div>
            @endif
        </nav>
    </div>

    {{-- Profil & Tombol Logout di Bagian Bawah --}}
    <div class="p-3 border-t border-white/10 bg-emerald-950/35 space-y-2">
        <a
            href="{{ $resolveHref('profile.edit') }}"
            class="flex items-center gap-2.5 px-3 py-2 rounded-xl hover:bg-white/10 transition"
        >
            <div class="w-8 h-8 rounded-lg bg-emerald-700/70 border border-white/15 text-xs font-bold flex items-center justify-center shrink-0">
                {{ strtoupper(mb_substr($user->name ?? 'AD', 0, 2)) }}
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-xs font-semibold text-white truncate">{{ $user->name ?? 'Administrator' }}</div>
                <div class="text-[11px] text-emerald-200/75 truncate">{{ ucfirst($user->role ?? 'Admin') }}</div>
            </div>
        </a>

        @if (\Illuminate\Support\Facades\Route::has('logout'))
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-emerald-100 hover:bg-rose-500/20 hover:text-rose-100 border border-white/10 transition cursor-pointer"
                >
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    <span>Keluar</span>
                </button>
            </form>
        @endif
    </div>
</aside>

{{-- Navigasi Bawah Mobile --}}
<nav class="fixed inset-x-0 bottom-0 z-30 border-t border-[#E2E8F0] bg-white/95 backdrop-blur px-2 py-1.5 sm:hidden" aria-label="Navigasi bawah">
    <div class="grid grid-cols-5 gap-1 text-center">
        @if ($isAdmin)
            <a href="{{ $resolveHref('admin.dashboard') }}" class="flex flex-col items-center justify-center py-1 rounded-lg text-[11px] font-medium {{ request()->routeIs('admin.dashboard') ? 'text-[#047857] font-semibold bg-emerald-50/80' : 'text-[#64748B]' }}">
                <i data-lucide="home" class="w-4 h-4 mb-0.5"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ $resolveHref('admin.residents.index') }}" class="flex flex-col items-center justify-center py-1 rounded-lg text-[11px] font-medium {{ request()->routeIs('admin.residents.*') ? 'text-[#047857] font-semibold bg-emerald-50/80' : 'text-[#64748B]' }}">
                <i data-lucide="users" class="w-4 h-4 mb-0.5"></i>
                <span>Penduduk</span>
            </a>
            <a href="{{ $resolveHref('admin.search') }}" class="flex flex-col items-center justify-center py-1 rounded-lg text-[11px] font-medium {{ request()->routeIs('admin.search') ? 'text-[#047857] font-semibold bg-emerald-50/80' : 'text-[#64748B]' }}">
                <i data-lucide="search" class="w-4 h-4 mb-0.5"></i>
                <span>Cari</span>
            </a>
            <a href="{{ $resolveHref('admin.notifications.index') }}" class="relative flex flex-col items-center justify-center py-1 rounded-lg text-[11px] font-medium {{ request()->routeIs('admin.notifications.*') ? 'text-[#047857] font-semibold bg-emerald-50/80' : 'text-[#64748B]' }}">
                <i data-lucide="bell" class="w-4 h-4 mb-0.5"></i>
                <span>Info</span>
                @if ($unreadCount > 0)
                    <span class="absolute top-0.5 right-3 w-2 h-2 rounded-full bg-rose-600"></span>
                @endif
            </a>
        @else
            <a href="{{ $resolveHref('warga.dashboard') }}" class="flex flex-col items-center justify-center py-1 rounded-lg text-[11px] font-medium {{ request()->routeIs('warga.dashboard') ? 'text-[#047857] font-semibold bg-emerald-50/80' : 'text-[#64748B]' }}">
                <i data-lucide="home" class="w-4 h-4 mb-0.5"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ $resolveHref('warga.dues.index') }}" class="flex flex-col items-center justify-center py-1 rounded-lg text-[11px] font-medium {{ request()->routeIs('warga.dues.*') ? 'text-[#047857] font-semibold bg-emerald-50/80' : 'text-[#64748B]' }}">
                <i data-lucide="receipt" class="w-4 h-4 mb-0.5"></i>
                <span>Tagihan</span>
            </a>
            <a href="{{ $resolveHref('warga.directory.index') }}" class="flex flex-col items-center justify-center py-1 rounded-lg text-[11px] font-medium {{ request()->routeIs('warga.directory.*') ? 'text-[#047857] font-semibold bg-emerald-50/80' : 'text-[#64748B]' }}">
                <i data-lucide="contact" class="w-4 h-4 mb-0.5"></i>
                <span>Direktori</span>
            </a>
            <a href="{{ $resolveHref('portal.notifications.index') }}" class="relative flex flex-col items-center justify-center py-1 rounded-lg text-[11px] font-medium {{ request()->routeIs('portal.notifications.*') ? 'text-[#047857] font-semibold bg-emerald-50/80' : 'text-[#64748B]' }}">
                <i data-lucide="bell" class="w-4 h-4 mb-0.5"></i>
                <span>Info</span>
            </a>
        @endif
        <a href="{{ $resolveHref('profile.edit') }}" class="flex flex-col items-center justify-center py-1 rounded-lg text-[11px] font-medium {{ request()->routeIs('profile.*') ? 'text-[#047857] font-semibold bg-emerald-50/80' : 'text-[#64748B]' }}">
            <i data-lucide="user" class="w-4 h-4 mb-0.5"></i>
            <span>Akun</span>
        </a>
    </div>
</nav>