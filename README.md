<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## Autentikasi SIRA

- Jalankan `php artisan migrate` untuk membuat tabel aplikasi dan registri keluarga/penduduk.
- Admin mengisi data penduduk terlebih dahulu dari menu **Data Penduduk**. Registrasi warga mencocokkan nama, NIK 16 digit, dan nomor KK 16 digit dengan data tersebut.
- Warga masuk dengan email atau username (username bersifat opsional saat registrasi). Lupa password menggunakan email yang terdaftar, jadi konfigurasi mail aplikasi harus aktif.
- Admin mengelola akun dan role dari menu **Akun Warga**. Akun admin demo dari seeder: `admin@sira.com` / `password123`; ganti kredensial demo sebelum aplikasi digunakan.

## Langganan SIMDES (Mode Demo)

- Landing pemasaran tetap berada di domain utama. Setiap pendaftaran membuat akun administrator, langganan berstatus `PENDING`, dan transaksi terpisah berstatus `PENDING_DEMO`; data tersebut disimpan di database yang sama tanpa mengubah skema pengguna/warga yang sudah ada.
- Untuk pengembangan lokal, `SIMDES_TENANT_DOMAIN=localhost` membuat alamat wilayah berbentuk `{slug}.localhost`; browser modern mengarahkan subdomain `.localhost` ke komputer lokal. Redirect mempertahankan skema dan port aktif, sehingga `php artisan serve --host=127.0.0.1 --port=8000` akan menuju `{slug}.localhost:8000`. Cookie sesi sengaja tetap host-only (`SESSION_DOMAIN=null`): alur tenant mengambil data dari database, jadi sesi root tidak perlu dibagikan antar-subdomain.
- Untuk produksi, atur `APP_URL=https://desa.id` dan `SIMDES_TENANT_DOMAIN=desa.id`, arahkan DNS wildcard `*.desa.id` ke aplikasi, dan siapkan sertifikat TLS wildcard. Pengelolaan DNS dan sertifikat dilakukan di infrastruktur hosting.
- Jalankan migrasi yang tersedia dengan `php artisan migrate` sebelum mencoba alur. Pendaftaran menyimpan password administrator dalam bentuk hash, lalu membuat tenant pada domain yang dipilih.
- Pembayaran sepenuhnya simulasi. Tidak ada QR, rekening, payment gateway, penagihan, maupun uang sungguhan. Status `PAID_DEMO` hanya mengaktifkan `ACTIVE_DEMO`; masa uji yang berakhir mengubah status menjadi `EXPIRED`.
- Halaman utama tenant aktif menampilkan login/register. Login memakai autentikasi Laravel yang sudah ada dan akses dashboard akun berlangganan dibatasi ke domain tenantnya; admin lama yang tidak memiliki relasi langganan tetap dapat memakai akses sebelumnya.
- Harga Pro bulanan Rp100.000 adalah harga uji coba, bukan harga resmi. Paket/periode tanpa harga tetap ditampilkan sebagai “Belum ditetapkan” dan data harga demo tetap terpisah dari transaksi pembayaran nyata.

## Portal Desa

- Jalankan `php artisan migrate` lalu `php artisan storage:link` agar foto profil, perangkat, berita, produk, dan potensi lokal tampil.
- Admin mengelola portal lewat **Portal Desa** setelah login. Isi profil desa, perangkat, berita/pengumuman, UMKM, dan wisata; konten berstatus draft tidak terlihat publik.
- Penerbitan berita/pengumuman membuat notifikasi di akun warga. Untuk Web Push, jalankan `php artisan webpush:generate-keys`, simpan hasilnya pada `VAPID_PUBLIC_KEY` dan `VAPID_PRIVATE_KEY`, lalu isi `VAPID_SUBJECT` pada `.env`. Gunakan HTTPS (atau localhost) dan warga harus menyetujui izin notifikasi pada peramban.
- Pusat notifikasi tersedia dari navigasi warga maupun admin, dengan status baca dan aksi tandai semua dibaca. Warga mengatur kanal in-app/Web Push per kategori dari **Preferensi notifikasi**; izin browser dan langganan perangkat tetap diperlukan untuk push. Notifikasi juga dipicu oleh kegiatan lingkungan, tagihan/pengingat, verifikasi pembayaran, perubahan status surat, dan balasan aspirasi. Jalankan `php artisan queue:work` agar Web Push terkirim; pekerjaan push baru diproses setelah transaksi database berhasil.

## Dashboard Administrasi

- Dashboard admin merangkum penduduk/keluarga, surat, aspirasi, kas, dan tunggakan, lalu memuat ulang statistik setiap 60 detik.
- Registri penduduk mendukung pencarian, filter status, pengurutan, detail anggota keluarga, dan status kependudukan. Menghapus data registri melepas tautan akun terkait, bukan menghapus akun login.
- Buku kas, bukti transaksi, tagihan iuran, dan rekap bulanan tersedia di panel admin. Gunakan **Buat tagihan hingga bulan berjalan** di menu iuran untuk mencatat tunggakan; saat admin mencatat pembayaran, tagihan menjadi lunas dan pemasukan iuran masuk otomatis ke buku kas.
- Kas RT/RW atau perumahan dikelola terpisah melalui menu **Kas Lingkungan**. Pemasukan, pengeluaran, iuran keamanan/kebersihan/sampah, bukti privat, grafik, saldo otomatis, dan rekap bulanan tersimpan pada tabel khusus; laporan admin dapat dicetak atau diunduh sebagai CSV untuk Excel.
- Catatan kas lingkungan menyimpan pencatat dan admin yang terakhir mengubahnya; transaksi tidak dihapus dari antarmuka agar riwayat tetap dapat dipertanggungjawabkan.
- Halaman publik **Keuangan RT/RW / Perumahan** hanya menampilkan transaksi yang admin publikasikan beserta ringkasan publik yang aman. Warga dapat membuka tautan melalui ponsel, membagikannya melalui fitur berbagi/WhatsApp, mengunduh CSV, atau mencetak dan menyimpan laporan sebagai PDF. Bukti transaksi dan keterangan internal tidak pernah ditampilkan pada laporan publik.
- Untuk tagihan berulang, buka **Kelola jenis tagihan** untuk menetapkan nominal, periode mingguan/bulanan/tahunan, jatuh tempo, dan sasaran warga. Perintah `php artisan dues:run-cycle` menerbitkan tagihan periode berjalan secara idempoten dan mengirim notifikasi in-app. Di produksi, jalankan scheduler Laravel (`php artisan schedule:run` setiap menit dari cron/Task Scheduler); pengingat dikirim sampai tiga hari sebelum jatuh tempo dan pemberitahuan tunggakan dikirim sekali setelah lewat jatuh tempo.
- Warga mengirim bukti pembayaran dari halaman tagihan; berkas disimpan di disk privat. Admin memeriksa antrean **Verifikasi pembayaran**. Persetujuan menandai tagihan lunas, mencatat pemasukan privat pada buku kas, dan menyediakan kuitansi yang dapat dicetak/disimpan sebagai PDF dari peramban. Penolakan memerlukan catatan admin. Pembayaran saat ini diverifikasi manual; kolom metode/reference gateway disediakan sebagai titik integrasi, belum terhubung ke penyedia payment gateway.
- Rekap bulanan dapat dicetak atau disimpan ke PDF melalui dialog cetak peramban. Ekspor spreadsheet berupa CSV yang dapat dibuka dengan Excel.
- Surat hanya dapat dicetak setelah admin mengubah status menjadi **Siap cetak** dan mengisi nomor surat resmi. Aspirasi menyimpan status, balasan admin, dan riwayat tindak lanjut.
- Dashboard warga menampilkan profil/KK milik warga yang sedang login, layanan dan notifikasi miliknya, serta transaksi keuangan publik saja. Admin harus secara eksplisit menandai transaksi kas untuk publikasi dan menulis ringkasan publik; bukti transaksi dan keterangan internal disimpan privat.
- Dokumen persyaratan surat disimpan pada disk privat dan hanya admin yang dapat mengunduhnya.

## Direktori Warga dan Informasi Lingkungan

- Admin membuat data RW terlebih dahulu, kemudian RT di bawah RW, atau unit perumahan, melalui **Data RT/RW**. Hubungkan penduduk ke unitnya dari form **Data Penduduk**.
- Direktori tetangga hanya tersedia bagi akun warga yang masuk dan terhubung ke penduduk aktif di lingkungan yang sama. Nama warga hanya tampil setelah mereka mengaktifkan persetujuan direktori.
- Warga mengelola persetujuan kontak dan foto dari **Atur privasi saya**. Kontak dan foto bersifat opsional; NIK, nomor KK, alamat rumah lengkap, dan informasi keluarga tidak ditampilkan.
- Admin mengelola informasi ketua dan kegiatan. Nomor kontak ketua hanya ditampilkan jika admin mencatat persetujuan publik; kegiatan, kerja bakti, keamanan, kebersihan, dan fasilitas umum hanya terlihat setelah dipublikasikan.

## Struktur Aplikasi, REST API, dan Fitur Pendukung

Tahap awal API mempertahankan Laravel Blade + Tailwind yang sudah digunakan. Autentikasi API memakai cookie sesi Laravel dan perlindungan CSRF; endpoint admin dilindungi middleware role `admin`. API tidak menerima perubahan role atau data kependudukan dari endpoint profil.

### Struktur folder

```text
app/
  Http/
    Controllers/          # Controller web/admin/warga
    Controllers/Api/V1/   # Endpoint JSON versi 1
    Middleware/           # Role dan pencatatan aktivitas admin
    Requests/             # Validasi Form Request
  Models/                 # Model dan relasi Eloquent
  Services/               # Logika pencarian dan domain yang dapat dipakai ulang
database/
  migrations/             # Skema dan perubahan database
  seeders/                # Data awal lokal
resources/
  js/                     # Alpine.js dan state submit/loading
  views/
    admin/                # Halaman administrasi per modul
    warga/                # Halaman layanan warga
    components/           # Komponen Blade bersama
    layouts/              # Layout portal dan aplikasi
routes/
  api.php                 # Endpoint JSON /api/v1
  auth.php                # Registrasi, login, reset password, logout
  web.php                 # Halaman dan aksi form berbasis sesi
```

### Endpoint API versi 1 yang tersedia

| Metode | Endpoint | Akses | Fungsi |
|---|---|---|---|
| `GET` | `/api/v1/me` | Sesi login | Profil aman milik akun aktif |
| `PATCH` | `/api/v1/me` | Sesi login | Ubah nama, email, dan nomor telepon |
| `PUT` | `/api/v1/me/password` | Sesi login | Ganti password dengan verifikasi password saat ini |
| `GET` | `/api/v1/admin/search?q=&module=&category=&from=&to=` | Admin | Pencarian lintas modul dan filter |
| `GET` | `/api/v1/admin/activity?user_id=&from=&to=` | Admin | Riwayat aktivitas admin |

Permintaan perubahan data harus menyertakan cookie sesi dan token CSRF. Gunakan `Accept: application/json` agar validasi mengembalikan JSON `422`. Hasil pencarian tidak menyertakan NIK, nomor KK, alamat lengkap, password, atau bukti berkas. Endpoint admin mengembalikan `401` jika belum login dan `403` jika role tidak sesuai.

CRUD domain yang sudah tersedia tetap dilayani oleh route web admin/warga: registri penduduk dan keluarga, akun, surat, aspirasi/tindak lanjut, tagihan/pembayaran, kas desa/lingkungan, profil desa, perangkat, berita, UMKM, wisata, serta direktori. Pemindahan setiap CRUD ke REST API versi 1 dilakukan bertahap dengan validasi dan Resource khusus per domain; endpoint CRUD JSON tersebut belum seluruhnya tersedia pada tahap ini.

### Skema dan relasi inti

- `users` menyimpan akun dan role (`admin`/`warga`); `users.resident_id` menautkan akun warga ke satu `residents`.
- `families` mempunyai banyak `residents`; data NIK berada pada `residents`, nomor KK dan alamat keluarga pada `families`.
- `neighborhoods` dapat memiliki unit induk RW dan banyak penduduk/kegiatan; `residents.neighborhood_id` menghubungkan warga ke RT/RW/perumahan.
- `neighborhood_events` mencatat kegiatan, jadwal kerja bakti, keamanan, kebersihan, dan fasilitas; `created_by` mengarah ke admin pembuat.
- `dues_types` mempunyai banyak `dues`; `dues` mengarah ke warga dan jenis tagihan serta mempunyai riwayat `due_payments`. Transaksi pembayaran dapat terhubung ke `cash_transactions`.
- `complaints` mempunyai banyak `complaint_follow_ups`; surat tersimpan di `letter_requests`.
- `portal_posts` ditulis oleh akun admin; `local_products` dan `local_attractions` menyimpan etalase publik.
- `cash_transactions` dan `neighborhood_cash_transactions` adalah buku kas terpisah; keduanya menyimpan kategori, nominal, tanggal, catatan, publikasi, dan bukti privat.
- `admin_activity_logs` mengarah ke akun admin dan menyimpan nama route, metode, tipe/id subjek, status HTTP, serta waktu. Payload formulir, password, dan NIK tidak dicatat.

### Validasi, ekspor, dan penyimpanan

- Form web memakai Laravel validation/Form Request; endpoint profil API memakai validasi email unik, format telepon, verifikasi password saat ini, konfirmasi password baru, dan whitelist field.
- Pencarian admin mencakup penduduk, KK, akun, surat, aspirasi, konten portal, tagihan, perangkat, lingkungan, dan transaksi. Filter kategori/status dan rentang tanggal dapat digabung.
- Rekap keuangan dan laporan yang tersedia dapat diekspor sebagai CSV yang dapat dibuka di Excel. Halaman surat/laporan menyediakan tampilan cetak peramban untuk simpan sebagai PDF; generator `.xlsx` dan PDF server-side belum dipasang.
- Berkas bukti pembayaran/surat memakai disk privat dan route berotorisasi; gunakan disk lokal untuk pengembangan, lalu konfigurasi disk cloud sebelum produksi.
- Tombol formulir bertanda `data-loading-label` menampilkan status proses; komponen `x-empty-state` memberi pesan kosong yang konsisten. Penghapusan menggunakan konfirmasi di form terkait.

### Menjalankan aplikasi lokal

1. Salin `.env.example` menjadi `.env`, lalu isi koneksi MySQL pada `DB_*`, `APP_URL`, dan konfigurasi mail jika menggunakan reset password.
2. Jalankan `composer install` dan `npm install`.
3. Jalankan `php artisan key:generate`, lalu `php artisan migrate --seed`.
4. Jalankan `php artisan storage:link` dan `npm run build`.
5. Untuk mode pengembangan, gunakan `composer run dev` atau jalankan `php artisan serve` dan `npm run dev` di terminal terpisah.
6. Seeder menyediakan akun demo lokal `admin@sira.com` dan `password123`; ganti kredensial dan secret sebelum deployment.

Perubahan database untuk riwayat aktivitas admin memerlukan migrasi `2026_12_10_000007_create_admin_activity_logs_table.php`. Jangan mengaktifkan akun demo atau kredensial contoh di lingkungan produksi.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
