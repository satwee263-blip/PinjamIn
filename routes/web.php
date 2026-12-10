<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - PinjamIn
|--------------------------------------------------------------------------
*/

// Halaman Utama: Redirect berdasarkan status autentikasi
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('student.dashboard');
    }

    return redirect()->route('login');
})->name('home');

// Autentikasi Pengguna (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

// Logout (Auth umum)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==========================================
// AREA SISWA (Role: Siswa)
// ==========================================
Route::middleware(['auth', 'isSiswa'])->prefix('siswa')->name('student.')->group(function () {
    // Dashboard Siswa
    Route::get('/dashboard', [DashboardController::class, 'studentDashboard'])->name('dashboard');

    // Katalog & Detail Barang
    Route::get('/katalog', [ItemController::class, 'catalog'])->name('items.index');
    Route::get('/katalog/{id}', [ItemController::class, 'show'])->name('items.show');

    // Pengajuan Peminjaman
    Route::get('/pinjam', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/pinjam', [LoanController::class, 'store'])->name('loans.store');

    // Riwayat & Detail Peminjaman
    Route::get('/riwayat', [LoanController::class, 'studentHistory'])->name('loans.history');
    Route::get('/pinjaman/{id}', [LoanController::class, 'studentShow'])->name('loans.show');

    // Profil Siswa
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// ==========================================
// AREA ADMINISTRATOR (Role: Admin)
// ==========================================
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

    // Manajemen Kategori
    Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Manajemen Barang
    Route::get('/barang', [ItemController::class, 'adminIndex'])->name('items.index');
    Route::get('/barang/export/excel', [ItemController::class, 'adminExportExcel'])->name('items.export');
    Route::get('/barang/tambah', [ItemController::class, 'adminCreate'])->name('items.create');
    Route::post('/barang', [ItemController::class, 'adminStore'])->name('items.store');
    Route::get('/barang/{id}', [ItemController::class, 'adminShow'])->name('items.show');
    Route::get('/barang/{id}/edit', [ItemController::class, 'adminEdit'])->name('items.edit');
    Route::put('/barang/{id}', [ItemController::class, 'adminUpdate'])->name('items.update');
    Route::delete('/barang/{id}', [ItemController::class, 'adminDestroy'])->name('items.destroy');

    // Manajemen Pengguna (Siswa & Admin)
    Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
    Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
    Route::put('/pengguna/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/pengguna/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // Manajemen Pengajuan Peminjaman
    Route::get('/peminjaman', [LoanController::class, 'adminIndex'])->name('loans.index');
    Route::get('/peminjaman/export/excel', [LoanController::class, 'adminExportExcel'])->name('loans.export');
    Route::get('/peminjaman/{id}', [LoanController::class, 'adminShow'])->name('loans.show');
    Route::post('/peminjaman/{id}/approve', [LoanController::class, 'approve'])->name('loans.approve');
    Route::post('/peminjaman/{id}/reject', [LoanController::class, 'reject'])->name('loans.reject');

    // Manajemen Pengembalian
    Route::get('/pengembalian', [ReturnController::class, 'index'])->name('returns.index');
    Route::get('/pengembalian/proses/{id}', [ReturnController::class, 'create'])->name('returns.create');
    Route::post('/pengembalian/proses/{id}', [ReturnController::class, 'store'])->name('returns.store');
    Route::get('/pengembalian/{id}', [ReturnController::class, 'show'])->name('returns.show');

    // Laporan & Rekapitulasi
    Route::get('/laporan', [LoanController::class, 'adminReport'])->name('reports.index');

    // Profil Admin
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});
