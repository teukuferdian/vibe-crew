
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\TalentController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Auth\OtpVerificationController;
use App\Http\Controllers\Auth\SocialController;
use App\Http\Controllers\WebsiteAnalyticsController;
use App\Http\Controllers\EventDocumentationController;

/*
|--------------------------------------------------------------------------
| ROUTE WEBSITE ANALYTICS
|--------------------------------------------------------------------------
*/

// Pencatatan pengunjung dan aktivitas website.
Route::post('/analytics/track', [WebsiteAnalyticsController::class, 'track'])
    ->middleware('throttle:120,1')
    ->name('analytics.track');


/*
|--------------------------------------------------------------------------
| RUTE BLOG PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/blog', [BlogController::class, 'index'])
    ->name('blog.index');

Route::get('/blog/{article:slug}', [BlogController::class, 'show'])
    ->name('blog.show');


/*
|--------------------------------------------------------------------------
| RUTE GOOGLE LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/auth/google', [SocialController::class, 'redirectToGoogle'])
    ->name('auth.google');

Route::get('/auth/google/callback', [SocialController::class, 'handleGoogleCallback'])
    ->name('auth.google.callback');


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA & PENCARIAN TALENT
|--------------------------------------------------------------------------
*/

Route::get('/', [TalentController::class, 'search'])
    ->name('talents.search');


/*
|--------------------------------------------------------------------------
| ROUTE DASHBOARD PINTAR
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $user = auth()->user();

    $role = $user->role ?? $user->usertype ?? 'talent';

    // Jika Admin, arahkan ke Dashboard Admin
    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // Wajib verifikasi OTP jika email belum terverifikasi
    if (!$user->email_verified_at) {
        return redirect()->route('otp.verify.show');
    }

    // Periksa data talent
    $talent = \App\Models\Talent::where('user_id', $user->id)->first();

    // Jika belum memiliki profil talent
    if (!$talent) {
        return redirect()->route('talent.register');
    }

    // Jika talent telah disetujui
    if ($talent->status === 'approved') {
        return redirect()->route('talent.dashboard');
    }

    // Jika masih menunggu persetujuan
    return redirect()->route('talent.pending');

})->middleware('auth')->name('dashboard');


/*
|--------------------------------------------------------------------------
| ROUTE KHUSUS PENGGUNA YANG TELAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | VERIFIKASI OTP EMAIL
    |--------------------------------------------------------------------------
    */

    Route::get('/verify-otp', [OtpVerificationController::class, 'show'])
        ->name('otp.verify.show');

    Route::post('/verify-otp', [OtpVerificationController::class, 'verify'])
        ->name('otp.verify.submit');

    Route::post('/verify-otp/resend', [OtpVerificationController::class, 'resend'])
        ->name('otp.resend');


    // Notifikasi Talent
    Route::post('/talent/notifications/{id}/read', [
        TalentController::class,
        'readNotification'
    ])->name('talent.notifications.read');


    /*
    |--------------------------------------------------------------------------
    | REGISTRASI & PORTOFOLIO TALENT
    |--------------------------------------------------------------------------
    */

    Route::get('/talent/register', [TalentController::class, 'create'])
        ->name('talent.register');

    Route::post('/talent/store', [TalentController::class, 'store'])
        ->name('talent.store');

    Route::post('/talent/media', [TalentController::class, 'storeMedia'])
        ->name('talent.media.store');


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD TALENT & UPDATE PROFIL
    |--------------------------------------------------------------------------
    */

    Route::get('/talent/dashboard', [TalentController::class, 'dashboard'])
        ->name('talent.dashboard');

    Route::put('/talent/profile/update', [TalentController::class, 'updateProfile'])
        ->name('talent.profile.update');

    Route::post('/talent/events/{id}/apply', [TalentController::class, 'applyEvent'])
        ->name('talent.event.apply');


    /*
    |--------------------------------------------------------------------------
    | HALAMAN PENDING TALENT
    |--------------------------------------------------------------------------
    */

    Route::get('/talent/pending', function () {

        $talent = \App\Models\Talent::where('user_id', auth()->id())->first();

        return view('talents.pending', compact('talent'));

    })->name('talent.pending');


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', function () {
        return redirect()->route('talent.register');
    })->name('profile.edit');


    /*
    |--------------------------------------------------------------------------
    | PANEL ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware(['role:admin'])
        ->prefix('admin')
        ->group(function () {

            // Dashboard Admin
            Route::get('/dashboard', [AdminController::class, 'index'])
                ->name('admin.dashboard');


            /*
            |--------------------------------------------------------------------------
            | CRUD TALENT
            |--------------------------------------------------------------------------
            */

            Route::post('/talent/store', [AdminController::class, 'store'])
                ->name('admin.talent.store');

            Route::put('/talents/{id}', [AdminController::class, 'update'])
                ->name('admin.talent.update');

            Route::delete('/talents/{id}', [AdminController::class, 'destroy'])
                ->name('admin.talent.destroy');

            Route::patch('/talent/{id}/approve', [AdminController::class, 'approve'])
                ->name('admin.talent.approve');

            Route::patch('/talent/{id}/reject', [AdminController::class, 'reject'])
                ->name('admin.talent.reject');


            /*
            |--------------------------------------------------------------------------
            | PENGELOLAAN LAMARAN EVENT
            |--------------------------------------------------------------------------
            */

            Route::patch('/applications/{id}/status', [
                AdminController::class,
                'updateApplicationStatus'
            ])->name('admin.applications.status');

            Route::patch('/applications/{id}/complete', [
                AdminController::class,
                'completeApplication'
            ])->name('admin.applications.complete');


            /*
            |--------------------------------------------------------------------------
            | CRUD EVENT
            |--------------------------------------------------------------------------
            */

            Route::post('/events/store', [AdminController::class, 'storeEvent'])
                ->name('admin.events.store');

            Route::patch('/events/{id}/toggle-status', [AdminController::class, 'toggleEventStatus'])
                ->name('admin.events.toggle-status');

            Route::delete('/events/{id}', [AdminController::class, 'destroyEvent'])
                ->name('admin.events.destroy');


            /*
            |--------------------------------------------------------------------------
            | ROUTE TALENT CONTROLLER
            |--------------------------------------------------------------------------
            */

            Route::post('/talents', [AdminController::class, 'store'])
                ->name('admin.talents.store');

            Route::patch('/talent/{talent}/approve', [AdminController::class, 'approve'])
                ->name('admin.talents.approve');

            Route::patch('/talent/{talent}/reject', [AdminController::class, 'reject'])
                ->name('admin.talents.reject');

            Route::delete('/talents/{talent}', [AdminController::class, 'destroy'])
                ->name('admin.talents.destroy');


            /*
            |--------------------------------------------------------------------------
            | MANAJEMEN ARTIKEL BLOG KHUSUS ADMIN
            |--------------------------------------------------------------------------
            */

            Route::get('/blog/create', [BlogController::class, 'create'])
                ->name('blog.create');

            Route::post('/blog', [BlogController::class, 'store'])
                ->name('blog.store');

            Route::delete('/blog/{id}', [BlogController::class, 'destroy'])
    ->name('blog.destroy');

    // ==========================================================================
// MANAJEMEN DOKUMENTASI / PORTOFOLIO EVENT
// ==========================================================================

Route::post('/documentations', [EventDocumentationController::class, 'store'])
    ->name('admin.documentations.store');

Route::put('/documentations/{id}', [EventDocumentationController::class, 'update'])
    ->name('admin.documentations.update');

Route::patch('/documentations/{id}/toggle-status', [EventDocumentationController::class, 'toggleStatus'])
    ->name('admin.documentations.toggle-status');

Route::delete('/documentations/{id}', [EventDocumentationController::class, 'destroy'])
    ->name('admin.documentations.destroy');

        });

});


/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
