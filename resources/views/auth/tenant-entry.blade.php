<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7faf8">
    <title>Akses Wilayah {{ $subscription->territory_name }} — SIMDES</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/simdes-landing.css') }}">
    <script defer src="https://unpkg.com/lucide@latest"></script>
    <script defer src="{{ asset('js/simdes-landing.js') }}"></script>
</head>
<body class="simdes-site tenant-entry-page">
    <header class="site-header">
        <div class="container subscription-nav">
            <a class="brand" href="/">
                <span class="brand-mark"><i data-lucide="landmark"></i></span>
                <span class="brand-copy"><strong>SIMDES</strong><small>{{ $subscription->territory_name }}</small></span>
            </a>
            <span class="active-demo-badge"><i data-lucide="badge-check"></i> Aktif (Demo)</span>
        </div>
    </header>
    <main class="tenant-entry-main">
        <section class="tenant-entry-card">
            <span class="feature-icon"><i data-lucide="shield-check"></i></span>
            <span class="eyebrow">Langganan aktif · mode demo</span>
            <h1>Selamat datang di SIMDES <span>{{ $subscription->territory_name }}.</span></h1>
            <p>Silakan masuk dengan akun administrator yang dibuat saat pendaftaran wilayah.</p>
            @if (auth()->check())
                <div class="preview-notice"><i data-lucide="circle-alert"></i><span>Akun yang sedang masuk tidak terkait dengan langganan wilayah ini. Keluar terlebih dahulu untuk melanjutkan.</span></div>
                <form method="POST" action="{{ url('/logout') }}">
                    @csrf
                    <button class="button button-light tenant-entry-button" type="submit">Keluar dari akun ini</button>
                </form>
            @else
                <div class="tenant-entry-actions">
                    <a class="button button-primary" href="{{ url('/login') }}">Login Administrator <i data-lucide="arrow-right"></i></a>
                    <a class="button button-light" href="{{ url('/register') }}">Daftar Akun Warga</a>
                </div>
            @endif
            <p class="tenant-entry-footnote"><i data-lucide="flask-conical"></i> Wilayah ini menggunakan aktivasi demo. Tidak ada pembayaran sungguhan.</p>
        </section>
    </main>
    <footer class="placeholder-footer">&copy; {{ date('Y') }} SIMDES · {{ $subscription->tenant_domain }}</footer>
</body>
</html>
