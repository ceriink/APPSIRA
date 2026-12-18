@props(['href', 'label', 'icon', 'active' => false, 'badge' => 0])

<a href="{{ $href }}" @class([
    'flex flex-col items-center gap-1 py-2 text-[10px] font-bold transition',
    'text-emerald-800' => $active,
    'text-slate-500 hover:text-emerald-800' => ! $active,
])>
    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
        @switch($icon)
            @case('home')
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V10Z"/>
                @break
            @case('people')
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m6-8a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6-7.5a4 4 0 0 1 0 7.5m4 8v-1.5a3.5 3.5 0 0 0-2.5-3.35"/>
                @break
            @case('search')
                <circle cx="10.8" cy="10.8" r="6.8" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="m16 16 5 5"/>
                @break
            @case('activity')
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12h4l3-8 4 16 3-8h4"/>
                @break
            @case('receipt')
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Zm3 5h6m-6 4h6m-6 4h3"/>
                @break
            @case('directory')
                <circle cx="9" cy="8" r="3" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M3.5 20v-1.2A4.8 4.8 0 0 1 8.3 14h1.4a4.8 4.8 0 0 1 4.8 4.8V20m2-13h4m-2-2v4m-2 7h4m-2-2v4"/>
                @break
            @case('bell')
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9Zm-8 12h4"/>
                @break
            @default
                <circle cx="12" cy="8" r="4" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M4 21a8 8 0 0 1 16 0"/>
        @endswitch
    </svg>
    <span class="relative">
        {{ $label }}
        @if ($badge > 0)
            <span class="absolute -right-4 -top-2 min-w-4 rounded-full bg-rose-600 px-1 text-center text-[9px] leading-4 text-white">{{ $badge > 99 ? '99+' : $badge }}</span>
        @endif
    </span>
</a>
