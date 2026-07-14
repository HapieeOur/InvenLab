<?php

namespace App\Services;

use App\Models\Alat;
use App\Models\Peminjaman;
use Illuminate\Validation\ValidationException;

class PeminjamanService
{
    // Logika buat transaksi Pinjam Alat
    public function pinjam(array $data): Peminjaman
    {
        // 1. Cari data alatnya di database (kalo gak ada, Laravel otomatis lempar error 404)
        $alat=Alat::findOrFail($data['alat_id']);

        // 2. Cek stok: Kalo stok alat lebih sedikit dari yang mau dipinjam, batalkan & kirim pesan error
        if ($alat->jumlah < $data['jumlah_pinjam']){
            throw ValidationException::withMessages([
                'jumlah_pinjam'=>'Stok alat tidak mencukupi, sisa stok: '.$alat->jumlah
            ]);
        };

        // 3. Kalo stok aman, buat catatan peminjaman baru di tabel peminjaman
        $peminjaman=Peminjaman::create([
            ...$data,
            'status'=>'dipinjam',
        ]);

        // 4. Kurangi stok alat di gudang sesuai jumlah yang dipinjam
        $alat->decrement('jumlah',$data['jumlah_pinjam']);

        // 5. Kembalikan data peminjaman sekalian muat info detail alatnya
        return $peminjaman->load('alat','user');
    }

    // Logika buat transaksi Pengembalian Alat
    public function kembalikan(Peminjaman $peminjaman,array $data):Peminjaman
    {
        // 1. Ambil info status baru dari inputan
        $statusBaru=$data['status']??null;
        
        // Cek: Apakah status berubah jadi 'dikembalikan' dan status lamanya belum dikembalikan?
        $statusBerubahJadiKembali=$statusBaru==='dikembalikan' && $peminjaman->status !== 'dikembalikan';

        // 2. Kalo statusnya berubah jadi dikembalikan:
        if($statusBerubahJadiKembali){
            // Kembalikan stok alat di gudang (tambah lagi)
            $peminjaman->alat()->increment('jumlah', $peminjaman->jumlah_pinjam);
            
            // Catat tanggal kembalinya. Kalo user gak isi, otomatis pake tanggal hari ini
            $data['tanggal_kembali']=$data['tanggal_kembali']??now()->toDateString();
        }

        // 3. Update data peminjaman di database
        $peminjaman->update($data);

        // 4. Balikin data peminjaman terupdate beserta info alatnya
        return $peminjaman->load('alat','user');
    }
    
}
