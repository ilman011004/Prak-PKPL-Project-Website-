<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\AdminsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Models\Berita;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\FotoKegiatanController;

Route::get('/', function () {
    $berita = app(BeritaController::class)->getLatestNews();
    return view('landing', compact('berita'));
});

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

Route::get('/menu', [MenuController::class, 'index'])->name('menu');

// Route landing
Route::get('/home', function () {
    $berita = app(BeritaController::class)->getLatestNews();
    return view('landing', compact('berita'));
})->name('landing');

// Program Tahfidz
Route::get('/program/tahfidz', function () {
    return view('program.tahfidz');
})->name('program.tahfidz');

// Program Supercamp
Route::get('/program/supercamp', function () {
    return view('program.supercamp');
})->name('program.supercamp');

// Program English
Route::get('/program/english', function () {
    return view('program.english');
})->name('program.english');

// Route Authentication Web
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Route Register
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Route Admin Dashboard (hanya untuk admin yang sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    
    // Route CRUD untuk Admins (web views)
    Route::get('/admins', [AdminsController::class, 'index'])->name('admins.index');
    Route::get('/admins/create', [AdminsController::class, 'create'])->name('admins.create');
    Route::post('/admins', [AdminsController::class, 'store'])->name('admins.store');
    Route::get('/admins/{id}', [AdminsController::class, 'show'])->name('admins.show');
    Route::get('/admins/{id}/edit', [AdminsController::class, 'edit'])->name('admins.edit');
    Route::put('/admins/{id}', [AdminsController::class, 'update'])->name('admins.update');
    Route::delete('/admins/{id}', [AdminsController::class, 'destroy'])->name('admins.destroy');

    // Route CRUD berita (admin only)
    Route::resource('berita', BeritaController::class)->parameters([
        'berita' => 'berita'
    ]);
});

// Route CRUD berita (public - hanya untuk melihat)
Route::get('/berita-public', [BeritaController::class, 'publicIndex'])->name('berita.public');
Route::get('/berita-public/{berita}', [BeritaController::class, 'publicShow'])->name('berita.public.show');

Route::resource('categories', CategoryController::class);
Route::resource('programs', ProgramController::class);

// Route publik (form kontak)
Route::post('/kontak/kirim', [PesanController::class, 'store'])->name('pesan.store');

Route::prefix('admin/pesan')->name('pesan.')->middleware('auth:admin')->group(function () {
    Route::get('/', [PesanController::class, 'index'])->name('index');
    Route::get('/{pesan}', [PesanController::class, 'show'])->name('show');
    Route::post('/{pesan}/reply', [PesanController::class, 'reply'])->name('reply');
    Route::delete('/{pesan}', [PesanController::class, 'destroy'])->name('destroy');
});

Route::prefix('admin/programs/{program}/fotokegiatan')->group(function () {
    Route::get('/', [FotoKegiatanController::class, 'index'])->name('fotokegiatan.index');
    Route::get('/create', [FotoKegiatanController::class, 'create'])->name('fotokegiatan.create');
    Route::post('/', [FotoKegiatanController::class, 'store'])->name('fotokegiatan.store');
    Route::get('/{foto}/edit', [FotoKegiatanController::class, 'edit'])->name('fotokegiatan.edit');
    Route::put('/{foto}', [FotoKegiatanController::class, 'update'])->name('fotokegiatan.update');
    Route::delete('/{foto}', [FotoKegiatanController::class, 'destroy'])->name('fotokegiatan.destroy');
});
