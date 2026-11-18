<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Dokter\DashboardController as DokterDashboardController;
use App\Http\Controllers\Dokter\LaporanController;
use App\Http\Controllers\Dokter\RiwayatPasienController;
use App\Http\Controllers\Petugas\AntrianController;
use App\Http\Controllers\Petugas\ObatController;
use App\Http\Controllers\Petugas\PasienController;
use App\Http\Controllers\Petugas\PenyerahanObatController;
use App\Http\Controllers\Petugas\StokMasukController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\PasswordController;

Route::get('/', function () {
    if (auth()->check()) {
        // Jika sudah login, arahkan ke dashboard sesuai role
        return match (auth()->user()->role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'dokter'  => redirect()->route('dokter.dashboard'),
            default   => redirect()->route('login'),
        };
    }
    // Jika belum login, arahkan ke halaman login
    return redirect()->route('login');
});
// Rute Login
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [StaffController::class, 'index'])->name('dashboard');
    
    // Tambah Akun
    Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    
    // Aksi Baru: Ubah, Reset, Nonaktifkan
    Route::get('/staff/{user}/edit', [StaffController::class, 'edit'])->name('staff.edit');
    Route::put('/staff/{user}', [StaffController::class, 'update'])->name('staff.update');
    Route::post('/staff/{user}/reset-password', [StaffController::class, 'resetPassword'])->name('staff.reset');
    Route::post('/staff/{user}/deactivate', [StaffController::class, 'deactivate'])->name('staff.deactivate');
});

Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [PasienController::class, 'index'])->name('dashboard');

    //management pasien
    Route::get('/pasien/create', [PasienController::class, 'create'])->name('pasien.create');
    Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
    Route::get('/pasien/{pasien}/edit', [PasienController::class, 'edit'])->name('pasien.edit');
    Route::put('/pasien/{pasien}', [PasienController::class, 'update'])->name('pasien.update'); 

    //aksi akun pasien (APK)
    Route::post('/pasien/{pasien}/buat-akun', [PasienController::class, 'buatAkun'])->name('pasien.buat-akun');
    Route::post('/pasien/{pasien}/reset-password', [PasienController::class, 'resetPassword'])->name('pasien.reset-password');

    // Manajemen Antrian
    Route::get('/antrian', [AntrianController::class, 'index'])->name('antrian.index');
    Route::post('/antrian', [AntrianController::class, 'store'])->name('antrian.store');
    Route::post('/antrian/{antrian}/batal', [AntrianController::class, 'batal'])->name('antrian.batal');

    //stok masuk obat
    Route::get('/stok-masuk', [StokMasukController::class, 'index'])->name('stok-masuk.index');
    Route::post('/stok-masuk', [StokMasukController::class, 'store'])->name('stok-masuk.store');

    // Rute Stok Obat
    Route::get('/stok-obat', [ObatController::class, 'stok'])->name('obat.stok');

    // Manajemen Penyerahan Obat
    Route::get('/penyerahan', [PenyerahanObatController::class, 'index'])->name('penyerahan.index');
    Route::get('/penyerahan/{antrian}', [PenyerahanObatController::class, 'show'])->name('penyerahan.show');
    Route::post('/penyerahan/{antrian}', [PenyerahanObatController::class, 'store'])->name('penyerahan.store');
    Route::get('/struk/{antrian}', [PenyerahanObatController::class, 'struk'])->name('penyerahan.struk');
    // Manajemen Harga Obat
    Route::get('/harga-obat', [ObatController::class, 'index'])->name('obat.index');
    Route::post('/harga-obat/sync', [ObatController::class, 'sync'])->name('obat.sync');
    Route::post('/harga-obat/{obat}', [ObatController::class, 'update'])->name('obat.update');

});

Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->name('dokter.')->group(function () {
    Route::get('/dashboard', [DokterDashboardController::class, 'index'])->name('dashboard');
    Route::post('/antrian/{antrian}/mulai-periksa', [DokterDashboardController::class, 'mulaiPeriksa'])->name('antrian.mulai-periksa');
    Route::get('/antrian/{antrian}/pemeriksaan', [DokterDashboardController::class, 'pemeriksaan'])->name('pemeriksaan.show');
    Route::post('/antrian/{antrian}/pemeriksaan', [DokterDashboardController::class, 'simpanPemeriksaan'])->name('pemeriksaan.store');

    // Rute Riwayat Pasien
    Route::get('/riwayat', [RiwayatPasienController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{pasien}', [RiwayatPasienController::class, 'show'])->name('riwayat.show');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/ganti-password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/ganti-password', [PasswordController::class, 'update'])->name('password.update');
});