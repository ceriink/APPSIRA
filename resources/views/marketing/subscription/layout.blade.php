<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7faf8">
    <meta name="description" content="Pendaftaran paket layanan SIMDES.">
    <title>@yield('title', 'Berlangganan SIMDES')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/simdes-landing.css') }}">
    <script defer src="https://unpkg.com/lucide@latest"></script>
    <script defer src="{{ asset('js/simdes-landing.js') }}"></script>
</head>
<body class="simdes-site subscription-page">
    @php
        $marketingUrl = \App\Support\SimdesUrl::marketingBase(request());
        $packageUrl = isset($subscription) ? $marketingUrl.'#harga' : route('home').'#harga';
    @endphp
    <header class="site-header">
        <div class="container subscription-nav">
            <a class="brand" href="{{ isset($subscription) ? $marketingUrl : route('home') }}">
                <span class="brand-mark"><i data-lucide="landmark"></i></span>
                <span class="brand-copy"><strong>SIMDES</strong><small>Sistem Informasi Manajemen Desa</small></span>
            </a>
            <a class="nav-login" href="{{ $packageUrl }}"><i data-lucide="arrow-left"></i> Kembali ke paket</a>
        </div>
    </header>
    <main class="subscription-main">
        <div class="container">
            @yield('content')
        </div>
    </main>
    <footer class="subscription-footer">&copy; {{ date('Y') }} SIMDES <span>·</span> SIMULASI PEMBAYARAN · DEMO MODE · Tidak ada transaksi sungguhan.</footer>
</body>
</html>
