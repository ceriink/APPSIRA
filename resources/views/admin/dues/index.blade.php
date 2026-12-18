<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Kelola Tagihan dan Iuran Warga') }}
            </h2>
            <a href="{{ route('admin.dues.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-md text-sm transition">
                + Catat Pembayaran Iuran
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-2xl text-sm font-semibold">{{ $errors->first() }}</div>
            @endif

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.dues.types.index') }}" class="bg-white border border-gray-200 text-gray-800 font-bold py-2.5 px-5 rounded-xl text-sm">Kelola jenis tagihan</a>
                <a href="{{ route('admin.dues.payments.index') }}" class="bg-white border border-gray-200 text-gray-800 font-bold py-2.5 px-5 rounded-xl text-sm">Verifikasi pembayaran <span class="ml-1 rounded-full bg-amber-100 px-2 py-0.5 text-amber-800">{{ $pendingPayments }}</span></a>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
            <div class="bg-gradient-to-r from-purple-700 to-indigo-800 rounded-3xl shadow-xl p-8 text-white flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-purple-200">Iuran warga yang telah dibayar</p>
                    <h3 class="text-3xl font-black mt-1">Rp {{ number_format($totalIuran ?? 0, 0, ',', '.') }}</h3>
                </div>
                <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center text-3xl">💰</div>
            </div>
            <div class="bg-amber-500 rounded-3xl shadow-xl p-8 text-white flex items-center justify-between">
                <div><p class="text-xs font-bold uppercase tracking-wider text-amber-100">Total tagihan belum lunas</p><h3 class="text-3xl font-black mt-1">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</h3></div>
                <div class="text-3xl">⏳</div>
            </div>
            </div>
            <form action="{{ route('admin.dues.generate') }}" method="POST" class="bg-white p-5 rounded-2xl border border-gray-100 flex flex-wrap items-end gap-3">
                @csrf
                <div><label class="block text-xs font-bold text-gray-500 mb-1">Tahun tagihan</label><input type="number" name="year" value="{{ $currentYear }}" min="2000" max="2100" required class="rounded-xl border-gray-300"></div>
                <div><label class="block text-xs font-bold text-gray-500 mb-1">Nominal per bulan (Rp)</label><input type="number" name="amount" value="20000" min="1" required class="rounded-xl border-gray-300"></div>
                <button class="px-5 py-3 rounded-xl bg-amber-500 text-white font-bold text-sm">Buat tagihan hingga bulan berjalan</button>
            </form>

            <!-- TABEL 1: Rekap Status Warga Tahun Ini -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-6 sm:p-8 border-b border-gray-100">
                    <h3 class="text-xl font-extrabold text-gray-900">Monitoring Status Pembayaran Warga (Tahun {{ $currentYear }})</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Daftar seluruh warga beserta jumlah bulan yang sudah dibayarkan.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Nama Warga</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">NIK</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase tracking-wider">Tagihan Lunas</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Detail Tagihan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($citizens as $citizen)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">{{ $citizen->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $citizen->nik ?? '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="bg-purple-50 text-purple-700 border border-purple-200 px-3 py-1 rounded-full text-xs font-bold">
                                        {{ $citizen->dues->where('status', 'paid')->count() }} / {{ $citizen->dues->count() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    @if($citizen->dues->count() > 0)
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($citizen->dues as $d)
                                                <span class="{{ $d->status === 'paid' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200' }} text-[11px] font-semibold px-2 py-0.5 rounded-lg border">
                                                    {{ $d->dueType?->name ?? \Carbon\Carbon::createFromFormat('Y-m', $d->month_year)->translatedFormat('F') }} {{ $d->period_key ? '('.$d->period_key.')' : '' }}: {{ ['paid' => 'Lunas', 'pending' => 'Menunggu verifikasi', 'unpaid' => 'Belum bayar'][$d->status] ?? $d->status }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-gray-400 italic text-xs">Belum ada pembayaran di tahun ini</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TABEL 2: Riwayat Transaksi Masuk -->
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-6 sm:p-8 border-b border-gray-100">
                    <h3 class="text-xl font-extrabold text-gray-900">Riwayat Transaksi Setoran Kas</h3>
                    <p class="text-sm text-gray-500 mt-0.5">Daftar lengkap seluruh transaksi setoran kas bulanan yang masuk.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Nama Warga</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Periode (Bulan/Tahun)</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Nominal</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Tanggal Bayar</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-400 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($dues as $item)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-gray-900">{{ $item->user->name ?? 'Warga' }}</div>
                                    <div class="text-xs text-gray-500">NIK: {{ $item->user->nik ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-purple-700">
                                    {{ $item->dueType?->name ?? \Carbon\Carbon::createFromFormat('Y-m', $item->month_year)->translatedFormat('F Y') }}
                                    @if($item->dueType)<div class="text-xs font-normal text-gray-500">{{ $item->period_key }}</div>@endif
                                </td>
                                <td class="px-6 py-4"><span class="px-3 py-1 rounded-full text-xs font-bold {{ $item->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($item->status === 'pending' ? 'bg-sky-100 text-sky-800' : 'bg-amber-100 text-amber-800') }}">{{ ['paid' => 'Lunas', 'pending' => 'Menunggu verifikasi', 'unpaid' => 'Belum bayar'][$item->status] ?? $item->status }}</span></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-black text-gray-900">Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $item->payment_date ? \Carbon\Carbon::parse($item->payment_date)->format('d M Y') : '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <form action="{{ route('admin.dues.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus catatan iuran ini?')" class="bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold px-3 py-1.5 rounded-xl text-xs transition">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-400">Belum ada catatan tagihan atau pembayaran.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-6">{{ $dues->links() }}</div>
            </div>

        </div>
    </div>
</x-app-layout>