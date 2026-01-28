<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\KartuKeluargaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\StatistikController;
use App\Http\Controllers\StatusPendudukController;
use App\Http\Controllers\ValidasiDataController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing_page.index');
});

Route::middleware(['auth'])->group(function () {
    // dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // penduduk
    Route::get('/admin/penduduk', [PendudukController::class, 'index'])->name('penduduk.index');

    // export pdf
    Route::get('/admin/penduduk/export-pdf', [PendudukController::class, 'exportPdf'])
        ->name('penduduk.export.pdf');

    // export excel
    Route::get('/admin/penduduk/export-excel', [PendudukController::class, 'exportExcel'])
        ->name('penduduk.export.excel');

    // import excel or csv
    Route::get('/admin/import', [ImportController::class, 'index'])
        ->name('import.index');
    Route::post('/admin/import/process', [ImportController::class, 'process'])->name('import.process');


    // penduduk CRUD
    Route::post('/admin/penduduk/store', [PendudukController::class, 'store_penduduk'])->name('penduduk.store');
    Route::put('/admin/penduduk/update/{id}', [PendudukController::class, 'update_penduduk'])->name('penduduk.update');
    Route::delete('admin/penduduk/delete/{id}', [PendudukController::class, 'destroy_penduduk'])->name('penduduk.destroy');

    // validasi otomatis berdasarkan no kk
    Route::get('/admin/penduduk/by-kk/{no_kk}', [PendudukController::class, 'getByKK']);

    // kartu keluarga
    Route::get('/admin/kk', [KartuKeluargaController::class, 'index'])->name('kk.index');

    // KK CRUD
    Route::post('/admin/kk/store', [KartuKeluargaController::class, 'store_kk'])->name('kk.store');
    Route::put('/admin/kk/update/{id}', [KartuKeluargaController::class, 'update_kk'])->name('kk.update');
    Route::delete('admin/kk/delete/{id}', [KartuKeluargaController::class, 'destroy_kk'])->name('kk.destroy');

    // wilayah
    Route::get('/admin/wilayah', [WilayahController::class, 'index'])->name('wilayah.index');

    // kelurahan CRUD (wilayah)
    Route::post('/admin/wilayah/kelurahan/store', [WilayahController::class, 'store_kelurahan'])->name('wilayah.kelurahan.store');
    Route::put('/admin/wilayah/kelurahan/update/{id}', [WilayahController::class, 'update_kelurahan'])->name('wilayah.kelurahan.update');
    Route::delete('/admin/wilayah/kelurahan/delete/{id}', [WilayahController::class, 'destroy_kelurahan'])->name('wilayah.kelurahan.destroy');

    // kecamatan CRUD (wilayah)
    Route::put('/admin/wilayah/kecamatan/update/{id}', [WilayahController::class, 'update_kecamatan'])->name('wilayah.kecamatan.update');
    Route::delete('/admin/wilayah/kecamatan/delete/{id}', [WilayahController::class, 'destroy_kecamatan'])->name('wilayah.kecamatan.destroy');

    // status
    Route::get('/admin/status', [StatusPendudukController::class, 'index'])->name('status.index');
    Route::put('/admin/status/update/{id}', [StatusPendudukController::class, 'update_status'])->name('status.update');

    // validasi
    Route::get('/admin/validasi', [ValidasiDataController::class, 'index'])->name('validasi.index');

    // statistik
    Route::get('/admin/statistik/penduduk', [StatistikController::class, 'penduduk'])->name('statistik.penduduk');
    Route::get('/admin/statistik/dinamika', [StatistikController::class, 'dinamikaPenduduk'])->name('statistik.dinamika');

    // validasi diterima atau ditolak
    Route::post('/admin/validasi/{id}/status', [ValidasiDataController::class, 'updateStatus'])
        ->name('validasi.updateStatus');
});

// login auth
Route::get('/login', [LoginController::class, 'index'])->name('login.index');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');