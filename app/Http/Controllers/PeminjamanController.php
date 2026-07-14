<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePeminjamanRequest;
use App\Http\Requests\UpdatePeminjamanRequest;
use App\Http\Resources\PeminjamanResource;
use App\Models\Peminjaman;
use App\Services\PeminjamanService;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // Constructor: Di sini kita ajak PeminjamanService biar bisa dipakai di seluruh controller ini
    public function __construct(private PeminjamanService $peminjamanService)
    {
    }

    // Tampilkan semua data transaksi peminjaman
    public function index(Request $request)
    {
        $query = Peminjaman::with(['alat', 'user']);

        if ($request->role==="siswa"){
            $query = $query->where("user_id", $request->user()->id);
        };

        $peminjaman=$query->latest()->get();

        return response()->json([
            'data' => PeminjamanResource::collection($peminjaman)
        ]);

        // Kembalikan datanya ke user dengan format rapi dari PeminjamanResource
        return response()->json([
            'data' => PeminjamanResource::collection($peminjaman)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    // Buat transaksi peminjaman baru
    public function store(StorePeminjamanRequest $request)
    {
        // Panggil fungsi pinjam dari PeminjamanService untuk memproses validasi stok & pembuatan data
        $peminjaman = $this->peminjamanService->pinjam($request->validated());

        // Kembalikan response sukses bersama data hasil peminjaman
        return response()->json([
            'message' => 'Peminjaman berhasil dibuat',
            'data' => new PeminjamanResource($peminjaman)
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    // Tampilkan detail 1 transaksi peminjaman berdasarkan ID
    public function show(Request $request, Peminjaman $peminjaman)
    {
        if ($request->role === "siswa"&&$peminjaman->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses untuk melihat data ini',
            ], 403);
        }

        $peminjaman->load('alat','user');
        return response()->json([
            'data' => new PeminjamanResource($peminjaman)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    // Ubah data transaksi (misal: merubah status dari 'dipinjam' jadi 'dikembalikan')
    public function update(UpdatePeminjamanRequest $request, Peminjaman $peminjaman)
    {
        // Panggil fungsi kembalikan dari PeminjamanService untuk update database & balikin stok alat
        $peminjaman = $this->peminjamanService->kembalikan($peminjaman, $request->validated());

        return response()->json([
            'message' => 'Peminjaman berhasil diupdate',
            'data' => new PeminjamanResource($peminjaman)
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    // Hapus data transaksi peminjaman dari database
    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();

        return response()->json([
            'message' => 'Peminjaman berhasil dihapus',
        ]);
    }
}
