<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RentalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tenant_id'     => ['required', 'exists:tenants,id'],
            'room_id'       => ['required', 'exists:rooms,id'],
            'tanggal_masuk' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'tenant_id.required'     => 'Penghuni wajib dipilih.',
            'tenant_id.exists'       => 'Penghuni tidak ditemukan.',
            'room_id.required'       => 'Kamar wajib dipilih.',
            'room_id.exists'         => 'Kamar tidak ditemukan.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.date'     => 'Format tanggal tidak valid.',
        ];
    }
}
