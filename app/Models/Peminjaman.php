<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $fillable = [
        'jumlah_pinjam',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'alat_id',
        'user_id'
    ];

    public function alat(){
        return $this->belongsTo(Alat::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
