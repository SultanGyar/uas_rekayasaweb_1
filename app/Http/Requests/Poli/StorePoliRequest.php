<?php

namespace App\Http\Requests\Poli;

use Illuminate\Foundation\Http\FormRequest;

class StorePoliRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_poli' => ['required', 'string', 'max:20', 'unique:poli,kode_poli'],
            'nama_poli' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_poli.required' => 'Kode poli wajib diisi.',
            'kode_poli.unique' => 'Kode poli sudah digunakan.',
            'nama_poli.required' => 'Nama poli wajib diisi.',
        ];
    }
}
