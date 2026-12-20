<?php

namespace App\Http\Requests\Dokter;

use Illuminate\Foundation\Http\FormRequest;

class StoreDokterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'poli_id' => ['required', 'exists:poli,id'],
            'nama_dokter' => ['required', 'string', 'max:120'],
            'spesialisasi' => ['required', 'string', 'max:100'],
            'no_str' => ['required', 'string', 'max:50', 'unique:dokter,no_str'],
            'kuota_harian' => ['required', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'poli_id.required' => 'Poli wajib dipilih.',
            'poli_id.exists' => 'Poli tidak ditemukan.',
            'nama_dokter.required' => 'Nama dokter wajib diisi.',
            'spesialisasi.required' => 'Spesialisasi wajib diisi.',
            'no_str.required' => 'Nomor STR wajib diisi.',
            'no_str.unique' => 'Nomor STR sudah terdaftar.',
            'kuota_harian.required' => 'Kuota harian wajib diisi.',
            'kuota_harian.min' => 'Kuota harian minimal 1 pasien.',
        ];
    }
}
