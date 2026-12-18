@extends('marketing.subscription.layout')

@section('title', 'Pembayaran — SIMDES')

@section('content')
    <div class="subscription-heading">
        <div class="subscription-steps" aria-label="Tahapan berlangganan">
            <span class="done"><b>1</b> Pilih paket</span><i></i><span class="done"><b>2</b> Data pendaftaran</span><i></i><span class="current"><b>3</b> Pembayaran</span>
        </div>
        <span class="eyebrow">Ringkasan dan metode</span>
        <h1>Periksa paket sebelum <span>melanjutkan.</span></h1>
        <p>Pilih metode pembayaran untuk melihat pratinjau instruksi. Tidak ada transaksi yang akan diproses.</p>
    </div>

    <div class="preview-notice"><i data-lucide="flask-conical"></i><span><strong>SIMULASI PEMBAYARAN · DEMO MODE.</strong> SIMDES tidak terhubung ke bank atau payment gateway. Pilihan metode dan instruksi hanya tampilan demo—jangan melakukan transfer atau mengirim pembayaran.</span></div>

    <div class="subscription-grid payment-grid">
        <section class="payment-methods">
            <h2>Pilih metode pembayaran</h2>
            <p class="form-intro">Pilih salah satu untuk melihat contoh tampilan instruksi.</p>
            <form method="POST" action="{{ route('tenant.subscription.payment.method', ['tenant' => $subscription->tenant_slug]) }}">
                @csrf
                @error('payment_method')<div class="validation-banner"><i data-lucide="circle-alert"></i>{{ $message }}</div>@enderror
                <div class="method-options">
                    <label class="method-option"><input type="radio" name="payment_method" value="qris" required><span class="method-icon qris-icon"><i data-lucide="qr-code"></i></span><span class="method-copy"><strong>QRIS</strong><small>Pratinjau kode QR</small></span><i data-lucide="chevron-right" class="method-chevron"></i></label>
                    <label class="method-option"><input type="radio" name="payment_method" value="virtual_account" required><span class="method-icon va-icon"><i data-lucide="landmark"></i></span><span class="method-copy"><strong>Virtual Account</strong><small>Pratinjau nomor virtual account</small></span><i data-lucide="chevron-right" class="method-chevron"></i></label>
                    <label class="method-option"><input type="radio" name="payment_method" value="ewallet" required><span class="method-icon wallet-icon"><i data-lucide="wallet-cards"></i></span><span class="method-copy"><strong>E-Wallet</strong><small>Pratinjau pembayaran dompet digital</small></span><i data-lucide="chevron-right" class="method-chevron"></i></label>
                    <label class="method-option"><input type="radio" name="payment_method" value="bank_transfer" required><span class="method-icon bank-icon"><i data-lucide="building-2"></i></span><span class="method-copy"><strong>Transfer Bank</strong><small>Pratinjau instruksi transfer</small></span><i data-lucide="chevron-right" class="method-chevron"></i></label>
                </div>
                <button class="button button-primary payment-submit" type="submit">Lihat instruksi simulasi <i data-lucide="arrow-right"></i></button>
            </form>
            <a class="back-link" href="{{ $marketingUrl }}#harga"><i data-lucide="arrow-left"></i> Kembali ke paket SIMDES</a>
        </section>

        <div class="subscription-aside">
            @include('marketing.subscription._summary')
            <div class="payment-assurance"><i data-lucide="shield-check"></i><span><strong>Tidak ada pembayaran sungguhan</strong><small>Harga pada ringkasan adalah nilai uji coba; belum ada transaksi atau tagihan.</small></span></div>
        </div>
    </div>
@endsection
