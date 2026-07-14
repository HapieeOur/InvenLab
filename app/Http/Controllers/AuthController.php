<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginAuthRequest;
use App\Http\Requests\RegisterAuthRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException; 

class AuthController extends Controller
{
    // Fungsi buat bikin akun baru (Register)
    public function register(RegisterAuthRequest $request): JsonResponse 
    {
        // 1. Simpan user baru ke database menggunakan data yang sudah divalidasi (Password otomatis di-hash sama Model)
        $user=User::create($request->validated());

        // 3. Balikin info sukses beserta tokennya
        return response()->json([
            'message'=>'Register Berhasil',
            'user'=>$user,
        ],201);
    }

    // Fungsi buat masuk sistem (Login)
    public function login (LoginAuthRequest $request):JsonResponse
    {
        // 1. Ambil data email & password yang sudah divalidasi oleh LoginAuthRequest
        $validated = $request->validated();

        // 2. Cari user berdasarkan email di database
        $user=User::where('email', $validated['email'])->first();

        // 3. Kalo user gak ketemu atau password-nya salah, langsung kasih tau error
        if (! $user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email'=>'Email atau Password salah'
            ]);
        }

        // 4. Kalo bener, bikinin token akses baru
        $token=$user->createToken('api-token')->plainTextToken;

        // 5. Balikin info sukses & tokennya
        return response()->json([
            'message'=>'Login Berhasil',
            'user'=>$user,
            'token'=>$token,
        ], 200);
    }

    // Fungsi buat keluar sistem (Logout)
    public function logout(Request $request):JsonResponse
    {
        // Hapus token aktif yang lagi dipake saat ini (Biar gak bisa dipake akses lagi)
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message'=>'Logout Berhasil'
        ]);
    }
}
