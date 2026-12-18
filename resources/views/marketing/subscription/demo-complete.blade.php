@extends('marketing.subscription.layout')

@section('title', 'Aktivasi Akun Demo — SIMDES')

@section('content')
    <div class="subscription-heading">
        <span class="eyebrow">Konfirmasi pendaftaran demo</span>
        <h1>Akun wilayah <span>siap dicoba.</span></h1>
        <p>Aktivasi tersimpan sebagai status demo pada database SIMDES.</p>
    </div>

    <div class="preview-notice"><i data-lucide="flask-conical"></i><span><strong>AKUN DEMO · BUKAN PELANGGAN BERBAYAR.</strong> Pembayaran dan aktivasi hanya simulasi lokal; tidak ada pembayaran uang sungguhan atau penagihan lanjutan.</span></div>

    <div class="status-layout">
        <section class="status-card activation-card">
            <div class="status-icon"><i data-lucide="circle-check-big"></i></div>
            <span class="active-demo-badge"><i data-lucide="badge-check"></i> Aktif (Demo)</span>
            <h2>Pendaftaran demo selesai</h2>
            <p>Wilayah <strong>{{ $order['area_name'] }}</strong> berhasil diaktifkan dalam mode demo untuk pengelola <strong>{{ $order['customer_name'] }}</strong>.</p>
            <dl class="result-details">
                <div><dt>ID transaksi demo</dt><dd class="demo-transaction-id">{{ $order['transaction_id'] }}</dd></div>
                <div><dt>Paket</dt><dd>{{ $plan['name'] }} · {{ $periodLabel }}</dd></div>
                <div><dt>Total simulasi</dt><dd>{{ $formattedPrice }}</dd></div>
                <div><dt>Status akun</dt><dd><span class="active-demo-badge">Aktif (Demo)</span></dd></div>
                <div><dt>Waktu aktivasi demo</dt><dd>{{ \Illuminate\Support\Carbon::parse($order['activated_at'])->format('d M Y, H:i') }}</dd></div>
            </dl>
            <div class="tenant-entry-actions">
                <a class="button button-primary" href="{{ url('/login') }}">Login Administrator <i data-lucide="arrow-right"></i></a>
                <a class="button button-light" href="{{ url('/register') }}">Daftar Akun Warga</a>
            </div>
        </section>
        <div class="subscription-aside">
            @include('marketing.subscription._summary')
            <div class="status-explanation"><i data-lucide="info"></i><span><strong>Status langganan demo</strong><small>Akun administrator telah dibuat untuk alur ini. Aktivasi tetap berstatus demo dan tidak menandakan pelanggan berbayar.</small></span></div>
        </div>
    </div>
@endsection
