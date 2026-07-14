<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAlatRequest extends FormRequest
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
            'kategori_id'=>['required','exists:kategoris,id'],
            'nama'=>['required','string','max:255'],
            'kode'=>['required','string','max:50','unique:alats,kode'],
            'jumlah'=>['required','integer','min:1'],
            'kondisi'=>['required','in:baik,rusak,perbaikan,hilang'],
        ];
    }
}
