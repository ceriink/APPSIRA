@extends('marketing.subscription.layout')

@section('title', 'Hasil Pembayaran Demo — SIMDES')

@section('content')
    @php
        $paymentMethods = [
            'qris' => 'QRIS',
            'virtual_account' => 'Virtual Account',
            'ewallet' => 'E-Wallet',
            'bank_transfer' => 'Transfer Bank',
        ];
        $statusDetails = [
            'PENDING' => [
                'icon' => 'clock-3',
                'title' => 'Menunggu pembayaran',
                'description' => 'Transaksi demo belum disimulasikan.',
                'badge' => 'Menunggu pembayaran · DEMO',
            ],
            'PAID' => [
                'icon' => 'circle-check',
                'title' => 'Pembayaran Berhasil!',
                'description' => 'Pembayaran ini hanya simulasi. Tidak ada transaksi uang sungguhan.',
                'badge' => 'Berhasil · DEMO',
            ],
            'FAILED' => [
                'icon' => 'circle-x',
                'title' => 'Simulasi pembayaran gagal',
                'description' => 'Status gagal hanya berlaku pada transaksi demo ini. Tidak ada uang yang diproses.',
                'badge' => 'Gagal · DEMO',
            ],
            'CANCELLED' => [
                'icon' => 'circle-minus',
                'title' => 'Simulasi pembayaran dibatalkan',
                'description' => 'Transaksi demo dibatalkan. Tidak ada uang yang diproses.',
                'badge' => 'Dibatalkan · DEMO',
            ],
        ];
        $result = $statusDetails[$order['status']];
        $resultTime = $order['paid_at'] ?? $order['created_at'];
    @endphp
    <div class="subscription-heading">
        <span class="eyebrow">SIMULASI PEMBAYARAN · DEMO MODE</span>
        <h1>Hasil transaksi <span>demo.</span></h1>
        <p>Ini adalah hasil simulasi lokal; bukan bukti pembayaran atau tagihan.</p>
    </div>

    <div class="preview-notice"><i data-lucide="flask-conical"></i><span><strong>SIMULASI PEMBAYARAN · DEMO MODE.</strong> Tidak ada bank, payment gateway, atau layanan eksternal yang dihubungi. Status ini hanya tersimpan sementara di sesi demo.</span></div>

    <div class="status-layout">
        <section class="status-card result-card {{ strtolower($order['status']) }}">
            <div class="status-icon"><i data-lucide="{{ $result['icon'] }}"></i></div>
            <span class="pending-badge"><i data-lucide="flask-conical"></i> {{ $result['badge'] }}</span>
            <h2>{{ $result['title'] }}</h2>
            <p>{{ $result['description'] }}</p>
            <dl class="result-details">
                <div><dt>ID transaksi demo</dt><dd class="demo-transaction-id">{{ $order['transaction_id'] }}</dd></div>
                <div><dt>Nama pelanggan</dt><dd>{{ $order['customer_name'] }}</dd></div>
                <div><dt>Nama wilayah</dt><dd>{{ $order['area_name'] }}</dd></div>
                <div><dt>Metode pembayaran demo</dt><dd>{{ $paymentMethods[$order['payment_method']] ?? 'Belum dipilih' }}</dd></div>
                <div><dt>Paket</dt><dd>{{ $plan['name'] }} · {{ $periodLabel }}</dd></div>
                <div><dt>Total pembayaran</dt><dd>{{ $formattedPrice }}</dd></div>
                <div><dt>Waktu simulasi</dt><dd>{{ \Illuminate\Support\Carbon::parse($resultTime)->format('d M Y, H:i') }}</dd></div>
            </dl>
            <div class="status-actions">
                @if ($order['status'] === 'PAID')
                    <a class="button button-primary" href="{{ url('/login') }}">Lanjutkan ke Login <i data-lucide="arrow-right"></i></a>
                @elseif ($order['status'] === 'FAILED' || $order['status'] === 'CANCELLED')
                    <a class="button button-primary" href="{{ route('tenant.subscription.payment', ['tenant' => $subscription->tenant_slug]) }}">Coba lagi <i data-lucide="rotate-ccw"></i></a>
                @elseif ($order['payment_method'])
                    <a class="button button-primary" href="{{ route('tenant.subscription.payment.instructions', ['tenant' => $subscription->tenant_slug]) }}">Kembali ke instruksi <i data-lucide="arrow-right"></i></a>
                @else
                    <a class="button button-primary" href="{{ route('tenant.subscription.payment', ['tenant' => $subscription->tenant_slug]) }}">Pilih metode pembayaran demo <i data-lucide="arrow-right"></i></a>
                @endif
                <a class="back-link" href="{{ url('/') }}">Halaman wilayah</a>
            </div>
        </section>
        <div class="subscription-aside">
            @include('marketing.subscription._summary')
            <div class="status-explanation"><i data-lucide="shield-check"></i><span><strong>Mode demo terpisah</strong><small>Status pembayaran dan langganan demo tersimpan sebagai data demo dan tidak memicu penagihan.</small></span></div>
        </div>
    </div>
@endsection
