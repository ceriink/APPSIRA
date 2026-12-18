<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-800">Detail Penduduk</h2>
            <a href="{{ route('admin.residents.index') }}" class="text-sm font-bold text-purple-700">Kembali ke daftar</a>
        </div>
    </x-slot>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="text-xl font-black text-gray-900">{{ $resident->name }}</h3>
                <dl class="grid sm:grid-cols-2 gap-4 mt-5 text-sm">
                    <div><dt class="text-gray-500">NIK</dt><dd class="font-semibold">{{ $resident->nik }}</dd></div>
                    <div><dt class="text-gray-500">Nomor KK</dt><dd class="font-semibold">{{ $resident->family->kk_number }}</dd></div>
                    <div><dt class="text-gray-500">Alamat</dt><dd class="font-semibold">{{ $resident->family->address }}</dd></div>
                    <div><dt class="text-gray-500">Tempat/Tanggal lahir</dt><dd class="font-semibold">{{ $resident->birth_place ?: '-' }} / {{ $resident->birth_date?->format('d-m-Y') ?: '-' }}</dd></div>
                    <div><dt class="text-gray-500">Pekerjaan</dt><dd class="font-semibold">{{ $resident->occupation ?: '-' }}</dd></div>
                    <div><dt class="text-gray-500">Hubungan keluarga</dt><dd class="font-semibold">{{ $resident->family_role ?: '-' }}</dd></div>
                    <div><dt class="text-gray-500">Lingkungan</dt><dd class="font-semibold">{{ $resident->neighborhood?->name ?? 'Belum ditentukan' }}{{ $resident->neighborhood?->parent ? ' · RW '.$resident->neighborhood->parent->name : '' }}</dd></div>
                    <div><dt class="text-gray-500">Status kependudukan</dt><dd class="font-semibold capitalize">{{ $resident->status }}</dd></div>
                </dl>
            </section>
            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="font-extrabold text-lg">Anggota keluarga dalam KK yang sama</h3>
                    <p class="text-sm text-gray-500">{{ $resident->family->kk_number }} · {{ $resident->family->address }}</p>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach ($resident->family->residents as $member)
                        <a href="{{ route('admin.residents.show', $member) }}" class="p-4 flex justify-between gap-4 hover:bg-gray-50">
                            <span><strong>{{ $member->name }}</strong><span class="block text-xs text-gray-500">{{ $member->nik }} · {{ $member->family_role ?: 'Hubungan belum diisi' }}</span></span>
                            <span class="text-xs capitalize text-gray-600">{{ $member->status }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-extrabold text-lg">Riwayat status kependudukan</h3>
                <div class="mt-4 divide-y divide-gray-100">
                    @forelse ($resident->statusHistories as $history)
                        <p class="py-3 text-sm">{{ ucfirst($history->from_status ?? 'Terdaftar') }} → {{ ucfirst($history->to_status) }} · {{ $history->changed_at->format('d-m-Y H:i') }} · {{ $history->admin?->name ?? 'Admin' }}</p>
                    @empty
                        <p class="py-3 text-sm text-gray-500">Belum ada perubahan status.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
