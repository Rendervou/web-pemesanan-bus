<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusController;

/**
 * Routes untuk Sistem Pemesanan Tiket Bus AKAP
 * Bogor - Bandung
 * 
 * @author Your Name
 * @version 1.0
 */

// Halaman Utama
Route::get('/', [BusController::class, 'index'])->name('bus.home');

// Menu Kelas Bus
Route::get('/kelas-bus', [BusController::class, 'kelasBus'])->name('bus.kelas');

// Menu Daftar Harga
Route::get('/daftar-harga', [BusController::class, 'harga'])->name('bus.harga');

// Menu Pesan Tiket
Route::get('/pesan-tiket', [BusController::class, 'pesanTiket'])->name('bus.pesan');
Route::post('/pesan-tiket', [BusController::class, 'store'])->name('bus.store');

// Konfirmasi Pemesanan
Route::get('/konfirmasi-pemesanan/{id}', [BusController::class, 'konfirmasi'])->name('bus.konfirmasi');

// Daftar Pemesanan
Route::get('/daftar-pemesanan', [BusController::class, 'daftarPemesanan'])->name('bus.daftar');