<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// 1. Menampilkan daftar pengguna
Route::get('/users/index', [UserController::class, 'index'])->name('users.index');

// 2. Menampilkan form tambah pengguna
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');

// 3. Menyimpan pengguna baru
Route::post('/users/index', [UserController::class, 'store'])->name('users.store');

// 4. Menampilkan form edit pengguna
Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');

// 5. Menyimpan perubahan pengguna
Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');

// 6. Menghapus pengguna
Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
