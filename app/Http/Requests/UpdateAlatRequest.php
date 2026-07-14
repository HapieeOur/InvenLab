<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAlatRequest extends FormRequest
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
            'kategori_id'=>['sometimes', 'required','exists:kategoris,id'],
            'nama'=>['sometimes', 'required','string','max:255'],
            'kode'=>['sometimes', 'required','string','max:50','unique:alats,kode,'.$this->alat->id],
            'jumlah'=>['sometimes', 'required','integer','min:1'],
            'kondisi'=>['sometimes', 'required','in:baik,rusak,perbaikan,hilang'],

        ];
    }
}
