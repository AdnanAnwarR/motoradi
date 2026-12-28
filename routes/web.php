<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TransactionController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Redirect root sesuai peran
Route::get('/', function () {
    $user = Auth::user();

    if (! $user instanceof User) {
        return redirect()->route('login');
    }

    return $user->canManage()
        ? redirect()->route('dashboard')
        : redirect()->route('motors.index');
});

// Guest / Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated (Semua peran: pemilik, admin, sales)
Route::middleware('auth')->group(function () {
    // Katalog & Detail Unit
    Route::get('/katalog', [MotorController::class, 'index'])->name('motors.index');
    Route::post('/katalog/{motor}/booking', [MotorController::class, 'book'])->name('motors.book');

    // Pemilik & Admin
    Route::middleware('role:pemilik,admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD Unit Motor
        Route::get('/katalog/tambah', [MotorController::class, 'create'])->name('motors.create');
        Route::post('/katalog', [MotorController::class, 'store'])->name('motors.store');
        Route::get('/katalog/{motor}/ubah', [MotorController::class, 'edit'])->name('motors.edit');
        Route::put('/katalog/{motor}', [MotorController::class, 'update'])->name('motors.update');
        Route::delete('/katalog/{motor}', [MotorController::class, 'destroy'])->name('motors.destroy');
        Route::post('/katalog/{motor}/batal-booking', [MotorController::class, 'cancelBooking'])->name('motors.cancel-booking');

        // Transaksi
        Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transaksi/tambah', [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transaksi', [TransactionController::class, 'store'])->name('transactions.store');
        Route::get('/transaksi/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
        Route::get('/transaksi/{transaction}/cetak', [TransactionController::class, 'print'])->name('transactions.print');

        // Laporan
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/ekspor', [ReportController::class, 'export'])->name('reports.export');

        // Log Aktivitas
        Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])->name('logs.index');
    });

    // Detail unit (letakkan setelah /katalog/tambah agar tidak bertabrakan)
    Route::get('/katalog/{motor}', [MotorController::class, 'show'])->name('motors.show');

    // Admin / Pemilik
    Route::middleware('role:pemilik,admin')->group(function () {
        Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/pengaturan', [SettingController::class, 'updateGeneral'])->name('settings.update');
        Route::post('/pengaturan/pengguna', [SettingController::class, 'storeUser'])->name('settings.users.store');
        Route::patch('/pengaturan/pengguna/{user}/toggle', [SettingController::class, 'toggleUser'])->name('settings.users.toggle');
        Route::patch('/pengaturan/pengguna/{user}/password', [SettingController::class, 'resetPassword'])->name('settings.users.password');
    });
});
