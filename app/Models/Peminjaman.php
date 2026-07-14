<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $fillable = [
        'nama_peminjam',
        'jumlah_pinjam',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'alat_id'
    ];

    public function alat(){
        return $this->belongsTo(Alat::class);
    }
}
