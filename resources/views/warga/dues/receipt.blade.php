<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kuitansi Pembayaran #{{ $payment->id }}</title>
    @vite(['resources/css/app.css'])
    <style>@media print {.no-print{display:none!important} body{background:white!important}}</style>
</head>
<body class="bg-gray-100 p-6 sm:p-10">
    <main class="mx-auto max-w-2xl bg-white p-8 sm:p-12 shadow-sm">
        <div class="text-center border-b-2 border-gray-900 pb-5">
            <h1 class="text-2xl font-black uppercase">Kuitansi Pembayaran</h1>
            <p class="mt-1 text-sm text-gray-500">Nomor kuitansi: SIRA-{{ str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT) }}</p>
        </div>
        <dl class="mt-7 space-y-4 text-sm">
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Nama warga</dt><dd class="font-bold text-right">{{ $payment->user->name }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Jenis tagihan</dt><dd class="font-bold text-right">{{ $due->dueType?->name ?? 'Iuran warga' }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Periode</dt><dd class="font-bold text-right">{{ $due->period_key ?? $due->month_year }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Nominal dibayar</dt><dd class="font-black text-right">Rp {{ number_format($payment->amount, 0, ',', '.') }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Tanggal verifikasi</dt><dd class="font-bold text-right">{{ $payment->verified_at?->translatedFormat('d F Y') }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-gray-500">Status</dt><dd class="font-bold text-emerald-700">LUNAS</dd></div>
        </dl>
        <div class="mt-12 flex justify-end"><div class="w-56 text-center text-sm"><p>{{ config('app.name') }}</p><p class="mt-20 border-t border-gray-400 pt-2">Petugas verifikasi</p></div></div>
        <div class="no-print mt-8 text-center"><button onclick="window.print()" class="rounded-xl bg-purple-700 px-5 py-3 font-bold text-white">Cetak / Simpan PDF</button></div>
    </main>
</body>
</html>
