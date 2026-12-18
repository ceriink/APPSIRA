<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7faf8">
    <meta name="description" content="SIMDES membantu RT, RW, perumahan, dan desa mengelola administrasi serta pelayanan masyarakat secara digital.">
    <title>SIMDES — Administrasi Wilayah Lebih Mudah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/simdes-landing.css') }}">
    <script defer src="https://unpkg.com/lucide@latest"></script>
    <script defer src="{{ asset('js/simdes-landing.js') }}"></script>
</head>
<body class="simdes-site">
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="#beranda" aria-label="SIMDES, ke beranda">
                <span class="brand-mark"><i data-lucide="landmark"></i></span>
                <span class="brand-copy"><strong>SIMDES</strong><small>Sistem Informasi Manajemen Desa</small></span>
            </a>
            <button class="menu-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="primary-nav">
                <i data-lucide="menu"></i>
            </button>
            <nav class="primary-nav" id="primary-nav" aria-label="Navigasi utama">
                <a href="#beranda">Beranda</a>
                <a href="#fitur">Fitur</a>
                <a href="#harga">Harga</a>
                <a href="#tentang">Tentang Kami</a>
                <a href="#faq">FAQ</a>
                <a class="nav-login button button-outline button-small" href="{{ route('login') }}"><i data-lucide="log-in" aria-hidden="true"></i> Masuk</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero section-anchor" id="beranda">
            <div class="container hero-grid">
                <div class="hero-copy reveal">
                    <span class="eyebrow"><span class="eyebrow-dot"></span> Administrasi wilayah, satu platform</span>
                    <h1>Kelola Administrasi Wilayah Jadi Lebih Mudah dengan <span>SIMDES.</span></h1>
                    <p class="hero-description">Platform digital untuk membantu RT, RW, perumahan, dan desa mengelola administrasi serta pelayanan masyarakat secara lebih praktis, terorganisir, dan transparan.</p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="#harga">Mulai Berlangganan <i data-lucide="arrow-right"></i></a>
                        <a class="button button-light" href="#fitur"><i data-lucide="play"></i> Pelajari Fitur</a>
                    </div>
                    <div class="hero-proof">
                        <span class="proof-icon"><i data-lucide="shield-check"></i></span>
                        <span><strong>Dibuat untuk pelayanan yang lebih tertata</strong><small>Alur administrasi yang mudah dipahami setiap pengurus.</small></span>
                    </div>
                </div>

                <div class="hero-visual reveal">
                    <div class="hero-orbit orbit-one"></div>
                    <div class="hero-orbit orbit-two"></div>
                    <div class="dashboard-window">
                        <div class="window-top">
                            <div class="window-controls"><b></b><b></b><b></b></div>
                            <span>app.simdes.id</span>
                            <span class="window-lock"><i data-lucide="lock-keyhole"></i></span>
                        </div>
                        <div class="dash-layout">
                            <aside class="dash-side">
                                <span class="dash-logo"><i data-lucide="landmark"></i></span>
                                <i data-lucide="layout-dashboard" class="selected"></i>
                                <i data-lucide="users"></i>
                                <i data-lucide="file-text"></i>
                                <i data-lucide="wallet"></i>
                                <i data-lucide="settings"></i>
                            </aside>
                            <div class="dash-main">
                                <div class="dash-topline"><span>Dashboard</span><span class="dash-avatar">AD</span></div>
                                <div class="dash-greeting"><div><small>Selamat pagi,</small><strong>Pengurus Wilayah</strong></div><span class="dash-date"><i data-lucide="calendar-days"></i> Ringkasan wilayah</span></div>
                                <div class="dash-stats">
                                    <div class="dash-stat"><span class="stat-icon mint"><i data-lucide="users"></i></span><small>Data warga</small><strong>1.248</strong><em><i data-lucide="arrow-up-right"></i> Terorganisir</em></div>
                                    <div class="dash-stat"><span class="stat-icon peach"><i data-lucide="file-check-2"></i></span><small>Surat diproses</small><strong>36</strong><em class="neutral">Periode ini</em></div>
                                    <div class="dash-stat"><span class="stat-icon blue"><i data-lucide="wallet"></i></span><small>Kas tercatat</small><strong>Rp 12,4 jt</strong><em><i data-lucide="eye"></i> Transparan</em></div>
                                </div>
                                <div class="dash-content">
                                    <div class="chart-card">
                                        <div class="chart-heading"><span><strong>Aktivitas administrasi</strong><small>Ringkasan aktivitas</small></span><i data-lucide="more-horizontal"></i></div>
                                        <div class="chart-area"><div class="chart-y"><span>100</span><span>75</span><span>50</span><span>25</span></div><div class="chart-bars"><b style="--bar:42%"></b><b style="--bar:63%"></b><b style="--bar:50%"></b><b style="--bar:78%"></b><b style="--bar:57%"></b><b style="--bar:90%"></b><b style="--bar:69%"></b></div></div>
                                        <div class="chart-x"><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span></div>
                                    </div>
                                    <div class="activity-card">
                                        <div class="chart-heading"><span><strong>Aktivitas terbaru</strong><small>Pembaruan administrasi</small></span></div>
                                        <div class="activity-row"><span class="activity-icon"><i data-lucide="file-plus-2"></i></span><span><b>Permohonan surat</b><small>Masuk untuk ditinjau</small></span></div>
                                        <div class="activity-row"><span class="activity-icon lavender"><i data-lucide="user-round-plus"></i></span><span><b>Data keluarga</b><small>Informasi diperbarui</small></span></div>
                                        <div class="activity-row"><span class="activity-icon amber"><i data-lucide="wallet-cards"></i></span><span><b>Catatan kas</b><small>Transaksi dicatat</small></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="floating-note"><span class="note-check"><i data-lucide="check"></i></span><span><strong>Semua lebih tertata</strong><small>Administrasi dalam satu tempat</small></span></div>
                    <span class="demo-label"><i data-lucide="info"></i> Pratinjau · data ilustrasi</span>
                </div>
            </div>
            <div class="container benefits-strip">
                <div><i data-lucide="files"></i><span>Administrasi Digital</span></div>
                <div><i data-lucide="database"></i><span>Data Terorganisir</span></div>
                <div><i data-lucide="smartphone"></i><span>Akses Mudah</span></div>
                <div><i data-lucide="messages-square"></i><span>Pelayanan Lebih Praktis</span></div>
            </div>
        </section>

        <section class="section problem-section" id="tentang">
            <div class="container">
                <div class="section-heading centered reveal">
                    <span class="eyebrow">Lebih tertib, lebih dekat</span>
                    <h2>Administrasi wilayah tidak harus <span>serba manual.</span></h2>
                    <p>Catatan yang tersebar dan proses yang berulang menyita waktu pengurus. SIMDES membantu menyatukan informasi dan pelayanan dalam alur digital yang mudah digunakan.</p>
                </div>
                <div class="compare-grid">
                    <article class="compare-card old-way reveal">
                        <div class="compare-title"><span class="compare-icon old-icon"><i data-lucide="clipboard-list"></i></span><div><small>Sebelum SIMDES</small><h3>Tantangan sehari-hari</h3></div></div>
                        <ul>
                            <li><i data-lucide="circle-x"></i> Data warga sulit dicari dan diperbarui.</li>
                            <li><i data-lucide="circle-x"></i> Arsip surat tersimpan di banyak tempat.</li>
                            <li><i data-lucide="circle-x"></i> Pencatatan keuangan masih manual.</li>
                            <li><i data-lucide="circle-x"></i> Informasi terlambat diterima warga.</li>
                        </ul>
                    </article>
                    <div class="compare-arrow"><i data-lucide="arrow-right"></i></div>
                    <article class="compare-card new-way reveal">
                        <div class="compare-title"><span class="compare-icon new-icon"><i data-lucide="sprout"></i></span><div><small>Dengan SIMDES</small><h3>Kelola dalam satu alur</h3></div></div>
                        <ul>
                            <li><i data-lucide="circle-check"></i> Informasi warga tercatat lebih rapi.</li>
                            <li><i data-lucide="circle-check"></i> Permohonan surat mudah ditelusuri.</li>
                            <li><i data-lucide="circle-check"></i> Catatan kas dan iuran lebih transparan.</li>
                            <li><i data-lucide="circle-check"></i> Pengumuman dapat dibagikan lebih cepat.</li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <section class="section advantage-section">
            <div class="container">
                <div class="section-heading reveal">
                    <span class="eyebrow">Dirancang untuk pengurus</span>
                    <h2>Waktu untuk melayani, bukan mencari <span>berkas.</span></h2>
                    <p>SIMDES merapikan proses administrasi agar pengurus dapat fokus pada kebutuhan masyarakat.</p>
                </div>
                <div class="advantage-grid">
                    <article class="advantage-card reveal"><span class="feature-icon"><i data-lucide="timer"></i></span><h3>Administrasi lebih praktis</h3><p>Alur kerja harian terasa lebih sederhana dan mudah diikuti.</p></article>
                    <article class="advantage-card reveal"><span class="feature-icon icon-lime"><i data-lucide="contact-round"></i></span><h3>Data masyarakat terorganisir</h3><p>Informasi warga tersimpan rapi dan lebih mudah dikelola.</p></article>
                    <article class="advantage-card reveal"><span class="feature-icon icon-blue"><i data-lucide="chart-no-axes-combined"></i></span><h3>Keuangan lebih transparan</h3><p>Catatan pemasukan, pengeluaran, dan iuran mudah ditinjau.</p></article>
                    <article class="advantage-card reveal"><span class="feature-icon icon-orange"><i data-lucide="file-check-2"></i></span><h3>Pelayanan surat lebih mudah</h3><p>Permohonan administrasi tercatat dan dapat dipantau.</p></article>
                    <article class="advantage-card reveal"><span class="feature-icon icon-violet"><i data-lucide="send"></i></span><h3>Informasi lebih cepat</h3><p>Berita dan pengumuman dapat dibagikan kepada warga.</p></article>
                    <article class="advantage-card reveal"><span class="feature-icon icon-teal"><i data-lucide="monitor-smartphone"></i></span><h3>Fleksibel di berbagai perangkat</h3><p>Akses SIMDES melalui komputer, tablet, maupun ponsel.</p></article>
                </div>
            </div>
        </section>

        <section class="section feature-section" id="fitur">
            <div class="container">
                <div class="section-heading centered reveal">
                    <span class="eyebrow">Satu platform, banyak kemudahan</span>
                    <h2>Semua kebutuhan wilayah, <span>lebih terhubung.</span></h2>
                    <p>Fitur SIMDES membantu pengurus menangani pekerjaan administrasi utama dari satu tempat.</p>
                </div>
                <div class="feature-grid">
                    <article class="feature-card reveal"><span class="feature-icon"><i data-lucide="users-round"></i></span><h3>Manajemen Data Warga</h3><p>Kelola profil dan informasi warga dengan lebih teratur.</p></article>
                    <article class="feature-card reveal"><span class="feature-icon icon-lime"><i data-lucide="contact"></i></span><h3>Manajemen Kartu Keluarga</h3><p>Atur data keluarga dan hubungan anggota keluarga.</p></article>
                    <article class="feature-card reveal"><span class="feature-icon icon-orange"><i data-lucide="file-text"></i></span><h3>Administrasi Surat</h3><p>Catat permohonan dan pantau proses surat warga.</p></article>
                    <article class="feature-card reveal"><span class="feature-icon icon-blue"><i data-lucide="wallet"></i></span><h3>Pengelolaan Keuangan</h3><p>Dokumentasikan pemasukan dan pengeluaran wilayah.</p></article>
                    <article class="feature-card reveal"><span class="feature-icon icon-violet"><i data-lucide="receipt-text"></i></span><h3>Iuran dan Tagihan</h3><p>Kelola informasi tagihan dan status pembayaran.</p></article>
                    <article class="feature-card reveal"><span class="feature-icon icon-rose"><i data-lucide="message-square-warning"></i></span><h3>Aspirasi dan Pengaduan</h3><p>Terima masukan warga dan catat tindak lanjutnya.</p></article>
                    <article class="feature-card reveal"><span class="feature-icon icon-teal"><i data-lucide="newspaper"></i></span><h3>Berita dan Pengumuman</h3><p>Sampaikan kabar penting kepada masyarakat.</p></article>
                    <article class="feature-card reveal"><span class="feature-icon icon-orange"><i data-lucide="calendar-days"></i></span><h3>Kegiatan dan Agenda</h3><p>Bagikan jadwal serta kegiatan lingkungan.</p></article>
                    <article class="feature-card reveal"><span class="feature-icon icon-blue"><i data-lucide="chart-pie"></i></span><h3>Laporan Administrasi</h3><p>Tinjau ringkasan administrasi dalam format yang rapi.</p></article>
                </div>
            </div>
        </section>

        <section class="section audience-section">
            <div class="container audience-layout">
                <div class="section-heading reveal">
                    <span class="eyebrow">Untuk setiap lingkungan</span>
                    <h2>Satu solusi untuk berbagai <span>wilayah.</span></h2>
                    <p>SIMDES dapat mendukung pengelolaan administrasi di berbagai skala komunitas.</p>
                    <a class="text-link" href="#harga">Temukan paket yang sesuai <i data-lucide="arrow-up-right"></i></a>
                </div>
                <div class="audience-grid">
                    <article class="audience-card reveal"><span class="audience-illustration"><i data-lucide="house"></i></span><h3>RT</h3><p>Administrasi harian dan layanan warga.</p></article>
                    <article class="audience-card reveal"><span class="audience-illustration green-two"><i data-lucide="building-2"></i></span><h3>RW</h3><p>Koordinasi administrasi antar-RT.</p></article>
                    <article class="audience-card reveal"><span class="audience-illustration green-three"><i data-lucide="blocks"></i></span><h3>Perumahan</h3><p>Pengelolaan komunitas dan lingkungan.</p></article>
                    <article class="audience-card reveal"><span class="audience-illustration green-four"><i data-lucide="landmark"></i></span><h3>Desa</h3><p>Administrasi dan informasi pelayanan desa.</p></article>
                </div>
            </div>
        </section>

        <section class="section pricing-section" id="harga">
            <div class="container">
                <div class="section-heading centered reveal">
                    <span class="eyebrow">Paket SIMDES</span>
                    <h2>Pilih dukungan yang pas untuk <span>wilayahmu.</span></h2>
                    <p>Mulai dari kebutuhan dasar hingga pengelolaan wilayah yang lebih luas.</p>
                    <div class="billing-toggle" role="group" aria-label="Periode berlangganan">
                        <button class="billing-option active" type="button" data-period="monthly" aria-pressed="true">Bulanan</button>
                        <button class="billing-option" type="button" data-period="yearly" aria-pressed="false">Tahunan <span class="saving-tag">Lebih praktis</span></button>
                    </div>
                </div>
                <div class="pricing-grid">
                    @foreach ($plans as $plan)
                        @php
                            $monthlyPrice = 'Rp'.number_format($plan['monthly_price'], 0, ',', '.');
                            $yearlyPrice = 'Rp'.number_format($plan['yearly_price'], 0, ',', '.');
                        @endphp
                        <article class="price-card {{ !empty($plan['popular']) ? 'popular' : '' }} reveal">
                            @if (!empty($plan['popular']))
                                <span class="popular-label"><i data-lucide="sparkles"></i> Paling Populer</span>
                            @endif
                            <div class="price-name">{{ $plan['name'] }}</div>
                            <p class="price-description">{{ $plan['description'] }}</p>
                            <div class="price-amount" data-monthly="{{ $monthlyPrice }}" data-yearly="{{ $yearlyPrice }}">{{ $monthlyPrice }}</div>
                            <div class="price-period" data-monthly-unit="per bulan" data-yearly-unit="per tahun">per bulan</div>
                            <a class="button {{ !empty($plan['popular']) ? 'button-primary' : 'button-outline' }} button-full" data-package-select href="{{ route('subscription.register', ['paket' => $plan['slug'], 'periode' => 'monthly']) }}">Pilih Paket <i data-lucide="arrow-right"></i></a>
                            <div class="plan-divider"></div>
                            <p class="included-label">Yang termasuk:</p>
                            <ul class="plan-features">
                                @foreach ($plan['features'] as $feature)
                                    <li><i data-lucide="check"></i>{{ $feature }}</li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>
                <p class="pricing-note"><i data-lucide="info"></i> Pembayaran saat ini hanya simulasi dan tidak ada tagihan sungguhan.</p>
            </div>
        </section>

        <section class="section steps-section">
            <div class="container">
                <div class="section-heading centered reveal">
                    <span class="eyebrow">Mulai dengan mudah</span>
                    <h2>Empat langkah menuju administrasi <span>digital.</span></h2>
                    <p>Alur berlangganan dirancang sederhana agar wilayahmu siap menggunakan SIMDES.</p>
                </div>
                <div class="steps-grid">
                    <article class="step-card reveal"><span class="step-number">01</span><span class="step-icon"><i data-lucide="package-check"></i></span><h3>Pilih Paket</h3><p>Pilih paket sesuai kebutuhan wilayah.</p></article>
                    <article class="step-card reveal"><span class="step-number">02</span><span class="step-icon"><i data-lucide="clipboard-pen-line"></i></span><h3>Daftar Akun</h3><p>Lengkapi identitas dan informasi wilayah.</p></article>
                    <article class="step-card reveal"><span class="step-number">03</span><span class="step-icon"><i data-lucide="credit-card"></i></span><h3>Pembayaran</h3><p>Lakukan pembayaran melalui metode yang tersedia.</p></article>
                    <article class="step-card reveal"><span class="step-number">04</span><span class="step-icon"><i data-lucide="circle-check-big"></i></span><h3>Aktivasi</h3><p>Akun wilayah aktif dan siap digunakan.</p></article>
                </div>
            </div>
        </section>

        <section class="section preview-section">
            <div class="container preview-layout">
                <div class="preview-copy reveal">
                    <span class="eyebrow">Dirancang untuk pekerjaan nyata</span>
                    <h2>Informasi penting terlihat jelas, pekerjaan lebih <span>terkendali.</span></h2>
                    <p>Dashboard SIMDES menyajikan ringkasan administrasi dalam tampilan yang bersih dan mudah dipahami—agar pengurus dapat mengambil langkah berikutnya dengan percaya diri.</p>
                    <ul class="preview-checks">
                        <li><i data-lucide="check-circle-2"></i> Ringkasan administrasi wilayah</li>
                        <li><i data-lucide="check-circle-2"></i> Akses cepat ke fitur utama</li>
                        <li><i data-lucide="check-circle-2"></i> Tampilan yang nyaman di berbagai layar</li>
                    </ul>
                    <a class="text-link" href="#harga">Mulai bersama SIMDES <i data-lucide="arrow-up-right"></i></a>
                </div>
                <div class="preview-window reveal">
                    <div class="preview-sidebar"><span class="preview-brand"><i data-lucide="landmark"></i></span><span class="preview-nav active"><i data-lucide="layout-dashboard"></i></span><span class="preview-nav"><i data-lucide="users-round"></i></span><span class="preview-nav"><i data-lucide="files"></i></span><span class="preview-nav"><i data-lucide="wallet"></i></span><span class="preview-nav"><i data-lucide="settings"></i></span></div>
                    <div class="preview-main">
                        <div class="preview-header"><span><small>Ruang kerja</small><strong>Ringkasan wilayah</strong></span><span class="preview-user">PW <i data-lucide="chevron-down"></i></span></div>
                        <div class="preview-welcome"><div><small>Selamat datang kembali</small><h3>Panel administrasi</h3></div><button type="button" tabindex="-1"><i data-lucide="calendar-days"></i> Ringkasan</button></div>
                        <div class="preview-stats">
                            <div><span class="preview-stat-icon"><i data-lucide="users"></i></span><small>Total data warga</small><strong>1.248</strong><em>Data ilustrasi</em></div>
                            <div><span class="preview-stat-icon blue"><i data-lucide="file-clock"></i></span><small>Permohonan surat</small><strong>36</strong><em>Data ilustrasi</em></div>
                            <div><span class="preview-stat-icon amber"><i data-lucide="wallet"></i></span><small>Ringkasan kas</small><strong>Rp 12,4 jt</strong><em>Data ilustrasi</em></div>
                        </div>
                        <div class="preview-lower">
                            <div class="preview-chart"><div class="preview-chart-title"><span><strong>Aktivitas</strong><small>Ringkasan ilustratif</small></span><i data-lucide="ellipsis"></i></div><div class="preview-graph"><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div><div class="preview-days"><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span></div></div>
                            <div class="preview-todo"><strong>Perlu ditinjau</strong><div><i data-lucide="file-text"></i><span>Permohonan administrasi<small>Contoh tampilan</small></span></div><div><i data-lucide="message-circle"></i><span>Aspirasi warga<small>Contoh tampilan</small></span></div></div>
                        </div>
                    </div>
                    <span class="preview-caption"><i data-lucide="info"></i> Mockup dashboard · seluruh data hanya ilustrasi</span>
                </div>
            </div>
        </section>

        <section class="section faq-section" id="faq">
            <div class="container faq-layout">
                <div class="section-heading reveal">
                    <span class="eyebrow">Pertanyaan umum</span>
                    <h2>Hal yang ingin kamu <span>ketahui.</span></h2>
                    <p>Belum menemukan jawaban? Informasi layanan akan tersedia saat pendaftaran berlangganan dibuka.</p>
                    <a class="text-link" href="#harga">Lihat paket SIMDES <i data-lucide="arrow-up-right"></i></a>
                </div>
                <div class="faq-list reveal">
                    <details open><summary>Apa itu SIMDES?<span class="faq-plus"><i data-lucide="plus"></i></span></summary><p>SIMDES adalah platform digital untuk membantu RT, RW, perumahan, dan desa mengelola administrasi serta pelayanan masyarakat.</p></details>
                    <details><summary>Siapa saja yang dapat menggunakan SIMDES?<span class="faq-plus"><i data-lucide="plus"></i></span></summary><p>SIMDES ditujukan untuk pengurus RT, RW, perumahan, dan desa yang ingin mengelola administrasi wilayah dengan lebih teratur.</p></details>
                    <details><summary>Bagaimana cara mendaftar?<span class="faq-plus"><i data-lucide="plus"></i></span></summary><p>Pilih paket yang sesuai, lalu lengkapi formulir pendaftaran dengan informasi pengelola dan wilayah. Alur pembayaran saat ini masih berupa simulasi dan belum menerima pembayaran sungguhan.</p></details>
                    <details><summary>Apakah tersedia paket berlangganan?<span class="faq-plus"><i data-lucide="plus"></i></span></summary><p>Tersedia tiga pilihan paket: Basic, Pro, dan Enterprise. Informasi harga resmi akan diumumkan kemudian.</p></details>
                    <details><summary>Apakah SIMDES dapat digunakan melalui HP?<span class="faq-plus"><i data-lucide="plus"></i></span></summary><p>Ya, SIMDES dirancang agar dapat diakses melalui komputer, tablet, maupun ponsel.</p></details>
                    <details><summary>Bagaimana cara memperpanjang langganan?<span class="faq-plus"><i data-lucide="plus"></i></span></summary><p>Informasi perpanjangan langganan akan tersedia saat proses berlangganan SIMDES diluncurkan.</p></details>
                    <details><summary>Apakah data setiap wilayah terpisah?<span class="faq-plus"><i data-lucide="plus"></i></span></summary><p>Pemisahan data wilayah merupakan bagian dari pengembangan layanan berlangganan yang akan diinformasikan lebih lanjut.</p></details>
                </div>
            </div>
        </section>

        <section class="cta-section">
            <div class="container cta-inner reveal">
                <span class="cta-mark"><i data-lucide="leaf"></i></span>
                <h2>Mulai Digitalisasi Administrasi Wilayahmu Bersama SIMDES.</h2>
                <p>Kelola administrasi dan pelayanan masyarakat dengan lebih mudah melalui satu platform digital.</p>
                <div class="cta-actions">
                    <a class="button button-transparent" href="#harga">Lihat Paket</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-main">
            <div class="footer-about">
                <a class="brand footer-brand" href="#beranda"><span class="brand-mark"><i data-lucide="landmark"></i></span><span class="brand-copy"><strong>SIMDES</strong><small>Sistem Informasi Manajemen Desa</small></span></a>
                <p>Platform digital untuk mendukung administrasi dan pelayanan masyarakat yang lebih praktis, terorganisir, dan transparan.</p>
                <span class="footer-social-note"><i data-lucide="share-2"></i> Kanal media sosial SIMDES akan segera tersedia.</span>
            </div>
            <div class="footer-column"><h3>Navigasi</h3><a href="#beranda">Beranda</a><a href="#fitur">Fitur</a><a href="#harga">Harga</a><a href="#tentang">Tentang Kami</a><a href="#faq">FAQ</a></div>
            <div class="footer-column"><h3>Layanan</h3><a href="#fitur">Administrasi warga</a><a href="#fitur">Pelayanan surat</a><a href="#fitur">Keuangan wilayah</a><a href="#harga">Paket berlangganan</a></div>
            <div class="footer-column"><h3>Mulai</h3><a href="#harga">Pilih paket SIMDES</a><a href="#faq">Informasi pendaftaran</a><span>Informasi kontak layanan akan diumumkan.</span></div>
        </div>
        <div class="container footer-bottom"><span>&copy; {{ date('Y') }} SIMDES. Hak cipta dilindungi.</span><span>Dibuat untuk pelayanan wilayah yang lebih baik.</span></div>
    </footer>
</body>
</html>
