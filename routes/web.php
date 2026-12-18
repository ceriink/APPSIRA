<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CashTransactionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DuesTypeController;
use App\Http\Controllers\Admin\GlobalSearchController;
use App\Http\Controllers\Admin\LocalAttractionController;
use App\Http\Controllers\Admin\LocalProductController;
use App\Http\Controllers\Admin\MonthlyReportController;
use App\Http\Controllers\Admin\NeighborhoodController;
use App\Http\Controllers\Admin\NeighborhoodFinanceController;
use App\Http\Controllers\Admin\PortalDashboardController;
use App\Http\Controllers\Admin\PortalPostController;
use App\Http\Controllers\Admin\VillageOfficialController;
use App\Http\Controllers\Admin\VillageProfileController;
use App\Http\Controllers\AdminLetterController;
use App\Http\Controllers\CitizenController;
use App\Http\Controllers\CitizenDashboardController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DirectoryPrivacyController;
use App\Http\Controllers\DuePaymentController;
use App\Http\Controllers\DuesController;
use App\Http\Controllers\LetterRequestController;
use App\Http\Controllers\NeighborhoodDirectoryController;
use App\Http\Controllers\NeighborhoodFinancePublicController;
use App\Http\Controllers\NotificationPreferenceController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\PortalNotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\ResidentRegistryController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TenantHomeController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'marketing.landing', [
    'plans' => config('simdes.plans'),
])->name('home');

Route::get('/portal', [PortalController::class, 'index'])->name('portal.home');

Route::prefix('berlangganan')->name('subscription.')->group(function () {
    Route::get('/daftar', [SubscriptionController::class, 'create'])->name('register');
    Route::post('/daftar', [SubscriptionController::class, 'store'])->name('register.store');
});

Route::domain('{tenant}.'.config('simdes.tenant_domain'))
    ->middleware('tenant.subscription')
    ->where(['tenant' => '[a-z0-9][a-z0-9-]{0,61}[a-z0-9]'])
    ->group(function () {
        Route::get('/', [TenantHomeController::class, 'index'])->name('tenant.home');
        Route::get('/berlangganan/pembayaran', [SubscriptionController::class, 'payment'])->name('tenant.subscription.payment');
        Route::post('/berlangganan/pembayaran/metode', [SubscriptionController::class, 'selectPaymentMethod'])->name('tenant.subscription.payment.method');
        Route::post('/berlangganan/pembayaran/simulasikan', [SubscriptionController::class, 'simulatePayment'])->name('tenant.subscription.payment.simulate');
        Route::post('/berlangganan/pembayaran/simulasikan-gagal', [SubscriptionController::class, 'simulateFailure'])->name('tenant.subscription.payment.fail');
        Route::post('/berlangganan/pembayaran/batalkan', [SubscriptionController::class, 'cancelSimulation'])->name('tenant.subscription.payment.cancel');
        Route::get('/berlangganan/pembayaran/instruksi', [SubscriptionController::class, 'instructions'])->name('tenant.subscription.payment.instructions');
        Route::get('/berlangganan/status', [SubscriptionController::class, 'status'])->name('tenant.subscription.status');
        Route::get('/berlangganan/selesai', [SubscriptionController::class, 'demoComplete'])->name('tenant.subscription.complete');
        Route::get('/berlangganan/perpanjangan', [TenantHomeController::class, 'renewal'])->name('tenant.subscription.renewal');
    });

Route::get('/berita', [PortalController::class, 'posts'])->name('portal.posts.index');
Route::get('/berita/{slug}', [PortalController::class, 'post'])->name('portal.posts.show');
Route::get('/umkm', [PortalController::class, 'products'])->name('portal.products.index');
Route::get('/umkm/{slug}', [PortalController::class, 'product'])->name('portal.products.show');
Route::get('/wisata', [PortalController::class, 'attractions'])->name('portal.attractions.index');
Route::get('/wisata/{slug}', [PortalController::class, 'attraction'])->name('portal.attractions.show');

Route::middleware(['auth', 'role:warga', 'subscription.access'])->group(function () {
    Route::get('/notifikasi', [PortalNotificationController::class, 'index'])->name('portal.notifications.index');
    Route::patch('/notifikasi/baca-semua', [PortalNotificationController::class, 'markAllRead'])->name('portal.notifications.read-all');
    Route::patch('/notifikasi/{notification}/dibaca', [PortalNotificationController::class, 'markRead'])
        ->name('portal.notifications.read');
    Route::get('/notifikasi/preferensi', [NotificationPreferenceController::class, 'edit'])->name('portal.notifications.preferences.edit');
    Route::put('/notifikasi/preferensi', [NotificationPreferenceController::class, 'update'])->name('portal.notifications.preferences.update');
    Route::post('/push-subscriptions', [PushSubscriptionController::class, 'store'])->name('push-subscriptions.store');
    Route::delete('/push-subscriptions', [PushSubscriptionController::class, 'destroy'])->name('push-subscriptions.destroy');
});

// Otomatis arahkan (redirect) setelah login sesuai role
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('warga.dashboard');
})->middleware(['auth', 'subscription.access'])->name('dashboard');

// ----------------------------------------------------
// GROUP ROUTE KHUSUS ADMIN
// ----------------------------------------------------
Route::middleware(['auth', 'role:admin', 'subscription.access', 'admin.activity'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/notifications', [PortalNotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/read-all', [PortalNotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::patch('/notifications/{notification}/read', [PortalNotificationController::class, 'markRead'])->name('notifications.read');
    Route::get('/search', GlobalSearchController::class)->name('search');
    Route::get('/activity', [ActivityLogController::class, 'index'])->name('activity.index');
    Route::get('/portal', [PortalDashboardController::class, 'index'])->name('portal.index');
    Route::get('/portal/profil-desa', [VillageProfileController::class, 'edit'])->name('portal.profile.edit');
    Route::put('/portal/profil-desa', [VillageProfileController::class, 'update'])->name('portal.profile.update');

    Route::get('/citizens', [CitizenController::class, 'index'])->name('citizens.index');

    // Route aksi verifikasi warga
    Route::patch('/user/{id}/verify', function ($id) {
        $user = User::forCurrentTenant()->findOrFail($id);
        $user->update(['is_verified' => true]);

        return back()->with('success', 'Akun warga berhasil diverifikasi!');
    })->name('verify.user');

    // Rute Iuran Kas Warga
    Route::get('/dues', [DuesController::class, 'indexAdmin'])->name('dues.index');
    Route::get('/dues/create', [DuesController::class, 'create'])->name('dues.create');
    Route::post('/dues', [DuesController::class, 'store'])->name('dues.store');
    Route::post('/dues/generate', [DuesController::class, 'generateBills'])->name('dues.generate');
    Route::delete('/dues/{id}', [DuesController::class, 'destroy'])->name('dues.destroy');
    Route::get('/dues/types', [DuesTypeController::class, 'index'])->name('dues.types.index');
    Route::get('/dues/types/create', [DuesTypeController::class, 'create'])->name('dues.types.create');
    Route::post('/dues/types', [DuesTypeController::class, 'store'])->name('dues.types.store');
    Route::get('/dues/types/{duesType}/edit', [DuesTypeController::class, 'edit'])->name('dues.types.edit');
    Route::put('/dues/types/{duesType}', [DuesTypeController::class, 'update'])->name('dues.types.update');
    Route::patch('/dues/types/{duesType}/toggle', [DuesTypeController::class, 'toggle'])->name('dues.types.toggle');
    Route::get('/dues/payments', [DuePaymentController::class, 'adminIndex'])->name('dues.payments.index');
    Route::patch('/dues/payments/{payment}', [DuePaymentController::class, 'verify'])->name('dues.payments.verify');
    Route::get('/dues/payments/{payment}/proof', [DuePaymentController::class, 'downloadProof'])->name('dues.payments.proof');
    Route::get('/cash', [CashTransactionController::class, 'index'])->name('cash.index');
    Route::get('/cash/create', [CashTransactionController::class, 'create'])->name('cash.create');
    Route::post('/cash', [CashTransactionController::class, 'store'])->name('cash.store');
    Route::patch('/cash/{cashTransaction}/visibility', [CashTransactionController::class, 'updateVisibility'])->name('cash.visibility');
    Route::delete('/cash/{cashTransaction}', [CashTransactionController::class, 'destroy'])->name('cash.destroy');
    Route::get('/cash/{cashTransaction}/document', [CashTransactionController::class, 'downloadAttachment'])->name('cash.document');
    Route::get('/neighborhood-finance', [NeighborhoodFinanceController::class, 'index'])->name('neighborhood-finance.index');
    Route::get('/neighborhood-finance/create', [NeighborhoodFinanceController::class, 'create'])->name('neighborhood-finance.create');
    Route::post('/neighborhood-finance', [NeighborhoodFinanceController::class, 'store'])->name('neighborhood-finance.store');
    Route::get('/neighborhood-finance/report', [NeighborhoodFinanceController::class, 'report'])->name('neighborhood-finance.report');
    Route::get('/neighborhood-finance/report/export', [NeighborhoodFinanceController::class, 'export'])->name('neighborhood-finance.export');
    Route::get('/neighborhood-finance/{transaction}/edit', [NeighborhoodFinanceController::class, 'edit'])->name('neighborhood-finance.edit');
    Route::put('/neighborhood-finance/{transaction}', [NeighborhoodFinanceController::class, 'update'])->name('neighborhood-finance.update');
    Route::patch('/neighborhood-finance/{transaction}/visibility', [NeighborhoodFinanceController::class, 'updateVisibility'])->name('neighborhood-finance.visibility');
    Route::get('/neighborhood-finance/{transaction}/document', [NeighborhoodFinanceController::class, 'downloadAttachment'])->name('neighborhood-finance.document');
    Route::get('/neighborhoods', [NeighborhoodController::class, 'index'])->name('neighborhoods.index');
    Route::get('/neighborhoods/create', [NeighborhoodController::class, 'create'])->name('neighborhoods.create');
    Route::post('/neighborhoods', [NeighborhoodController::class, 'store'])->name('neighborhoods.store');
    Route::get('/neighborhoods/{neighborhood}/edit', [NeighborhoodController::class, 'edit'])->name('neighborhoods.edit');
    Route::put('/neighborhoods/{neighborhood}', [NeighborhoodController::class, 'update'])->name('neighborhoods.update');
    Route::get('/neighborhood-events/create', [NeighborhoodController::class, 'createEvent'])->name('neighborhood-events.create');
    Route::post('/neighborhood-events', [NeighborhoodController::class, 'storeEvent'])->name('neighborhood-events.store');
    Route::get('/neighborhood-events/{event}/edit', [NeighborhoodController::class, 'editEvent'])->name('neighborhood-events.edit');
    Route::put('/neighborhood-events/{event}', [NeighborhoodController::class, 'updateEvent'])->name('neighborhood-events.update');
    Route::delete('/neighborhood-events/{event}', [NeighborhoodController::class, 'destroyEvent'])->name('neighborhood-events.destroy');
    Route::get('/reports/monthly', [MonthlyReportController::class, 'index'])->name('monthly-reports.index');
    Route::get('/reports/monthly/export', [MonthlyReportController::class, 'export'])->name('monthly-reports.export');

    Route::resource('citizens', CitizenController::class);
    Route::resource('residents', ResidentRegistryController::class);
    Route::resource('officials', VillageOfficialController::class)->except(['show']);
    Route::resource('posts', PortalPostController::class)->except(['show']);
    Route::resource('products', LocalProductController::class)->except(['show']);
    Route::resource('attractions', LocalAttractionController::class)->except(['show']);

    Route::get('/letters', [AdminLetterController::class, 'index'])->name('letters.index');
    Route::patch('/letters/{id}', [AdminLetterController::class, 'updateStatus'])->name('letters.update');
    Route::get('/letters/{id}/print', [AdminLetterController::class, 'printPdf'])->name('letters.print');
    Route::get('/letters/{letter}/document', [AdminLetterController::class, 'downloadSupportingDocument'])->name('letters.document');

    // Rute Pengaduan Warga oleh Admin
    Route::get('/complaints', [ComplaintController::class, 'indexAdmin'])->name('complaints.index');
    Route::patch('/complaints/{id}', [ComplaintController::class, 'updateStatus'])->name('complaints.update');
});

// ----------------------------------------------------
// GROUP ROUTE KHUSUS WARGA
// ----------------------------------------------------
Route::middleware(['auth', 'role:warga', 'subscription.access'])->prefix('warga')->as('warga.')->group(function () {
    Route::get('/dashboard', [CitizenDashboardController::class, 'index'])->name('dashboard');
    Route::get('/keuangan', [CitizenDashboardController::class, 'finance'])->name('finance');

    Route::get('/letter/create', [LetterRequestController::class, 'create'])->name('letter.create');
    Route::post('/letter/store', [LetterRequestController::class, 'store'])->name('letter.store');
    Route::get('/letters/{letter}/print', [AdminLetterController::class, 'printForCitizen'])->name('letters.print');

    // Route Pengaduan Warga
    Route::get('/complaint/create', [ComplaintController::class, 'create'])->name('complaint.create');
    Route::post('/complaint/store', [ComplaintController::class, 'store'])->name('complaint.store');

    Route::get('/dues', [DuesController::class, 'indexWarga'])->name('dues.index');
    Route::post('/dues/{due}/payments', [DuePaymentController::class, 'submit'])->name('dues.payments.store');
    Route::get('/dues/{due}/receipt', [DuePaymentController::class, 'receipt'])->name('dues.receipt');
    Route::get('/direktori', [NeighborhoodDirectoryController::class, 'index'])->name('directory.index');
    Route::get('/direktori/foto/{user}', [NeighborhoodDirectoryController::class, 'photo'])->name('directory.photo');
    Route::get('/direktori/privasi', [DirectoryPrivacyController::class, 'edit'])->name('directory.privacy.edit');
    Route::put('/direktori/privasi', [DirectoryPrivacyController::class, 'update'])->name('directory.privacy.update');
});

Route::get('/keuangan-lingkungan', [NeighborhoodFinancePublicController::class, 'index'])->name('neighborhood-finance.public');
Route::get('/keuangan-lingkungan/export', [NeighborhoodFinancePublicController::class, 'export'])->name('neighborhood-finance.public.export');

Route::middleware(['auth', 'subscription.access'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
