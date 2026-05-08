<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnalyticsController as LegacyAnalyticsController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Admin\AnalyticsController as AdminAnalyticsController;
use App\Http\Controllers\VenueController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\UserBookingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\AdminAccessRequestController;
use App\Http\Controllers\Admin\PaymentSettingsController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\PublicSearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'landing'])->name('public.landing');
Route::get('/showtimes', [PublicController::class, 'showtimes'])->name('public.showtimes');
Route::get('/policies', [PublicController::class, 'policies'])->name('public.policies');

// Public Search Routes
Route::get('/search', [PublicSearchController::class, 'search'])->name('public.search');
Route::get('/search/suggestions', [PublicSearchController::class, 'suggestions'])->name('public.search.suggestions');
Route::post('/payments/midtrans/notification', [MidtransWebhookController::class, 'notification'])->name('payments.midtrans.notification');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');
    Route::get('register', [AdminAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [AdminAuthController::class, 'register'])
        ->middleware('throttle:3,1')
        ->name('register.submit');

    Route::middleware('admin.auth')->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('account', [AdminAccountController::class, 'edit'])->name('account.edit');
        Route::patch('account/profile', [AdminAccountController::class, 'updateProfile'])->name('account.profile.update');
        Route::patch('account/password', [AdminAccountController::class, 'updatePassword'])->name('account.password.update');
        Route::get('settings/payment', [PaymentSettingsController::class, 'edit'])->name('settings.payment.edit');
        Route::patch('settings/payment', [PaymentSettingsController::class, 'update'])->name('settings.payment.update');
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::resource('venues', VenueController::class)->except(['show']);
        Route::get('events/export', [EventController::class, 'export'])->name('events.export');
        Route::get('events/{event}', [EventController::class, 'show'])->whereNumber('event')->name('events.show');
        Route::resource('events', EventController::class)->except(['show']);
        Route::get('studios/export', [StudioController::class, 'export'])->name('studios.export');
        Route::post('studios/bulk-delete', [StudioController::class, 'bulkDestroy'])->name('studios.bulk-delete');
        Route::get('studios/bulk-delete', fn () => redirect()->route('admin.studios.index'))->name('studios.bulk-delete.redirect');
        Route::resource('studios', StudioController::class)->except(['show']);
        Route::get('jadwals/export', [JadwalController::class, 'export'])->name('jadwals.export');
        Route::get('jadwals/date/{tanggal}', [JadwalController::class, 'dateDetail'])->name('jadwals.date');
        Route::get('reports/event-jadwal', [JadwalController::class, 'exportCombined'])->name('reports.event-jadwal');
        Route::resource('jadwals', JadwalController::class)->except(['show']);
        Route::get('pemesanans/export', [PemesananController::class, 'export'])->name('pemesanans.export');
        Route::resource('pemesanans', PemesananController::class)->only(['index', 'create', 'store', 'show']);
        Route::patch('pemesanans/{pemesanan}/verify/approve', [PemesananController::class, 'approvePayment'])
            ->name('pemesanans.verify.approve');
        Route::patch('pemesanans/{pemesanan}/verify/reject', [PemesananController::class, 'rejectPayment'])
            ->name('pemesanans.verify.reject');
        Route::patch('pemesanans/{pemesanan}/vendor-settlement', [PemesananController::class, 'updateVendorSettlement'])
            ->name('pemesanans.vendor-settlement.update');
        Route::get('notifications', [NotificationController::class, 'adminIndex'])->name('notifications.index');
        Route::get('notifications/send', [NotificationController::class, 'adminCreate'])->name('notifications.create');
        Route::post('notifications/send', [NotificationController::class, 'adminSend'])->name('notifications.send');
        Route::post('notifications/read-all', [NotificationController::class, 'adminMarkAllRead'])->name('notifications.read-all');
        
        // Analytics Routes
        Route::get('analytics', [AdminAnalyticsController::class, 'index'])->name('analytics.dashboard');
        Route::get('analytics/export', [AdminAnalyticsController::class, 'export'])->name('analytics.export');
        Route::get('api/stats', [LegacyAnalyticsController::class, 'apiStats'])->name('analytics.api.stats');
        
        // Voucher Routes
        Route::resource('vouchers', VoucherController::class)->except(['show']);
        Route::post('vouchers/{voucher}/toggle', [VoucherController::class, 'toggleStatus'])->name('vouchers.toggle');
        Route::post('vouchers/validate', [VoucherController::class, 'validateVoucher'])->name('vouchers.validate');
        
        // Review Routes
        Route::resource('reviews', ReviewController::class)->only(['index', 'show', 'destroy']);
        Route::patch('reviews/{review}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
        Route::patch('reviews/{review}/reject', [ReviewController::class, 'reject'])->name('reviews.reject');
        Route::patch('reviews/{review}/feature', [ReviewController::class, 'feature'])->name('reviews.feature');
        Route::patch('reviews/{review}/unfeature', [ReviewController::class, 'unfeature'])->name('reviews.unfeature');
        
        // Wishlist Routes
        Route::resource('wishlists', WishlistController::class)->only(['index', 'destroy']);
        Route::get('wishlists/by-user/{user}', [WishlistController::class, 'byUser'])->name('wishlists.by-user');
        Route::get('wishlists/by-event/{event}', [WishlistController::class, 'byEvent'])->name('wishlists.by-event');
        
        // Audit Log Routes
        Route::resource('audit', AuditLogController::class)->only(['index', 'show']);

        Route::middleware('admin.owner')->group(function () {
            Route::get('access-requests', [AdminAccessRequestController::class, 'index'])->name('access-requests.index');
            Route::patch('access-requests/{admin}/approve', [AdminAccessRequestController::class, 'approve'])->name('access-requests.approve');
            Route::patch('access-requests/{admin}/reject', [AdminAccessRequestController::class, 'reject'])->name('access-requests.reject');
        });
    });
});

Route::prefix('user')->name('user.')->group(function () {
    Route::get('login', [UserAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [UserAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');
    Route::get('auth/google/redirect', [UserAuthController::class, 'redirectToGoogle'])->name('google.redirect');
    Route::get('auth/google/callback', [UserAuthController::class, 'handleGoogleCallback'])->name('google.callback');
    Route::get('register', [UserAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [UserAuthController::class, 'register'])
        ->middleware('throttle:3,1')
        ->name('register.submit');

    Route::middleware('user.auth')->group(function () {
        Route::post('logout', [UserAuthController::class, 'logout'])->name('logout');
        Route::get('/', [UserController::class, 'dashboard'])->name('dashboard');
        Route::get('events/{event}', [UserController::class, 'eventDetail'])->name('events.show');
        Route::get('bookings/export', [UserBookingController::class, 'export'])->name('bookings.export');
        Route::get('bookings/{booking}/export', [UserBookingController::class, 'exportSingle'])->name('bookings.export.single');
        Route::get('bookings/{booking}/open', [UserBookingController::class, 'ticket'])->name('bookings.open');
        Route::get('bookings/{booking}/ticket', [UserBookingController::class, 'ticket'])->name('bookings.ticket');
        Route::get('bookings/{booking}/ticket/pdf', [UserBookingController::class, 'ticketPdf'])->name('bookings.ticket.pdf');
        Route::get('bookings/{booking}/pay', [UserBookingController::class, 'pay'])->name('bookings.pay');
        Route::post('bookings/{booking}/pay/midtrans', [UserBookingController::class, 'startMidtransPayment'])->name('bookings.pay.midtrans');
        Route::post('bookings/{booking}/pay/confirm', [UserBookingController::class, 'confirmPayment'])->name('bookings.pay.confirm');
        Route::get('bookings/{booking}/review', [UserBookingController::class, 'reviewForm'])->name('bookings.review');
        Route::post('bookings/{booking}/review', [UserBookingController::class, 'submitReview'])->name('bookings.review.submit');
        
        // Booking routes with rate limiting (5 attempts per minute)
        Route::middleware('throttle:5,1')->group(function () {
            Route::post('bookings', [UserBookingController::class, 'store'])->name('bookings.store');
        });
        
        Route::resource('bookings', UserBookingController::class)->only(['index', 'create', 'show', 'destroy']);
        Route::get('notifications', [NotificationController::class, 'userIndex'])->name('notifications.index');
        Route::post('notifications/read-all', [NotificationController::class, 'userMarkAllRead'])->name('notifications.read-all');
        
        // User Voucher Routes
        Route::get('vouchers', [VoucherController::class, 'userIndex'])->name('vouchers.index');
        Route::post('vouchers/claim', [VoucherController::class, 'claim'])->name('vouchers.claim');
        
        // User Wishlist Routes
        Route::get('wishlists', [WishlistController::class, 'userIndex'])->name('wishlists.index');
        Route::post('wishlists/{event}', [WishlistController::class, 'store'])->name('wishlists.store');
        Route::delete('wishlists/{event}', [WishlistController::class, 'userDestroy'])->name('wishlists.destroy');
    });
});
