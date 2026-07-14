<?php

use App\Http\Controllers\AlatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

// 1. Endpoint tanpa login (Bebas diakses siapapun)
Route::post('/register', [AuthController::class, 'register']); // Buat akun baru
Route::post('/login', [AuthController::class, 'login']);       // Masuk & minta token

// 2. Endpoint khusus untuk user yang SUDAH LOGIN (Pake Token Sanctum)
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']); 

    // Kelompok hak akses: ADMIN dan SISWA
    Route::middleware('role:admin,siswa')->group(function () {
        Route::get('/alats', [AlatController::class, 'index']);       // Lihat daftar alat
        Route::get('/alats/{alat}', [AlatController::class, 'show']); // Lihat 1 alat detail
    });

    // Kelompok hak akses: KHUSUS ADMIN dan PETUGAS
    Route::middleware('role:admin,petugas')->group(function () {
        Route::apiResource('/kategoris', KategoriController::class); // Kelola Kategori (CRUD)
        Route::apiResource('/alats', AlatController::class);         // Kelola Alat (Tambah/Ubah/Hapus)
    });

    Route::middleware('role:admin,petugas,siswa')->group(function () {
        Route::get('/peminjaman', [PeminjamanController::class,'index']);
        Route::get('/peminjaman{peminjaman}', [PeminjamanController::class,'show']);
        
    });
    Route::middleware('role:admin,petugas')->group(function () {
        Route::post('/peminjaman', [PeminjamanController::class,'store']);
        Route::put('/peminjaman{peminjaman}', [PeminjamanController::class,'update']);
        Route::delete('/peminjaman{peminjaman}', [PeminjamanController::class,'destroy']);
    });
});
