<?php

namespace App\Http\Requests\Penghuni;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'metode'         => ['required', Rule::in(['transfer', 'tunai'])],
            'tanggal_bayar'  => ['required', 'date', 'before_or_equal:today'],
            'bukti_transfer' => [
                Rule::requiredIf($this->input('metode') === 'transfer'),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'metode.required'          => 'Metode pembayaran wajib dipilih.',
            'tanggal_bayar.required'   => 'Tanggal bayar wajib diisi.',
            'tanggal_bayar.before_or_equal' => 'Tanggal bayar tidak boleh di masa depan.',
            'bukti_transfer.required'  => 'Bukti transfer wajib diunggah untuk pembayaran transfer.',
            'bukti_transfer.image'     => 'Bukti transfer harus berupa gambar.',
            'bukti_transfer.max'       => 'Ukuran foto maksimal 2MB.',
        ];
    }
}
