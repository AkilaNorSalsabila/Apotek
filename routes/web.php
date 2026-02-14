<?php

use Illuminate\Support\Facades\Route;
use App\Models\Obat;
use App\Models\Supplier;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Pembelian;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PembelianController;

// ==========================================
// 1. ROUTE DASHBOARD
// ==========================================
Route::get('/', function () {
    return view('dashboard', [
        'total_obat'      => Obat::count(),
        'stok_kritis'     => Obat::where('stok', '<', 10)->count(),
        'total_supplier'  => Supplier::count(),
        'total_transaksi' => Penjualan::count(),
        // Data untuk Grafik
        'chart_tablet'    => Obat::where('jenis', 'Tablet')->count(),
        'chart_sirup'     => Obat::where('jenis', 'Sirup')->count(),
        'chart_kapsul'    => Obat::where('jenis', 'Kapsul')->count(),
        'chart_lainnya'   => Obat::whereNotIn('jenis', ['Tablet', 'Sirup', 'Kapsul'])->count(),
    ]);
})->name('dashboard');

// ==========================================
// 2. DATA MASTER (Obat, Supplier, Pelanggan)
// ==========================================

// --- OBAT ---
Route::get('obat/cetak', [ObatController::class, 'cetakPDF'])->name('obat.cetak');
Route::resource('obat', ObatController::class)->parameters(['obat' => 'kd_obat']);

// --- SUPPLIER ---
Route::get('supplier/cetak', [SupplierController::class, 'cetakPDF'])->name('supplier.cetak');
Route::resource('supplier', SupplierController::class)->parameters(['supplier' => 'kd_supplier']);

// --- PELANGGAN ---
Route::get('pelanggan/cetak', [PelangganController::class, 'cetakPDF'])->name('pelanggan.cetak');
Route::resource('pelanggan', PelangganController::class);

// ==========================================
// 3. TRANSAKSI (Penjualan & Pembelian)
// ==========================================

// --- PENJUALAN ---
Route::get('penjualan/cetak/{nota}', [PenjualanController::class, 'cetakNota'])->name('penjualan.cetak');
Route::resource('penjualan', PenjualanController::class);

// --- PEMBELIAN (RESTOCK) ---
// Route cetak pembukuan harus di atas resource agar tidak terbaca sebagai parameter {id}
Route::get('pembelian/laporan', [PembelianController::class, 'cetakLaporan'])->name('pembelian.laporan');
Route::get('pembelian/cetak/{nota}', [PembelianController::class, 'cetakPDF'])->name('pembelian.cetak');
Route::resource('pembelian', PembelianController::class);