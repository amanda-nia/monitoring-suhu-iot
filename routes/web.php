<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Jalur Masuk Utama (Halaman Login)
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman-halaman yang Dikunci (Harus Berhasil Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/peta', [DashboardController::class, 'peta'])->name('peta');
    Route::get('/logs', [DashboardController::class, 'logs'])->name('logs');
    Route::get('/laporan', [DashboardController::class, 'laporan'])->name('laporan');
    Route::get('/laporan/pdf', [DashboardController::class, 'eksporPdf'])->name('laporan.pdf');
    Route::get('/profil', [DashboardController::class, 'profil'])->name('profil');

    // =========================================================================
    // WAJIB ADA DI SINI: Menyediakan Endpoint GET untuk dibaca oleh fetch() Blade
    // =========================================================================
    Route::get('/api/suhu', [DashboardController::class, 'apiSuhu'])->name('api.suhu');
});

// Rute khusus untuk menerima kiriman data dari ESP32 (Tanpa Proteksi CSRF)
Route::post('/api/kirim-data-iot', [DashboardController::class, 'kirimDataIot'])
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);


// Jalur rute untuk menerima klik tombol ON/OFF dari dashboard
Route::post('/api/pompa/kontrol', [DashboardController::class, 'kontrolPompa']);