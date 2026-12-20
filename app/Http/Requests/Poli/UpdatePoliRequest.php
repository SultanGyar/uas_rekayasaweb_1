<?php

namespace App\Http\Requests\Poli;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePoliRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_poli' => ['required', 'string', 'max:20', Rule::unique('poli', 'kode_poli')->ignore($this->route('poli'))],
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
