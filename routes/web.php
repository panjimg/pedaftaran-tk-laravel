<?php

use App\Http\Controllers\Admin\BatchController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Parent\AccountController;
use App\Http\Controllers\Parent\PaymentController;
use App\Http\Controllers\Parent\RegistrationController;
use App\Http\Controllers\PublicPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/program', [PublicPageController::class, 'program'])->name('public.program');
Route::get('/biaya-ppdb', [PublicPageController::class, 'fees'])->name('public.fees');
Route::get('/fasilitas', [PublicPageController::class, 'facilities'])->name('public.facilities');
Route::get('/kontak', [PublicPageController::class, 'contact'])->name('public.contact');

Route::middleware('guest')->group(function () {
    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/masuk', [RegisterController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [RegisterController::class, 'login'])->name('login.store');
});
Route::post('/keluar', [RegisterController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/email/verifikasi', fn () => view('auth.verify-email'))->name('verification.notice');
    Route::post('/email/verifikasi', [RegisterController::class, 'verifyEmail'])
        ->middleware('throttle:6,1')
        ->name('verification.verify');
    Route::post('/email/verifikasi/notifikasi', [RegisterController::class, 'resendVerificationCode'])
        ->middleware('throttle:3,1')
        ->name('verification.send');
});
Route::delete('/orang-tua/akun', [AccountController::class, 'destroy'])
    ->middleware(['auth', 'role:parent'])
    ->name('parent.account.destroy');

Route::middleware(['auth', 'verified', 'role:parent'])->prefix('orang-tua')->name('parent.')->group(function () {
    Route::get('/dashboard', [RegistrationController::class, 'dashboard'])->name('dashboard');
    Route::get('/formulir/{step?}', [RegistrationController::class, 'wizard'])->whereNumber('step')->name('registration.wizard');
    Route::post('/formulir/{step}', [RegistrationController::class, 'saveStep'])->whereNumber('step')->name('registration.save');
    Route::post('/formulir/kirim', [RegistrationController::class, 'submit'])->name('registration.submit');
    Route::post('/seragam', [RegistrationController::class, 'updateUniform'])->name('uniform.update');
    Route::post('/pembayaran/formulir', [PaymentController::class, 'payForm'])->name('payment.form');
    Route::post('/pembayaran/daftar-ulang', [PaymentController::class, 'payReRegistration'])->name('payment.reregistration');
    Route::get('/pembayaran/hasil', [PaymentController::class, 'finish'])->name('payment.finish');
});

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/laporan/export', [AdminDashboardController::class, 'export'])->name('reports.export');
    Route::get('/laporan/cetak', [AdminDashboardController::class, 'printable'])->name('reports.print');
    Route::get('/gelombang', [BatchController::class, 'index'])->name('batches.index');
    Route::post('/gelombang', [BatchController::class, 'store'])->name('batches.store');
    Route::put('/gelombang/{batch}', [BatchController::class, 'update'])->name('batches.update');
    Route::delete('/gelombang/{batch}', [BatchController::class, 'destroy'])->name('batches.destroy');
    Route::get('/verifikasi', [VerificationController::class, 'index'])->name('verifications.index');
    Route::get('/verifikasi/{registration}', [VerificationController::class, 'show'])->name('verifications.show');
    Route::put('/verifikasi/{registration}', [VerificationController::class, 'update'])->name('verifications.update');
    Route::put('/verifikasi/{registration}/pengumuman-masuk', [VerificationController::class, 'announceEntryDate'])->name('verifications.announce-entry-date');
    Route::get('/verifikasi/{registration}/dokumen/{document}', [VerificationController::class, 'document'])->name('verifications.document');
});

Route::get('/cek-vercel', function () {
    return 'Laravel Jalan di Vercel! PHP Version: ' . phpversion();
});