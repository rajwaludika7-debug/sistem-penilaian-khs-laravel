<?php

use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dosen\PenilaianController;
use App\Http\Controllers\Mahasiswa\KhsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Role: Administrator
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [MasterDataController::class, 'dashboard'])->name('dashboard');

        Route::get('/dosen', [MasterDataController::class, 'indexDosen'])->name('dosen.index');
        Route::post('/dosen', [MasterDataController::class, 'storeDosen'])->name('dosen.store');
        Route::delete('/dosen/{dosen}', [MasterDataController::class, 'destroyDosen'])->name('dosen.destroy');

        Route::get('/mahasiswa', [MasterDataController::class, 'indexMahasiswa'])->name('mahasiswa.index');
        Route::post('/mahasiswa', [MasterDataController::class, 'storeMahasiswa'])->name('mahasiswa.store');
        Route::delete('/mahasiswa/{mahasiswa}', [MasterDataController::class, 'destroyMahasiswa'])->name('mahasiswa.destroy');

        Route::get('/mata-kuliah', [MasterDataController::class, 'indexMataKuliah'])->name('matakuliah.index');
        Route::post('/mata-kuliah', [MasterDataController::class, 'storeMataKuliah'])->name('matakuliah.store');
        Route::delete('/mata-kuliah/{matakuliah}', [MasterDataController::class, 'destroyMataKuliah'])->name('matakuliah.destroy');

        Route::get('/kelas', [MasterDataController::class, 'indexKelas'])->name('kelas.index');
        Route::post('/kelas', [MasterDataController::class, 'storeKelas'])->name('kelas.store');
        Route::delete('/kelas/{kelas}', [MasterDataController::class, 'destroyKelas'])->name('kelas.destroy');
    });

// Role: Dosen
Route::middleware(['auth', 'role:dosen'])
    ->prefix('dosen')
    ->name('dosen.')
    ->group(function () {
        Route::get('/dashboard', fn () => view('dosen.dashboard'))->name('dashboard');
        Route::get('/nilai', [PenilaianController::class, 'index'])->name('nilai.index');
        Route::post('/nilai', [PenilaianController::class, 'store'])->name('nilai.store');
    });

// Role: Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', fn () => view('mahasiswa.dashboard'))->name('dashboard');
        Route::get('/khs', [KhsController::class, 'index'])->name('khs.index');
    });