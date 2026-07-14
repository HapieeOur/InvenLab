<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $fillable = [
        'nama',
        'kode',
        'jumlah',
        'kondisi',
        'kategori_id'
    ];

    public function kategori (){
        return $this->belongsTo(Kategori::class);
    }

    public function peminjamen (){
        return $this->HasMany(peminjaman::class);
    }
}
