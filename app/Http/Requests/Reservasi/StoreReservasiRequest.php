<?php

namespace App\Http\Requests\Reservasi;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jadwal_dokter_id' => ['required', 'exists:jadwal_dokter,id'],
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'keluhan' => ['required', 'string', 'max:1000'],
            'surat_rujukan' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'jadwal_dokter_id.required' => 'Jadwal dokter wajib dipilih.',
            'jadwal_dokter_id.exists' => 'Jadwal dokter tidak valid.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan minimal hari ini.',
            'keluhan.required' => 'Keluhan wajib diisi.',
            'surat_rujukan.mimes' => 'Surat rujukan harus berupa file PDF atau JPG.',
            'surat_rujukan.max' => 'Ukuran surat rujukan maksimal 2 MB.',
        ];
    }
}
