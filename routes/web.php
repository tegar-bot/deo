<?php

use App\Http\Controllers\AlatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\LaporanController;

Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])
    ->middleware(['auth','role:admin'])
    ->name('log.aktivitas');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'tampil_login'])->name('login');
Route::post('/login/submit', [AuthController::class, 'submit_login']);

Route::middleware(['auth'])->group(function(){

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // HALAMAN ROLE
    Route::middleware('role:admin')->get('/admin', function () {
        return view('dashboard.admin');
    })->name('admin');

    Route::middleware('role:pengguna')->get('/pengguna', function () {
        return view('dashboard.pengguna');
    })->name('pengguna');

    Route::middleware('role:peminjam')->get('/peminjam', function () {
        return view('dashboard.peminjam');
    })->name('peminjam');


    // ADMIN ONLY
    Route::middleware('role:admin')->resource('users', UserController::class);

    // ADMIN & PENGGUNA
    Route::middleware('role:admin,peminjam')->group(function () {
        Route::resource('kategori', KategoriController::class);
        Route::resource('alat', AlatController::class);
    });

    // SEMUA LOGIN
    Route::resource('peminjaman', PeminjamanController::class)
        ->except(['show','edit','destroy']);
        
        Route::put('/peminjaman/{peminjaman}/approve', 
    [PeminjamanController::class, 'approve']
)->name('peminjaman.approve');

// Halaman laporan
Route::get('/laporan', [App\Http\Controllers\LaporanController::class, 'index'])
    ->name('laporan.index')
    ->middleware('auth');

    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');

// Route untuk cetak PDF
Route::get('laporan/cetak-pdf', [LaporanController::class, 'cetakPdf'])
    ->name('laporan.cetakPdf');
});