<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PeminjamanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'user'=>new UserResource($this->whenLoaded('user')),
            'alat'=>new AlatResource($this->whenLoaded('alat')),
            'id'=>$this->id,
            'jumlah_pinjam'=>$this->jumlah_pinjam,
            'tanggal_pinjam'=>$this->tanggal_pinjam,
            'tanggal_kembali'=>$this->tanggal_kembali,
            'status'=>$this->status,

        ];
    }
}
