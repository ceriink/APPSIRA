<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-bold text-2xl text-gray-800">Verifikasi Pembayaran Warga</h2>
            <a href="{{ route('admin.dues.index') }}" class="rounded-xl bg-gray-100 px-4 py-2 text-sm font-bold text-gray-700">Kembali ke tagihan</a>
        </div>
    </x-slot>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            @if (session('success'))<div class="rounded-xl bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="rounded-xl bg-rose-50 p-4 text-sm text-rose-800">{{ $errors->first() }}</div>@endif
            <section class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500"><tr><th class="p-4 text-left">Warga</th><th class="p-4 text-left">Tagihan / periode</th><th class="p-4 text-left">Bukti</th><th class="p-4 text-left">Dikirim</th><th class="p-4 text-left">Keputusan</th></tr></thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($payments as $payment)
                                <tr class="align-top">
                                    <td class="p-4"><strong>{{ $payment->user->name }}</strong><p class="text-xs text-gray-500">{{ $payment->user->nik }}</p></td>
                                    <td class="p-4"><strong>{{ $payment->due->dueType?->name ?? 'Iuran' }}</strong><p class="text-xs text-gray-500">{{ $payment->due->period_key ?? $payment->due->month_year }}</p><p class="mt-1 font-bold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p></td>
                                    <td class="p-4"><a href="{{ route('admin.dues.payments.proof', $payment) }}" class="font-bold text-purple-700 underline">Unduh bukti</a>@if($payment->reference)<p class="mt-1 text-xs text-gray-500">Ref: {{ $payment->reference }}</p>@endif</td>
                                    <td class="p-4 whitespace-nowrap">{{ $payment->submitted_at->format('d-m-Y H:i') }}</td>
                                    <td class="p-4 min-w-64">
                                        <form method="POST" action="{{ route('admin.dues.payments.verify', $payment) }}" class="space-y-2">
                                            @csrf @method('PATCH')
                                            <textarea name="admin_note" rows="2" maxlength="2000" placeholder="Catatan wajib jika ditolak" class="w-full rounded-lg border-gray-300 text-xs"></textarea>
                                            <div class="flex gap-2">
                                                <button name="decision" value="approved" class="rounded-lg bg-emerald-600 px-3 py-2 text-xs font-bold text-white">Setujui</button>
                                                <button name="decision" value="rejected" class="rounded-lg bg-rose-600 px-3 py-2 text-xs font-bold text-white">Tolak</button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="p-10 text-center text-gray-500">Tidak ada pembayaran yang menunggu verifikasi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-5">{{ $payments->links() }}</div>
            </section>
        </div>
    </div>
</x-app-layout>
