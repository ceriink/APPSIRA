<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div><h2 class="font-bold text-2xl text-gray-800">Direktori Tetangga</h2><p class="mt-1 text-sm text-gray-500">Untuk warga terdaftar · Data sensitif tidak ditampilkan</p></div>
            <a href="{{ route('warga.directory.privacy.edit') }}" class="rounded-xl bg-[#047857] hover:bg-[#064E3B] px-4 py-2 text-sm font-bold text-white">Atur privasi saya</a>
        </div>
    </x-slot>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if ($neighborhood)
                <section class="rounded-2xl bg-emerald-900 p-6 text-white">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-200">Lingkungan Anda</p>
                    <h3 class="mt-2 text-2xl font-black">{{ ['rt' => 'RT', 'rw' => 'RW', 'perumahan' => 'Perumahan'][$neighborhood->type] ?? $neighborhood->type }} {{ $neighborhood->name }}</h3>
                    @if ($neighborhood->parent)<p class="mt-1 text-sm text-emerald-100">Wilayah induk: RW {{ $neighborhood->parent->name }}</p>@endif
                    @if ($neighborhood->address_label)<p class="mt-2 text-sm text-emerald-100">{{ $neighborhood->address_label }}</p>@endif
                </section>
            @else
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">Data akun Anda belum terhubung ke RT/RW atau perumahan yang aktif. Hubungi admin agar data lingkungan Anda diperbarui. Anda tetap dapat melihat informasi lingkungan umum di bawah ini.</div>
            @endif
            <section class="overflow-hidden rounded-2xl bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 p-5">
                    <div><h3 class="font-extrabold">Tetangga satu lingkungan</h3><p class="mt-1 text-xs text-gray-500">Hanya warga yang memilih ikut direktori dan terdaftar di lingkungan Anda.</p></div>
                    @if ($neighborhood)<form method="GET" class="flex gap-2"><input name="search" value="{{ request('search') }}" maxlength="100" placeholder="Cari nama warga" class="rounded-xl border-gray-300 text-sm"><button class="rounded-xl bg-gray-900 px-4 py-2 text-sm font-bold text-white">Cari</button></form>@endif
                </div>
                @if (! $neighborhood)
                    <p class="p-8 text-center text-sm text-gray-500">Direktori tetangga tersedia setelah admin menghubungkan akun Anda ke sebuah lingkungan.</p>
                @elseif ($visibleMembers->isEmpty())
                    <p class="p-8 text-center text-sm text-gray-500">{{ request('search') ? 'Tidak ada warga yang cocok dengan pencarian.' : 'Belum ada tetangga yang memilih untuk muncul di direktori.' }}</p>
                @else
                    <div class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($visibleMembers as $member)
                            <article class="flex gap-4 rounded-xl border border-gray-100 p-4">
                                @if ($member->user->directory_photo_visible && $member->user->directory_photo_path)
                                    <img src="{{ route('warga.directory.photo', $member->user) }}" alt="Foto {{ $member->name }}" class="h-14 w-14 shrink-0 rounded-full object-cover">
                                @else
                                    <div class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-purple-100 text-lg font-black text-purple-800">{{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}</div>
                                @endif
                                <div class="min-w-0"><h4 class="truncate font-bold text-gray-900">{{ $member->name }}</h4><p class="text-xs text-gray-500">{{ $neighborhood->address_label ?: $neighborhood->name }}</p>
                                    @if ($member->user->directory_contact_visible)
                                        <div class="mt-2 space-y-1 text-xs">
                                            @if ($member->user->phone)<a href="tel:{{ $member->user->phone }}" class="block break-all font-semibold text-purple-700">{{ $member->user->phone }}</a>@endif
                                            @if ($member->user->email)<a href="mailto:{{ $member->user->email }}" class="block break-all text-purple-700">{{ $member->user->email }}</a>@endif
                                        </div>
                                    @else
                                        <p class="mt-2 text-xs text-gray-400">Kontak tidak dibagikan</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div class="border-t border-gray-100 p-5">{{ $visibleMembers->links() }}</div>
                @endif
            </section>
            <section class="grid gap-6 lg:grid-cols-2">
                <article class="overflow-hidden rounded-2xl bg-white shadow-sm">
                    <div class="border-b border-gray-100 p-5"><h3 class="font-extrabold">Daftar RT/RW dan perumahan</h3><p class="mt-1 text-xs text-gray-500">Informasi wilayah umum dan pengurus.</p></div>
                    <div class="divide-y divide-gray-100">
                        @forelse ($neighborhoods as $unit)
                            <div class="p-4"><div class="flex flex-wrap justify-between gap-2"><strong>{{ ['rt' => 'RT', 'rw' => 'RW', 'perumahan' => 'Perumahan'][$unit->type] ?? $unit->type }} {{ $unit->name }}</strong>@if ($unit->parent)<span class="text-xs text-gray-500">RW {{ $unit->parent->name }}</span>@endif</div>
                                @if ($unit->address_label)<p class="mt-1 text-sm text-gray-600">{{ $unit->address_label }}</p>@endif
                                @if ($unit->leader_name)<p class="mt-2 text-xs text-gray-600">Ketua: {{ $unit->leader_name }}</p>@endif
                                @if ($unit->leader_contact_public && $unit->leader_contact)<p class="mt-1 text-xs"><a class="font-semibold text-purple-700" href="tel:{{ $unit->leader_contact }}">{{ $unit->leader_contact }}</a></p>@endif
                                @if ($unit->description)<p class="mt-2 whitespace-pre-line text-sm text-gray-600">{{ $unit->description }}</p>@endif
                            </div>
                        @empty
                            <p class="p-5 text-sm text-gray-500">Informasi RT/RW belum tersedia.</p>
                        @endforelse
                    </div>
                </article>
                <article class="overflow-hidden rounded-2xl bg-white shadow-sm">
                    <div class="border-b border-gray-100 p-5"><h3 class="font-extrabold">Kegiatan dan informasi lingkungan</h3><p class="mt-1 text-xs text-gray-500">Kegiatan warga, kerja bakti, keamanan, kebersihan, dan fasilitas umum.</p></div>
                    <div class="divide-y divide-gray-100">
                        @forelse ($events as $event)
                            <div class="p-4"><span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-800">{{ ['activity' => 'Kegiatan', 'work_schedule' => 'Kerja bakti', 'security' => 'Keamanan', 'cleanliness' => 'Kebersihan', 'facility' => 'Fasilitas umum'][$event->category] ?? $event->category }}</span><h4 class="mt-2 font-bold">{{ $event->title }}</h4><p class="mt-1 whitespace-pre-line text-sm text-gray-600">{{ $event->description }}</p><p class="mt-2 text-xs text-gray-500">{{ $event->neighborhood?->name ?? 'Semua lingkungan' }} · {{ $event->starts_at?->translatedFormat('d F Y H:i') ?? 'Jadwal belum ditentukan' }} · {{ $event->location ?: 'Lokasi belum ditentukan' }}</p></div>
                        @empty
                            <p class="p-5 text-sm text-gray-500">Belum ada kegiatan atau informasi yang dipublikasikan.</p>
                        @endforelse
                    </div>
                </article>
            </section>
        </div>
    </div>
</x-app-layout>
