<?php

use App\Http\Controllers\Admin\BeritaAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriAdminController;
use App\Http\Controllers\Admin\LayananDesaAdminController;
use App\Http\Controllers\Admin\ProfilDesaAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LayananDesaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LayananDesaController::class, 'beranda'])->name('beranda');
Route::get('/profil', [LayananDesaController::class, 'profil'])->name('profil');
Route::get('/layanan', [LayananDesaController::class, 'index'])->name('layanan.index');
Route::get('/layanan/{id}', [LayananDesaController::class, 'show'])->name('layanan.show');
Route::get('/berita', [LayananDesaController::class, 'berita'])->name('berita');
Route::get('/galeri', [LayananDesaController::class, 'galeri'])->name('galeri');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('admin.auth');

Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/layanan/export-pdf', [LayananDesaAdminController::class, 'exportPdf'])->name('layanan.export-pdf');
    Route::get('/layanan/{layanan}/export-pdf', [LayananDesaAdminController::class, 'exportSinglePdf'])->name('layanan.export-single-pdf');
    Route::resource('layanan', LayananDesaAdminController::class)->except(['show']);
    Route::resource('berita', BeritaAdminController::class)->except(['show']);
    Route::resource('profil', ProfilDesaAdminController::class)->except(['show']);
    Route::resource('galeri', GaleriAdminController::class)->except(['show']);
});