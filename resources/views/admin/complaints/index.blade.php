<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Kelola Pengaduan Warga') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            <form method="GET" class="bg-white rounded-2xl p-4 grid sm:grid-cols-3 gap-3">
                <select name="category" class="rounded-xl border-gray-300 text-sm">
                    <option value="">Semua kategori</option>
                    @foreach (['Infrastruktur', 'Kebersihan', 'Keamanan', 'Pelayanan', 'Lainnya', 'Umum'] as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-xl border-gray-300 text-sm">
                    <option value="">Semua status</option>
                    @foreach (['diterima' => 'Diterima', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="rounded-xl bg-purple-700 text-sm font-bold text-white">Filter laporan</button>
            </form>

            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-6 sm:p-8 border-b border-gray-100">
                    <h3 class="text-xl font-extrabold text-gray-900">Daftar Laporan Masuk</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Daftar pengaduan atau aspirasi yang dikirimkan oleh warga.</p>
                </div>
                <div class="p-6">{{ $complaints->links() }}</div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Pelapor</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Judul & Isi Laporan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase tracking-wider">Foto Bukti</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase tracking-wider">Aksi / Ubah Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($complaints as $item)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900">{{ $item->user->name ?? 'Warga' }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->created_at->format('d M Y, H:i') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-extrabold text-gray-900">{{ $item->title }}</div>
                                    <div class="text-xs text-gray-600 mt-1 max-w-xs">{{ $item->description }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm">{{ $item->category }}</td>
                                <!-- Kolom Foto Bukti -->
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if($item->photo)
                                        <a href="{{ asset('storage/' . $item->photo) }}" target="_blank" class="inline-block w-16 h-16 rounded-2xl overflow-hidden border border-gray-200 shadow-sm hover:opacity-80 transition">
                                            <img src="{{ asset('storage/' . $item->photo) }}" alt="Bukti Foto" class="w-full h-full object-cover">
                                        </a>
                                        <div class="text-[10px] text-purple-600 font-bold mt-1">Klik Perbesar</div>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Tidak ada foto</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="bg-gray-50 text-gray-700 border border-gray-200 px-3 py-1 rounded-full text-xs font-bold">{{ ucfirst($item->status) }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <form action="{{ route('admin.complaints.update', $item->id) }}" method="POST" class="inline-flex flex-col items-stretch space-y-2 min-w-48">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="text-xs rounded-xl border-gray-300 py-1.5 focus:ring-purple-500">
                                            @foreach (['diterima' => 'Diterima', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $value => $label)
                                                <option value="{{ $value }}" @selected($item->status === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <textarea name="admin_reply" rows="2" placeholder="Balasan resmi kepada warga" class="text-xs rounded-xl border-gray-300">{{ $item->admin_reply }}</textarea>
                                        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-3 py-1.5 rounded-xl text-xs transition">Update</button>
                                    </form>
                                    <details class="mt-2 text-left">
                                        <summary class="cursor-pointer text-xs font-bold text-purple-700">Riwayat tindak lanjut ({{ $item->followUps->count() }})</summary>
                                        @foreach ($item->followUps as $followUp)
                                            <p class="mt-2 text-xs text-gray-600">{{ $followUp->created_at->format('d-m-Y H:i') }} · {{ ucfirst($followUp->status) }} · {{ $followUp->admin?->name ?? 'Admin tidak tersedia' }}<br>{{ $followUp->reply ?: 'Tidak ada catatan.' }}</p>
                                        @endforeach
                                    </details>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-400">Belum ada pengaduan yang masuk dari warga.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-6">{{ $complaints->links() }}</div>
            </div>

        </div>
    </div>
</x-app-layout>