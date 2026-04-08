<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLER IMPORT
|--------------------------------------------------------------------------
*/

// AUTH & DASHBOARD
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// PUBLIC
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Public\ProfilSekolahController;
use App\Http\Controllers\Public\BeritaPublicController;
use App\Http\Controllers\Public\SiswaController as PublicSiswaController;

// ADMIN
use App\Http\Controllers\Admin\ProfilSekolahController as AdminProfilSekolahController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\AbsensiController;
use App\Http\Controllers\Admin\SettingController;


/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/profil-sekolah', [ProfilSekolahController::class, 'index'])
    ->name('profil.sekolah');

Route::get('/siswa', [PublicSiswaController::class, 'index'])
    ->name('siswa.publik');


/*
|--------------------------------------------------------------------------
| BERITA PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/berita', [BeritaPublicController::class, 'index'])
    ->name('berita.index');

Route::get('/berita/{slug}', [BeritaPublicController::class, 'show'])
    ->name('berita.show');


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN AREA (LOGIN + ROLE ADMIN)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Profil Sekolah (Single Edit)
        Route::get('/profil-sekolah', [AdminProfilSekolahController::class, 'edit'])
            ->name('profil-sekolah.edit');

        Route::put('/profil-sekolah', [AdminProfilSekolahController::class, 'update'])
            ->name('profil-sekolah.update');

        // Master Data
        Route::resource('siswa', SiswaController::class);
        Route::resource('guru', GuruController::class);
        Route::resource('fasilitas', FasilitasController::class);
        Route::resource('kelas', KelasController::class);
        Route::resource('absensi', AbsensiController::class);

        // Berita Admin
        Route::resource('berita', BeritaController::class);

        // Setting
        Route::post('/upload-logo', [SettingController::class, 'store'])
            ->name('logo.upload');
    });