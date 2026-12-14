<?php

// Daftar URL khusus aplikasi Manajemen User (Laravel + Tabler UI)

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Route untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Route yang wajib login terlebih dahulu
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman Dashboard ringkas
    Route::get('/', function () {
        $totalUsers = User::count();
        $latestUsers = User::latest()->take(5)->get();
        return view('dashboard', compact('totalUsers', 'latestUsers'));
    })->name('dashboard');

    // CRUD Manajemen User (index, store, update, destroy)
    Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
});
