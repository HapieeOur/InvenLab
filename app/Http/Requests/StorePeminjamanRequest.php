<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePeminjamanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'alat_id'=>['required','exists:alats,id'],
            'nama_peminjam'=>['required','string','max:255'],
            'jumlah_pinjam'=>['required','integer','min:1'],
            'tanggal_pinjam'=>['required','date'],
        ];
    }
}
