<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

// --- Imports lainnya tidak ditampilkan di sini ---

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Group route untuk Kategori (misalnya, di dalam middleware 'auth')
Route::middleware(['auth'])->group(function () {
    Route::resource('kategori', KategoriController::class);
});


// Group route untuk Transaksi (misalnya, di dalam middleware 'auth')
Route::middleware(['auth'])->group(function () {
    Route::resource('kategori', KategoriController::class); // Sudah ada
    Route::resource('transaksi', TransaksiController::class); // Tambahkan ini
});

// routes/web.php

// Pastikan Anda menggunakan nama 'dashboard' untuk rute utama
Route::middleware(['auth'])->group(function () {
    // Menetapkan rute utama (root /) ke DashboardController@index
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // (Opsional) Jika Anda ingin rute yang jelas /dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ... rute resource lainnya
    // Route::resource('kategori', KategoriController::class);
    // Route::resource('transaksi', TransaksiController::class);

    // Pastikan rute ini berada di dalam grup middleware 'auth'
Route::middleware(['auth'])->group(function () {
    // ... (rute dashboard dan transaksi)

    // Rute Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

});


