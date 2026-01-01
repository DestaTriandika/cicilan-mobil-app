<?php

use App\Http\Controllers\CetakController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\TransaksiController;
use App\Models\Kredit;
use App\Models\PaketKredit;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/', [AuthController::class, 'index'])->name('form.login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


//MasterData
Route::resource('kelola-mobil', MobilController::class);
Route::resource('kelola-pembeli', PembeliController::class);
Route::resource('kelola-paket', PaketController::class);
Route::resource('kelola-petugas', PetugasController::class);
Route::post('/petugas/{id}/password', [PetugasController::class, 'password'])->name('petugas.password');


//Transaksi
// Transaksi Kredit
Route::get('transaksi-kredit', [TransaksiController::class, 'indexKredit'])->name('kredit.index');
Route::post('transaksi-kredit', [TransaksiController::class, 'storeKredit'])->name('kredit.store');
Route::put('transaksi-kredit/{id}', [TransaksiController::class, 'updateKredit'])->name('kredit.update');
Route::delete('transaksi-kredit/{id}', [TransaksiController::class, 'destroyKredit'])->name('kredit.destroy');

// Transaksi Bayar Cicilan
Route::get('kelola-kredit/{id}', [TransaksiController::class, 'index'])->name('trans.index');
Route::post('kelola-kredit', [TransaksiController::class, 'store'])->name('trans.store');
Route::put('kelola-kredit/{id}', [TransaksiController::class, 'update'])->name('trans.update');
Route::delete('kelola-kredit/{id}', [TransaksiController::class, 'destroy'])->name('trans.destroy');

// Transaksi Bayar Cash
Route::get('transaksi-cash', [TransaksiController::class, 'bayarCash'])->name('cash.index');
Route::post('transaksi-cash', [TransaksiController::class, 'storeCash'])->name('cash.store');
Route::put('transaksi-cash/{id}', [TransaksiController::class, 'updateCash'])->name('cash.update');
Route::delete('transaksi-cash/{id}', [TransaksiController::class, 'destroyCash'])->name('cash.destroy');


//Riwayat
//Riwayat Pembayaran
Route::get('riwayat', [RiwayatController::class, 'index'])->name('riwayat.pembayaran');


//Detail
Route::get('detail/{id}',[DetailController::class, 'index'])->name('detail.index');
Route::get('detail/{id}/cetak', [DetailController::class, 'cetak'])->name('detail.cetak');

Route::put('detail/update/{id}', [DetailController::class, 'updatePembeli'])->name('detail.updatePembeli');
Route::delete('detail/delete/{id}', [DetailController::class, 'deletePembeli'])->name('detail.deletePembeli');

//Cetak
Route::get('/kredit/cetak', [TransaksiController::class, 'cetakKredit'])->name('kredit.cetak');
Route::get('/cash/cetak', [TransaksiController::class, 'cetakCash'])->name('cash.cetak');
Route::get('/riwayat/cetak', [RiwayatController::class, 'cetakRiwayat'])->name('riwayat.cetak');
Route::get('/cash/invoice/{id}', [CetakController::class, 'invoice'])->name('cash.invoice');
Route::get('/kredit/{id}/akta', [CetakController::class, 'cetakAkta'])->name('kredit.akta');
Route::get('/kredit/{kode}/invoice', [CetakController::class, 'invoiceKredit'])
    ->name('kredit.invoice');
Route::get('/invoice/cicilan/{kode_cicilan}', [CetakController::class, 'invoiceBayarKredit'])
    ->name('invoice.cicilan');






