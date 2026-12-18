@extends('marketing.subscription.layout')

@section('title', 'Perpanjangan Langganan — SIMDES')

@section('content')
    <div class="subscription-heading">
        <span class="eyebrow">Status langganan</span>
        <h1>Langganan wilayah <span>kedaluwarsa.</span></h1>
        <p>Langganan demo untuk {{ $subscription->territory_name }} telah berakhir.</p>
    </div>

    <div class="preview-notice"><i data-lucide="flask-conical"></i><span><strong>Langganan demo.</strong> Status kedaluwarsa berasal dari masa simulasi; tidak ada pembayaran atau penagihan otomatis.</span></div>

    <section class="status-card renewal-card">
        <div class="status-icon"><i data-lucide="calendar-clock"></i></div>
        <span class="pending-badge">Kedaluwarsa · DEMO</span>
        <h2>{{ $subscription->territory_name }}</h2>
        <p>Paket {{ ucfirst($subscription->plan) }} · {{ $subscription->period === 'monthly' ? 'Bulanan' : 'Tahunan' }}</p>
        <dl class="result-details">
            <div><dt>Domain wilayah</dt><dd>{{ $subscription->tenant_domain }}</dd></div>
            <div><dt>Berakhir pada</dt><dd>{{ optional($subscription->expires_at)->format('d M Y, H:i') }}</dd></div>
        </dl>
        <p>Untuk demonstrasi ini, alur perpanjangan belum memproses pembayaran. Kembali ke situs SIMDES untuk melihat paket atau hubungi pengelola layanan.</p>
        <a class="button button-primary activation-home" href="{{ $marketingUrl }}#harga">Lihat paket SIMDES <i data-lucide="arrow-right"></i></a>
    </section>
@endsection
