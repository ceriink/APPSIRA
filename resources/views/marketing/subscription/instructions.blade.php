@extends('marketing.subscription.layout')

@section('title', 'Instruksi Pembayaran — SIMDES')

@section('content')
    @php
        $paymentMethods = [
            'qris' => 'QRIS',
            'virtual_account' => 'Virtual Account',
            'ewallet' => 'E-Wallet',
            'bank_transfer' => 'Transfer Bank',
        ];
        $selectedMethod = $paymentMethods[$order['payment_method']];
    @endphp
    <div class="subscription-heading instruction-heading">
        <div class="subscription-steps" aria-label="Tahapan berlangganan">
            <span class="done"><b>1</b> Pilih paket</span><i></i><span class="done"><b>2</b> Data pendaftaran</span><i></i><span class="current"><b>3</b> Pembayaran</span>
        </div>
        <span class="eyebrow">Instruksi pembayaran</span>
        <h1>Metode <span>{{ $selectedMethod }}</span> dipilih.</h1>
        <p>Instruksi berikut adalah contoh tampilan. Status pesanan tetap menunggu dan belum ada pembayaran.</p>
    </div>

    <div class="preview-notice"><i data-lucide="flask-conical"></i><span><strong>DEMO MODE · instruksi simulasi—jangan membayar.</strong> Tidak ada QR, nomor rekening, atau nomor tagihan aktif. SIMDES tidak menghubungi bank maupun payment gateway.</span></div>

    <div class="instruction-grid">
        <section class="instruction-card">
            <span class="instruction-method-icon"><i data-lucide="{{ $order['payment_method'] === 'qris' ? 'qr-code' : ($order['payment_method'] === 'virtual_account' ? 'landmark' : ($order['payment_method'] === 'ewallet' ? 'wallet-cards' : 'building-2')) }}"></i></span>
            <span class="pending-badge"><i data-lucide="clock-3"></i> Menunggu pembayaran</span>
            <h2>Pratinjau instruksi {{ $selectedMethod }}</h2>
            @if ($order['payment_method'] === 'qris')
                <div class="mock-payment-box"><span class="mock-qr"><i data-lucide="qr-code"></i></span><strong>QRIS DEMO · NONAKTIF</strong><small>Kode QR sengaja tidak dibuat. Tampilan ini tidak dapat digunakan untuk membayar.</small></div>
            @elseif ($order['payment_method'] === 'virtual_account')
                <div class="mock-payment-box"><span class="mock-number">VIRTUAL ACCOUNT DEMO · NONAKTIF</span><small>Nomor VA tidak dibuat agar tidak menyerupai instruksi transaksi nyata.</small></div>
            @elseif ($order['payment_method'] === 'ewallet')
                <div class="mock-payment-box"><span class="mock-number">E-WALLET DEMO · TANPA TAUTAN</span><small>Tidak ada aplikasi atau layanan eksternal yang akan dibuka.</small></div>
            @else
                <div class="mock-payment-box"><span class="mock-number">TRANSFER BANK DEMO · TANPA REKENING</span><small>Tidak ada nomor rekening tujuan pada simulasi ini.</small></div>
            @endif
            <div class="instruction-total"><span>Total pesanan</span><strong>{{ $formattedPrice }}</strong></div>
            <div class="instruction-actions">
                <form method="POST" action="{{ route('tenant.subscription.payment.simulate', ['tenant' => $subscription->tenant_slug]) }}">
                    @csrf
                    <button class="button button-primary" type="submit">Simulasikan Pembayaran <i data-lucide="arrow-right"></i></button>
                </form>
                <a class="back-link" href="{{ route('tenant.subscription.payment', ['tenant' => $subscription->tenant_slug]) }}">Ganti metode</a>
            </div>
            <div class="demo-test-actions">
                <span>Uji hasil lain · semua tetap DEMO</span>
                <form method="POST" action="{{ route('tenant.subscription.payment.fail', ['tenant' => $subscription->tenant_slug]) }}">
                    @csrf
                    <button type="submit">Simulasikan gagal</button>
                </form>
                <form method="POST" action="{{ route('tenant.subscription.payment.cancel', ['tenant' => $subscription->tenant_slug]) }}">
                    @csrf
                    <button type="submit">Batalkan simulasi</button>
                </form>
            </div>
        </section>
        <div class="subscription-aside">
            @include('marketing.subscription._summary')
            <div class="status-explanation"><i data-lucide="info"></i><span><strong>Simulasi lokal, bukan transaksi.</strong><small>Tombol di halaman ini hanya memperbarui status demo di database lokal. Tidak ada pembayaran yang dikirim atau ditagihkan.</small></span></div>
        </div>
    </div>
@endsection
