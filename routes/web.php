<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ConcertController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\KursiController;
use Illuminate\Support\Facades\Route;

// Customer & Public Routes
Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('/concerts/{id}', [ConcertController::class, 'show'])->name('concert.show');
Route::get('/schedules/{concert}', [ScheduleController::class, 'show'])->name('schedule.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Booking Flow
    Route::get('/pesan/{schedule}', [TransaksiController::class, 'create'])->name('pesan.create');
    Route::post('/checkout', [TransaksiController::class, 'store'])->name('checkout.store');
    Route::get('/tiket-saya', [TransaksiController::class, 'index'])->name('tiket.index');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::resource('concerts', ConcertController::class);
    Route::resource('schedules', ScheduleController::class);
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/transaksi', [AdminController::class, 'transaksi'])->name('transaksi');
    Route::post('/transaksi/{id}/status', [AdminController::class, 'updateStatus'])->name('transaksi.status');
});

require __DIR__.'/auth.php';
