<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/tambah-transaksi', [DashboardController::class, 'store'])->name('transaksi.store');
Route::get('/dashboard', [DashboardController::class, 'index']);
Route::post('/transaksi', [DashboardController::class, 'store'])->name('transaksi.store');
Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');