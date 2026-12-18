<?php

return [
    'tenant_domain' => env('SIMDES_TENANT_DOMAIN', 'localhost'),
    'plans' => [
        [
            'slug' => 'basic',
            'name' => 'Basic',
            'description' => 'Untuk kebutuhan administrasi dasar.',
            'monthly_price' => 50000,
            'yearly_price' => 550000,
            'features' => [
                'Manajemen data warga',
                'Administrasi surat dasar',
                'Berita dan pengumuman',
                'Akses melalui browser',
            ],
        ],
        [
            'slug' => 'pro',
            'name' => 'Pro',
            'description' => 'Untuk pengelolaan administrasi yang lebih lengkap.',
            'monthly_price' => 100000,
            'yearly_price' => 1100000,
            'popular' => true,
            'features' => [
                'Semua fasilitas Basic',
                'Manajemen kartu keluarga',
                'Pengelolaan keuangan dan iuran',
                'Aspirasi dan pengaduan',
                'Laporan administrasi',
            ],
        ],
        [
            'slug' => 'enterprise',
            'name' => 'Enterprise',
            'description' => 'Untuk kebutuhan pengelolaan wilayah yang lebih luas.',
            'monthly_price' => 150000,
            'yearly_price' => 1650000,
            'features' => [
                'Semua fasilitas Pro',
                'Dukungan beberapa unit wilayah',
                'Ringkasan administrasi terpadu',
                'Pendampingan implementasi',
                'Pengaturan sesuai kebutuhan wilayah',
            ],
        ],
    ],
];
