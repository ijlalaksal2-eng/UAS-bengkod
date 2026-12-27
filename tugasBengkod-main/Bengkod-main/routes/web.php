<?php


use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminPoliController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Dokter\PeriksaController as DokterPeriksaController;
use App\Http\Controllers\Pasien\DaftarPoliController;
use App\Http\Controllers\Pasien\RiwayatPoliController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/pasien/login', [AuthController::class, 'showPasienLogin'])->name('pasien.login');
Route::post('/pasien/login', [AuthController::class, 'loginPasien'])->name('pasien.login.post');
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});


Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('polis', AdminPoliController::class);
    Route::get('/dokter/export/excel', [DokterController::class, 'exportExcel'])->name('dokter.export.excel');
    Route::get('/dokter/export/pdf', [DokterController::class, 'exportPdf'])->name('dokter.export.pdf');
    Route::get('/pasien/export/excel', [PasienController::class, 'exportExcel'])->name('pasien.export.excel');
    Route::get('/pasien/export/pdf', [PasienController::class, 'exportPdf'])->name('pasien.export.pdf');
    Route::get('/obat/export/excel', [ObatController::class, 'exportExcel'])->name('obat.export.excel');
    Route::get('/obat/export/pdf', [ObatController::class, 'exportPdf'])->name('obat.export.pdf');
    Route::resource('dokter', DokterController::class);
    Route::resource('pasien', PasienController::class);
    Route::resource('obat', ObatController::class);
});

Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {
    Route::get('/dashboard', function () {
        return view('dokter.dashboard');
    })->name('dokter.dashboard');
        Route::resource('jadwal-periksa', JadwalPeriksaController::class);
    Route::get('/periksa', [DokterPeriksaController::class, 'index'])->name('dokter.periksa.index');
    Route::get('/periksa/{pendaftaran}/create', [DokterPeriksaController::class, 'create'])->name('dokter.periksa.create');
    Route::post('/periksa/{pendaftaran}', [DokterPeriksaController::class, 'store'])->name('dokter.periksa.store');
});


Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function () {
    Route::get('/dashboard', function () {
        return view('pasien.dashboard');
    })->name('pasien.dashboard');
    Route::get('/daftar-poli', [DaftarPoliController::class, 'index'])->name('pasien.daftar-poli');
    Route::post('/daftar-poli', [DaftarPoliController::class, 'store'])->name('pasien.daftar-poli.store');
    Route::get('/riwayat-poli', [RiwayatPoliController::class, 'index'])->name('pasien.riwayat.index');
    Route::get('/riwayat-poli/{daftarPoli}', [RiwayatPoliController::class, 'show'])->name('pasien.riwayat.show');
});
