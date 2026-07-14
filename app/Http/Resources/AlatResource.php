<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlatResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'nama_alat'=>$this->nama,
            'kode'=>$this->kode,
            'jumlah'=>$this->jumlah,
            'kondisi'=>$this->kondisi,
            'kategori_id'=>$this->kategori_id,
            'kategori'=> new KategoriResource($this->whenLoaded('kategori')),
        ];
    }
}
