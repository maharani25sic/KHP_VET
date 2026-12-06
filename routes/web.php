<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\AdminController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Route Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route User
Route::middleware('auth')->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::resource('/hewan', HewanController::class)->except(['create', 'show', 'edit']);
    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
});

// Route Admin
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/booking', [AdminController::class, 'bookingIndex'])->name('booking.index');
    Route::post('/booking/{id}/verifikasi', [AdminController::class, 'verifikasiBooking'])->name('booking.verifikasi');
    Route::get('/pasien', [AdminController::class, 'pasienIndex'])->name('pasien.index');

    Route::get('/dokter', [AdminController::class, 'dokterIndex'])->name('dokter.index');
    Route::post('/dokter', [AdminController::class, 'dokterStore'])->name('dokter.store');
    Route::put('/dokter/{id}', [AdminController::class, 'dokterUpdate'])->name('dokter.update');
    Route::patch('/dokter/{id}/toggle-status', [AdminController::class, 'dokterToggleStatus'])->name('dokter.toggle');
    Route::delete('/dokter/{id}', [AdminController::class, 'dokterDestroy'])->name('dokter.destroy');

    Route::get('/rekam-medis', [AdminController::class, 'rekamMedisIndex'])->name('rekam-medis.index');
    Route::post('/rekam-medis', [AdminController::class, 'rekamMedisStore'])->name('rekam-medis.store');
    Route::put('/rekam-medis/{id}', [AdminController::class, 'rekamMedisUpdate'])->name('rekam-medis.update');
    Route::delete('/rekam-medis/{id}', [AdminController::class, 'rekamMedisDestroy'])->name('rekam-medis.destroy');
});
