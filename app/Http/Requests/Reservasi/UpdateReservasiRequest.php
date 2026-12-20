<?php

namespace App\Http\Requests\Reservasi;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReservasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'keluhan' => ['required', 'string', 'max:1000'],
            'surat_rujukan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'keluhan.required' => 'Keluhan wajib diisi.',
            'surat_rujukan.mimes' => 'Surat rujukan harus berupa file PDF atau JPG.',
            'surat_rujukan.max' => 'Ukuran surat rujukan maksimal 2 MB.',
        ];
    }
}
