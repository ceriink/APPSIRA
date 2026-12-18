<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-black text-slate-800">Kelola Portal Desa</h2>
    </x-slot>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <section class="rounded-3xl bg-gradient-to-r from-emerald-900 to-teal-700 p-8 text-white">
                <p class="text-sm font-bold uppercase tracking-widest text-emerald-100">Pusat informasi desa</p>
                <h1 class="mt-2 text-3xl font-black">Kelola konten publik</h1>
                <p class="mt-3 max-w-2xl text-emerald-50">Perbarui profil, berita, perangkat desa, UMKM, dan potensi lokal. Berita atau pengumuman yang diterbitkan akan mengirim notifikasi kepada warga.</p>
                <a href="{{ route('portal.home') }}" class="mt-5 inline-block rounded-xl bg-white px-5 py-3 font-bold text-emerald-900">Lihat beranda publik &rarr;</a>
            </section>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['Profil Desa', 'Identitas, sambutan, visi misi, dan struktur organisasi.', route('admin.portal.profile.edit'), 'Atur profil'],
                    ['Berita & Pengumuman', $counts['posts'].' konten, '.$counts['drafts'].' draft.', route('admin.posts.index'), 'Kelola konten'],
                    ['Perangkat Desa', $counts['officials'].' profil perangkat.', route('admin.officials.index'), 'Kelola perangkat'],
                    ['Etalase UMKM', $counts['products'].' produk lokal.', route('admin.products.index'), 'Kelola UMKM'],
                    ['Wisata & Potensi', $counts['attractions'].' lokasi atau potensi.', route('admin.attractions.index'), 'Kelola potensi'],
                    ['Registri Penduduk', 'Daftar penduduk untuk validasi registrasi akun warga.', route('admin.residents.index'), 'Kelola penduduk'],
                ] as [$title, $description, $url, $action])
                    <a href="{{ $url }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <h2 class="text-xl font-extrabold text-slate-900">{{ $title }}</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $description }}</p>
                        <p class="mt-5 text-sm font-bold text-emerald-800">{{ $action }} &rarr;</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
