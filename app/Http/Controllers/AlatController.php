<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlatRequest;
use App\Http\Requests\UpdateAlatRequest;
use App\Http\Resources\AlatResource;
use App\Models\Alat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class AlatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        // 1. Ambil data alat sekalian ajak data kategorinya (Biar hemat query database, gak bolak-balik)
        $query = Alat::with('kategori');

        // 2. Fitur Cari: Kalo di URL ada ?search=..., cari alat yang namanya mirip-mirip
        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        // 3. Fitur Filter: Kalo di URL ada ?kondisi=..., saring datanya (misal: cari yang 'rusak' aja)
        if ($request->kondisi) {
            $query->where('kondisi', $request->kondisi);
        }

        // 4. Fitur Urutan (Sort): Daftar kolom yang boleh diurutkan (Biar aman, gak diisengin hacker)
        $allowedsort = ['nama', 'kode', 'jumlah'];
        $sort = $request->sort ?? 'id'; // Kalo gak minta diurutin, default urutkan berdasarkan 'id'

        // Kalo user minta urutkan kolom yang aneh-aneh (gak ada di daftar), paksa balik ke 'id'
        if (!in_array($sort, $allowedsort)) {
            $sort = 'id';
        }

        // Arah urutan: cuma boleh 'desc' (terbesar/terbaru) atau 'asc' (terkecil/terlama, default)
        $order = $request->order === 'desc' ? 'desc' : 'asc';
        $query->orderBy($sort, $order);

        // 5. Batas Halaman: Mau nampilin berapa data per halaman (Kalo gak diisi, default nampilin 5 data)
        $perpage = $request->per_page ?? 5;

        // Ambil datanya pake sistem halaman (pagination)
        $alats = $query->paginate($perpage);
        
        // 6. Kalo setelah dicari & disaring ternyata datanya kosong, kirim pesan error 404 (Gak ketemu)
        if ($alats->isEmpty()) {
            return response()->json([
                'message' => 'Alat tidak ditemukan'
            ], 404);
        }

        // 7. Kalo sukses, kirim data alatnya ke user (format datanya dirapikan dulu pake AlatResource)
        return response()->json([
            'message' => 'Data alat berhasil ditemukan',
            'data' => AlatResource::collection($alats)
        ]);
    }

    
    public function store(StoreAlatRequest $request): jsonResponse
    {
        // 1. Simpan data alat baru yang udah divalidasi sama StoreAlatRequest
        $alat = Alat::create($request->validated());

        // 2. Ajak data kategorinya sekalian biar infonya lengkap
        $alat->load('kategori');

        // 3. Balikin data sukses (201 Created) bersama data alat barunya
        return response()->json([
            'message' => 'Alat berhasil dibuat',
            'data' => new AlatResource($alat)
        ], 201);
    }

    public function show(Alat $alat): jsonresponse
    {
        // Ajak data kategorinya sekalian biar infonya lengkap
        $alat->load('kategori');

        // Balikin datanya yang dibungkus rapi pake AlatResource
        return response()->json([
            'data' => new AlatResource($alat)
        ]);
    }

    public function update(UpdateAlatRequest $request, Alat $alat): JsonResponse
    {
        // 1. Update data alat sesuai inputan baru yang udah divalidasi UpdateAlatRequest
        $alat->update($request->validated());

        // 2. Ajak data kategorinya sekalian biar infonya lengkap
        $alat->load('kategori');

        // 3. Balikin pesan sukses dan data alat yang terbaru
        return response()->json([
            'message' => 'Alat berhasil diupdate',
            'data' => new AlatResource($alat)
        ]);
    }

    public function destroy(Alat $alat): JsonResponse
    {
        // 1. Hapus alat terpilih
        $alat->delete();

        // 2. Balikin pesan sukses hapus
        return response()->json([
            'message' => 'Alat berhasil dihapus'
        ]);
    }
}
