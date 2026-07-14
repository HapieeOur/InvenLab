<?php

namespace App\Http\Controllers;

use App\Http\Resources\KategoriResource;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            'data'=>KategoriResource::collection(Kategori::all()),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated=$request->validate([
            'nama'=>['required','string','max:255'],
        ]);

        $kategori=Kategori::create($validated);

        return response()->json([
            'message'=>'Kategori berhasil di buat',
            'data'=>new KategoriResource($kategori),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategori $kategori)
    {
        return response()->json([
            'data'=>new KategoriResource($kategori)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kategori $kategori)
    {
        $validated=$request->validate([
            'nama'=>['required','string','max:255'],
        ]);

        $kategori->update($validated);
        
        return response()->json([
            'message'=>'Kategori berhasil di update',
            'data'=>new KategoriResource($kategori),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return response()->json([
            'message'=>'kategori berhasil dihapus',
        ]);
    }
}
