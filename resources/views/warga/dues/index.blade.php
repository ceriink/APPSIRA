<x-app-layout>
    <x-slot name="header"><h2 class="font-bold text-2xl text-gray-800">Tagihan dan Iuran Saya</h2></x-slot>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @if (session('success'))<div class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-800">{{ $errors->first() }}</div>@endif
            <section class="grid sm:grid-cols-2 gap-4">
                <div class="bg-white rounded-2xl p-5 shadow-sm"><p class="text-sm text-gray-500">Pembayaran lunas tahun {{ $currentYear }}</p><p class="font-black text-2xl text-emerald-700 mt-1">Rp {{ number_format($totalPaid, 0, ',', '.') }}</p></div>
                <div class="bg-white rounded-2xl p-5 shadow-sm"><p class="text-sm text-gray-500">Belum lunas / menunggu verifikasi</p><p class="font-black text-2xl text-amber-700 mt-1">Rp {{ number_format($totalOutstanding, 0, ',', '.') }}</p></div>
            </section>
            <section class="space-y-4">
                @forelse ($dues as $due)
                    @php
                        $status = $due->display_status;
                        $latestPayment = $due->payments->first();
                        $statusLabels = ['paid' => 'Lunas', 'pending' => 'Menunggu verifikasi', 'overdue' => 'Terlambat', 'unpaid' => 'Belum bayar'];
                        $statusClasses = ['paid' => 'bg-emerald-100 text-emerald-800', 'pending' => 'bg-sky-100 text-sky-800', 'overdue' => 'bg-rose-100 text-rose-800', 'unpaid' => 'bg-amber-100 text-amber-800'];
                    @endphp
                    <article class="bg-white rounded-2xl shadow-sm p-5 sm:p-6">
                        <div class="flex flex-wrap justify-between gap-3">
                            <div><h3 class="font-extrabold text-lg">{{ $due->dueType?->name ?? 'Iuran warga' }}</h3><p class="text-sm text-gray-500">Periode {{ $due->period_key ?? $due->month_year }} · Jatuh tempo {{ $due->due_date?->translatedFormat('d F Y') ?? '—' }}</p></div>
                            <span class="h-fit rounded-full px-3 py-1 text-xs font-bold {{ $statusClasses[$status] ?? 'bg-gray-100 text-gray-700' }}">{{ $statusLabels[$status] ?? $status }}</span>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                            <p class="text-2xl font-black text-gray-900">Rp {{ number_format($due->amount, 0, ',', '.') }}</p>
                            @if ($status === 'paid')
                                <a href="{{ route('warga.dues.receipt', $due) }}" class="rounded-xl bg-purple-700 px-4 py-2.5 text-sm font-bold text-white" target="_blank">Lihat / cetak kuitansi</a>
                            @elseif ($status !== 'pending')
                                <form method="POST" enctype="multipart/form-data" action="{{ route('warga.dues.payments.store', $due) }}" class="flex flex-wrap items-end gap-2">
                                    @csrf
                                    <div><label class="block text-xs font-bold text-gray-500 mb-1">Bukti transfer (PDF/JPG/PNG, maks. 5 MB)</label><input type="file" name="proof" accept=".pdf,.jpg,.jpeg,.png" required class="block max-w-full text-xs"></div>
                                    <div><label class="block text-xs font-bold text-gray-500 mb-1">Nomor referensi (opsional)</label><input name="reference" maxlength="100" class="rounded-lg border-gray-300 text-sm"></div>
                                    <button class="rounded-xl bg-[#047857] px-4 py-2.5 text-sm font-bold text-white">Kirim bukti</button>
                                </form>
                            @endif
                        </div>
                        @if ($latestPayment)
                            <div class="mt-4 border-t border-gray-100 pt-4 text-sm">
                                <p class="font-bold">Riwayat pembayaran terakhir: {{ ['pending' => 'Menunggu verifikasi', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$latestPayment->status] ?? $latestPayment->status }} · {{ $latestPayment->submitted_at->format('d-m-Y H:i') }}</p>
                                @if ($latestPayment->status === 'rejected' && $latestPayment->admin_note)<p class="mt-1 text-rose-700">Catatan admin: {{ $latestPayment->admin_note }}</p>@endif
                                @if ($due->payments->count() > 1)
                                    <details class="mt-2"><summary class="cursor-pointer font-semibold text-purple-700">Lihat riwayat pembayaran ({{ $due->payments->count() }})</summary><ul class="mt-2 space-y-1 text-xs text-gray-600">@foreach ($due->payments as $payment)<li>{{ $payment->submitted_at->format('d-m-Y H:i') }} — {{ ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'][$payment->status] ?? $payment->status }} · Rp {{ number_format($payment->amount, 0, ',', '.') }}</li>@endforeach</ul></details>
                                @endif
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="rounded-2xl bg-white p-10 text-center text-gray-500">Saat ini belum ada tagihan untuk akun Anda.</div>
                @endforelse
                <div>{{ $dues->links() }}</div>
            </section>
        </div>
    </div>
</x-app-layout>
