@extends('portal.layout')

@section('title', $profile->village_name ?: 'Beranda')

@section('content')
    <main>
        <section class="relative overflow-hidden bg-emerald-950 text-white">
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-700"></div>
            <div class="absolute -right-20 -top-32 h-96 w-96 rounded-full bg-lime-300/10 blur-3xl"></div>
            <div class="relative mx-auto grid max-w-7xl gap-12 px-5 py-20 lg:grid-cols-[1.3fr_.7fr] lg:items-center lg:py-28">
                <div>
                    <span class="rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-[.2em] text-emerald-100">Portal informasi resmi</span>
                    <h1 class="mt-7 max-w-3xl text-4xl font-black leading-tight sm:text-6xl">{{ $profile->village_name ?: 'Selamat Datang di Desa' }}</h1>
                    <p class="mt-5 max-w-2xl text-lg leading-8 text-emerald-100">{{ $profile->address ?: 'Profil, kabar, layanan, dan potensi desa dalam satu portal.' }}</p>
                    <div class="mt-9 flex flex-wrap gap-3">
                        <a href="#profil" class="rounded-xl bg-white px-6 py-3 font-bold text-emerald-900 transition hover:bg-emerald-50">Kenali Desa</a>
                        <a href="{{ route('portal.posts.index') }}" class="rounded-xl border border-white/30 px-6 py-3 font-bold text-white transition hover:bg-white/10">Baca Berita</a>
                    </div>
                </div>
                <div class="rounded-3xl border border-white/15 bg-white/10 p-7 shadow-2xl backdrop-blur">
                    <p class="text-sm font-bold uppercase tracking-wider text-emerald-200">Sambutan Kepala Desa</p>
                    <p class="mt-5 text-lg leading-8">{{ $profile->head_message ?: 'Selamat datang di portal informasi desa. Kami berkomitmen memberikan pelayanan yang terbuka, mudah dijangkau, dan bermanfaat bagi seluruh warga.' }}</p>
                    <div class="mt-7 border-t border-white/20 pt-5">
                        <p class="font-extrabold">{{ $profile->head_name ?: 'Kepala Desa' }}</p>
                        <p class="mt-1 text-sm text-emerald-200">{{ $profile->village_name ?: 'Pemerintah Desa' }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="profil" class="mx-auto max-w-7xl scroll-mt-24 px-5 py-16">
            <div class="grid gap-8 lg:grid-cols-[.8fr_1.2fr]">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[.18em] text-emerald-700">Profil dan identitas</p>
                    <h2 class="mt-3 text-3xl font-black text-slate-900">Mengenal {{ $profile->village_name ?: 'Desa Kami' }}</h2>
                    <p class="mt-4 leading-7 text-slate-600">Informasi wilayah dan layanan Pemerintah Desa.</p>
                    <dl class="mt-7 space-y-4 rounded-2xl border border-slate-200 bg-white p-6">
                        @foreach ([
                            'Kecamatan' => $profile->district,
                            'Kabupaten/Kota' => $profile->regency,
                            'Provinsi' => $profile->province,
                            'Alamat kantor' => $profile->address,
                            'Telepon' => $profile->phone,
                            'Email' => $profile->email,
                        ] as $label => $value)
                            @if ($value)
                                <div class="flex flex-col gap-1 border-b border-slate-100 pb-3 last:border-0 last:pb-0 sm:flex-row sm:justify-between">
                                    <dt class="text-sm font-semibold text-slate-500">{{ $label }}</dt>
                                    <dd class="text-sm font-bold text-slate-800">{{ $value }}</dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                </div>
                <div class="grid gap-5 md:grid-cols-2">
                    <article class="rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-200">
                        <h3 class="text-xl font-extrabold text-slate-900">Sejarah Desa</h3>
                        <p class="mt-4 whitespace-pre-line leading-7 text-slate-600">{{ $profile->history ?: 'Sejarah singkat desa akan ditampilkan di sini.' }}</p>
                    </article>
                    <article class="rounded-2xl bg-emerald-900 p-7 text-white shadow-sm">
                        <h3 class="text-xl font-extrabold">Visi</h3>
                        <p class="mt-4 whitespace-pre-line leading-7 text-emerald-50">{{ $profile->vision ?: 'Visi desa dapat dilengkapi oleh admin.' }}</p>
                    </article>
                    <article class="rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-200 md:col-span-2">
                        <h3 class="text-xl font-extrabold text-slate-900">Misi</h3>
                        <p class="mt-4 whitespace-pre-line leading-7 text-slate-600">{{ $profile->mission ?: 'Misi desa dapat dilengkapi oleh admin.' }}</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="bg-white py-16">
            <div class="mx-auto max-w-7xl px-5">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[.18em] text-emerald-700">Pemerintahan desa</p>
                        <h2 class="mt-2 text-3xl font-black text-slate-900">Perangkat Desa</h2>
                    </div>
                </div>
                @if ($officials->isNotEmpty())
                    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($officials as $official)
                            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                                @if ($official->photo_path)
                                    <img src="{{ asset('storage/'.$official->photo_path) }}" alt="Foto {{ $official->name }}" class="h-56 w-full object-cover">
                                @else
                                    <div class="grid h-56 place-items-center bg-emerald-100 text-5xl font-black text-emerald-800">{{ mb_substr($official->name, 0, 1) }}</div>
                                @endif
                                <div class="p-5">
                                    <h3 class="font-extrabold text-slate-900">{{ $official->name }}</h3>
                                    <p class="mt-1 text-sm font-bold text-emerald-700">{{ $official->position }}</p>
                                    @if ($official->bio)<p class="mt-3 text-sm leading-6 text-slate-600">{{ $official->bio }}</p>@endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="mt-6 rounded-2xl border border-dashed border-slate-300 p-8 text-center text-slate-500">Informasi perangkat desa akan segera diperbarui.</p>
                @endif
                <div class="mt-10">
                    <h3 class="text-xl font-extrabold">Struktur Organisasi Pemerintahan Desa</h3>
                    @if ($profile->organization_chart_path)
                        <img src="{{ asset('storage/'.$profile->organization_chart_path) }}" alt="Struktur organisasi {{ $profile->village_name }}" class="mx-auto mt-5 max-h-[42rem] rounded-2xl border border-slate-200 bg-white object-contain p-3">
                    @else
                        <p class="mt-4 rounded-2xl border border-dashed border-slate-300 p-6 text-sm text-slate-500">Bagan struktur organisasi dapat dilengkapi oleh admin.</p>
                    @endif
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-5 py-16">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[.18em] text-emerald-700">Kabar terbaru</p>
                    <h2 class="mt-2 text-3xl font-black text-slate-900">Berita dan Pengumuman</h2>
                </div>
                <a href="{{ route('portal.posts.index') }}" class="font-bold text-emerald-800 hover:underline">Semua informasi &rarr;</a>
            </div>
            @if ($posts->isNotEmpty())
                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                    @foreach ($posts as $post)
                        @include('portal.partials.post-card', ['post' => $post])
                    @endforeach
                </div>
            @else
                <p class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">Belum ada berita atau pengumuman yang diterbitkan.</p>
            @endif
        </section>

        <section class="bg-emerald-50 py-16">
            <div class="mx-auto grid max-w-7xl gap-14 px-5 lg:grid-cols-2">
                <div>
                    <div class="flex items-end justify-between gap-3">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-[.18em] text-emerald-700">Ekonomi lokal</p>
                            <h2 class="mt-2 text-3xl font-black text-slate-900">Produk UMKM</h2>
                        </div>
                        <a href="{{ route('portal.products.index') }}" class="text-sm font-bold text-emerald-800 hover:underline">Lihat semua &rarr;</a>
                    </div>
                    @if ($products->isNotEmpty())
                        <div class="mt-6 grid gap-5 sm:grid-cols-2">
                            @foreach ($products as $product)
                                @include('portal.partials.product-card', ['product' => $product])
                            @endforeach
                        </div>
                    @else
                        <p class="mt-6 rounded-2xl border border-dashed border-emerald-300 bg-white p-7 text-slate-500">Etalase produk warga akan tampil di sini.</p>
                    @endif
                </div>
                <div>
                    <div class="flex items-end justify-between gap-3">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-[.18em] text-emerald-700">Jelajahi desa</p>
                            <h2 class="mt-2 text-3xl font-black text-slate-900">Wisata dan Potensi</h2>
                        </div>
                        <a href="{{ route('portal.attractions.index') }}" class="text-sm font-bold text-emerald-800 hover:underline">Lihat semua &rarr;</a>
                    </div>
                    @if ($attractions->isNotEmpty())
                        <div class="mt-6 space-y-4">
                            @foreach ($attractions as $attraction)
                                @include('portal.partials.attraction-card', ['attraction' => $attraction])
                            @endforeach
                        </div>
                    @else
                        <p class="mt-6 rounded-2xl border border-dashed border-emerald-300 bg-white p-7 text-slate-500">Potensi dan destinasi desa akan tampil di sini.</p>
                    @endif
                </div>
            </div>
        </section>
    </main>
@endsection
