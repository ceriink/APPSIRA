<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-black text-slate-900">Pencarian global</h2>
            <p class="mt-1 text-sm text-slate-500">Cari penduduk, akun, layanan, konten, tagihan, dan transaksi dalam satu tempat.</p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('admin.search') }}" class="grid gap-4 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm md:grid-cols-6">
                <div class="md:col-span-2">
                    <label for="q" class="mb-1 block text-sm font-bold text-slate-700">Kata kunci</label>
                    <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="120" placeholder="Nama, NIK, judul, kategori..." class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-700 focus:ring-emerald-700">
                </div>
                <div>
                    <label for="module" class="mb-1 block text-sm font-bold text-slate-700">Modul</label>
                    <select id="module" name="module" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-700 focus:ring-emerald-700">
                        <option value="all">Semua modul</option>
                        @foreach ($modules as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['module'] ?? 'all') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="category" class="mb-1 block text-sm font-bold text-slate-700">Kategori/status</label>
                    <input id="category" name="category" value="{{ $filters['category'] ?? '' }}" maxlength="100" placeholder="Opsional" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-700 focus:ring-emerald-700">
                </div>
                <div>
                    <label for="from" class="mb-1 block text-sm font-bold text-slate-700">Dari tanggal</label>
                    <input id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-700 focus:ring-emerald-700">
                </div>
                <div>
                    <label for="to" class="mb-1 block text-sm font-bold text-slate-700">Sampai tanggal</label>
                    <input id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}" class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-700 focus:ring-emerald-700">
                </div>
                <div class="md:col-span-6 flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs text-slate-500">Pencarian hanya menampilkan data yang dapat diakses admin.</p>
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-800 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-900 disabled:opacity-60" data-loading-label="Mencari...">
                        Cari data
                    </button>
                </div>
            </form>

            @if ($errors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">{{ $errors->first() }}</div>
            @endif

            @if (filled($filters['q'] ?? null) || filled($filters['category'] ?? null) || filled($filters['from'] ?? null) || filled($filters['to'] ?? null))
                <div class="space-y-4">
                    <p class="text-sm font-semibold text-slate-600">{{ count($results) }} hasil ditemukan</p>
                    @forelse ($results as $result)
                        <a href="{{ $result['url'] }}" class="flex flex-col gap-2 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:border-emerald-200 hover:shadow-md sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wide text-emerald-800">{{ $result['module'] }}@if ($result['category']) · {{ $result['category'] }}@endif</span>
                                <h3 class="mt-1 font-extrabold text-slate-900">{{ $result['title'] }}</h3>
                                <p class="mt-1 text-sm text-slate-600">{{ $result['detail'] }}</p>
                            </div>
                            <time class="shrink-0 text-xs text-slate-500">{{ $result['date'] ? \Illuminate\Support\Carbon::parse($result['date'])->translatedFormat('d M Y') : 'Tanpa tanggal' }}</time>
                        </a>
                    @empty
                        <x-empty-state title="Belum ada hasil" description="Coba ubah kata kunci, modul, kategori, atau rentang tanggal." />
                    @endforelse
                </div>
            @else
                <x-empty-state title="Mulai pencarian" description="Masukkan kata kunci atau pilih filter untuk mencari data di seluruh modul administrasi." />
            @endif
        </div>
    </div>
</x-app-layout>
