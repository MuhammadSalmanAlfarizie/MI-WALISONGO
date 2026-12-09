
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

// Controller Admin
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\SiswaKelasController;
use App\Http\Controllers\Admin\JadwalPelajaranController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\AkunController;

// Controller Siswa
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\AkademikController;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if (auth()->check()) {

        if (auth()->user()->role === 'admin') {

            return redirect()->route('admin.dashboard');

        }

        if (auth()->user()->role === 'siswa') {

            return redirect()->route('siswa.dashboard');

        }

        abort(403);

    }

    return redirect()->route('login');

})->name('home');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login'
    ])->middleware('throttle:5,1')
      ->name('login.process');

    Route::get('/register', [
        AuthController::class,
        'showRegister'
    ])->name('register');

    Route::post('/register', [
        AuthController::class,
        'register'
    ])->middleware('throttle:5,1')
      ->name('register.process');

});

Route::post('/logout', [
    AuthController::class,
    'logout'
])->middleware('auth')
  ->name('logout');

/*
|--------------------------------------------------------------------------
| Profil Pengguna
|--------------------------------------------------------------------------
*/

Route::prefix('profile')
    ->name('profile.')
    ->middleware('auth')
    ->group(function () {

        Route::get('/', [
            ProfileController::class,
            'index'
        ])->name('index');

        Route::get('/edit', [
            ProfileController::class,
            'edit'
        ])->name('edit');

        Route::put('/', [
            ProfileController::class,
            'update'
        ])->middleware('throttle:10,1')
          ->name('update');

        Route::get('/password', [
            ProfileController::class,
            'editPassword'
        ])->name('password.edit');

        Route::put('/password', [
            ProfileController::class,
            'updatePassword'
        ])->middleware('throttle:5,1')
          ->name('password.update');

        Route::get('/foto', [
            ProfileController::class,
            'foto'
        ])->name('foto');

    });

/*
|--------------------------------------------------------------------------
| Routing Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // Dashboard Admin Dinamis
        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ])->name('dashboard');

        // CRUD Data Guru
        Route::resource(
            'guru',
            GuruController::class
        )->parameters([
            'guru' => 'guru'
        ]);

        // Foto Pribadi Siswa
        Route::get('/siswa/{siswa}/foto', [
            SiswaController::class,
            'foto'
        ])->name('siswa.foto');

        // CRUD Data Siswa
        Route::resource(
            'siswa',
            SiswaController::class
        )->parameters([
            'siswa' => 'siswa'
        ]);

        // CRUD Tahun Ajaran
        Route::resource(
            'tahun-ajaran',
            TahunAjaranController::class
        )->parameters([
            'tahun-ajaran' => 'tahunAjaran'
        ])->names('tahun_ajaran');

        // CRUD Data Kelas
        Route::resource(
            'kelas',
            KelasController::class
        )->parameters([
            'kelas' => 'kelas'
        ]);

        // CRUD Mata Pelajaran
        Route::resource(
            'mata-pelajaran',
            MataPelajaranController::class
        )->parameters([
            'mata-pelajaran' => 'mataPelajaran'
        ])->names('mata_pelajaran');

        // CRUD Penempatan Siswa
        Route::resource(
            'penempatan-siswa',
            SiswaKelasController::class
        )->parameters([
            'penempatan-siswa' => 'siswaKelas'
        ])->names('siswa_kelas');

        // CRUD Jadwal Pelajaran
        Route::resource(
            'jadwal-pelajaran',
            JadwalPelajaranController::class
        )->parameters([
            'jadwal-pelajaran' => 'jadwalPelajaran'
        ])->names('jadwal_pelajaran');

        // CRUD Pengumuman
        Route::resource(
            'pengumuman',
            PengumumanController::class
        )->parameters([
            'pengumuman' => 'pengumuman'
        ]);

        // Manajemen Akun
        Route::resource(
            'akun',
            AkunController::class
        )->parameters([
            'akun' => 'akun'
        ]);

    });

/*
|--------------------------------------------------------------------------
| Routing Siswa
|--------------------------------------------------------------------------
*/

Route::prefix('siswa')
    ->name('siswa.')
    ->middleware(['auth', 'role:siswa'])
    ->group(function () {

        // Dashboard Siswa Dinamis
        Route::get('/dashboard', [
            SiswaDashboardController::class,
            'index'
        ])->name('dashboard');

        // Data Diri Siswa
        Route::get('/data-diri', [
            AkademikController::class,
            'dataDiri'
        ])->name('data_diri');

        // Kelas Saya
        Route::get('/kelas', [
            AkademikController::class,
            'kelas'
        ])->name('kelas');

        // Jadwal Pelajaran
        Route::get('/jadwal-pelajaran', [
            AkademikController::class,
            'jadwal'
        ])->name('jadwal');

        // Mata Pelajaran
        Route::get('/mata-pelajaran', [
            AkademikController::class,
            'mataPelajaran'
        ])->name('mata_pelajaran');

        // Guru Pengajar
        Route::get('/guru-pengajar', [
            AkademikController::class,
            'guru'
        ])->name('guru');

        // Riwayat Kelas
        Route::get('/riwayat-kelas', [
            AkademikController::class,
            'riwayatKelas'
        ])->name('riwayat_kelas');

        // Daftar Pengumuman
        Route::get('/pengumuman', [
            AkademikController::class,
            'pengumuman'
        ])->name('pengumuman.index');

        // Detail Pengumuman
        Route::get('/pengumuman/{id}', [
            AkademikController::class,
            'detailPengumuman'
        ])->whereNumber('id')
          ->name('pengumuman.show');

        // Profil Sekolah
        Route::get('/profil-sekolah', [
            AkademikController::class,
            'profilSekolah'
        ])->name('profil_sekolah');

        // Foto Pribadi Siswa
        Route::get('/foto', [
            AkademikController::class,
            'foto'
        ])->name('foto');

    });
