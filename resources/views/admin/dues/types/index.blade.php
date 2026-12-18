<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-bold text-2xl text-gray-800">Jenis Tagihan dan Iuran</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.dues.index') }}" class="rounded-xl bg-gray-100 px-4 py-2 text-sm font-bold text-gray-700">Daftar tagihan</a>
                <a href="{{ route('admin.dues.types.create') }}" class="rounded-xl bg-purple-700 px-4 py-2 text-sm font-bold text-white">+ Jenis tagihan</a>
            </div>
        </div>
    </x-slot>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @if (session('success'))<div class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>@endif
            <section class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500"><tr><th class="p-4 text-left">Jenis tagihan</th><th class="p-4 text-left">Nominal / periode</th><th class="p-4 text-left">Jatuh tempo</th><th class="p-4 text-left">Penerima</th><th class="p-4 text-left">Status / tagihan</th><th class="p-4"></th></tr></thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($types as $type)
                                <tr>
                                    <td class="p-4"><strong>{{ $type->name }}</strong><p class="text-xs text-gray-500">{{ $type->description }}</p></td>
                                    <td class="p-4">Rp {{ number_format($type->amount, 0, ',', '.') }}<p class="text-xs capitalize text-gray-500">{{ ['weekly' => 'Mingguan', 'monthly' => 'Bulanan', 'yearly' => 'Tahunan'][$type->period] }}</p></td>
                                    <td class="p-4">{{ $type->period === 'weekly' ? ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'][$type->due_day - 1] : ($type->period === 'yearly' ? $type->due_day.'-'.$type->due_month : 'Tanggal '.$type->due_day) }}</td>
                                    <td class="p-4">{{ $type->target_scope === 'all' ? 'Semua warga' : $type->users()->count().' warga terpilih' }}</td>
                                    <td class="p-4"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $type->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">{{ $type->is_active ? 'Aktif' : 'Nonaktif' }}</span><p class="mt-1 text-xs text-gray-500">{{ $type->dues_count }} tagihan diterbitkan</p></td>
                                    <td class="p-4 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.dues.types.edit', $type) }}" class="text-xs font-bold text-purple-700">Edit</a>
                                        <form method="POST" action="{{ route('admin.dues.types.toggle', $type) }}" class="inline ml-3">@csrf @method('PATCH')<button class="text-xs font-bold text-gray-600">{{ $type->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="p-10 text-center text-gray-500">Belum ada jenis tagihan. Buat jenis tagihan untuk mulai menerbitkan tagihan berkala.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-5">{{ $types->links() }}</div>
            </section>
        </div>
    </div>
</x-app-layout>
