<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tenantId = $this->route('penghuni')?->id;
        $userId   = $this->route('penghuni')?->user_id;

        return [
            // Data akun user
            'name'           => ['required', 'string', 'max:100'],
            'email'          => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'password'       => [$this->isMethod('POST') ? 'required' : 'nullable', 'string', 'min:8'],
            // Data detail penghuni
            'no_hp'          => ['required', 'string', 'max:20'],
            'no_ktp'         => ['required', 'string', 'size:16', Rule::unique('tenants', 'no_ktp')->ignore($tenantId)],
            'alamat_asal'    => ['required', 'string'],
            'kontak_darurat' => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'           => 'Nama lengkap wajib diisi.',
            'email.required'          => 'Email wajib diisi.',
            'email.unique'            => 'Email sudah terdaftar.',
            'password.required'       => 'Password wajib diisi.',
            'password.min'            => 'Password minimal 8 karakter.',
            'no_hp.required'          => 'Nomor HP wajib diisi.',
            'no_ktp.required'         => 'Nomor KTP wajib diisi.',
            'no_ktp.size'             => 'Nomor KTP harus 16 digit.',
            'no_ktp.unique'           => 'Nomor KTP sudah terdaftar.',
            'alamat_asal.required'    => 'Alamat asal wajib diisi.',
            'kontak_darurat.required' => 'Kontak darurat wajib diisi.',
        ];
    }
}
