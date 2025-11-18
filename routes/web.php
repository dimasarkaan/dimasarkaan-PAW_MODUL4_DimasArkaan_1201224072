<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// CRUD Resource routes untuk users (menggabungkan semua route CRUD otomatis)
// Route ini menangani:
// 1. GET /users -> index (menampilkan daftar pengguna)
// 2. GET /users/create -> create (menampilkan form tambah pengguna)
// 3. POST /users -> store (menyimpan pengguna baru)
// 4. GET /users/{id}/edit -> edit (menampilkan form edit pengguna)
// 5. PUT/PATCH /users/{id} -> update (menyimpan perubahan pengguna)
// 6. DELETE /users/{id} -> destroy (menghapus pengguna)
Route::resource('users', UserController::class);
