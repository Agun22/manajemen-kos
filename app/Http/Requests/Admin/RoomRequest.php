<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Jika update, abaikan kode_kamar milik kamar ini sendiri (unique)
        $roomId = $this->route('kamar')?->id;

        return [
            'kode_kamar'      => ['required', 'string', 'max:20', Rule::unique('rooms', 'kode_kamar')->ignore($roomId)],
            'tipe'            => ['required', 'string', 'max:50'],
            'harga_per_bulan' => ['required', 'integer', 'min:1'],
            'fasilitas'       => ['nullable', 'string'],
            'status'          => ['required', Rule::in(['kosong', 'terisi', 'perbaikan'])],
            'foto'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_kamar.required'      => 'Kode kamar wajib diisi.',
            'kode_kamar.unique'        => 'Kode kamar sudah digunakan.',
            'tipe.required'            => 'Tipe kamar wajib diisi.',
            'harga_per_bulan.required' => 'Harga per bulan wajib diisi.',
            'harga_per_bulan.min'      => 'Harga minimal Rp 1.',
            'status.required'          => 'Status kamar wajib dipilih.',
            'foto.image'               => 'File foto harus berupa gambar.',
            'foto.max'                 => 'Ukuran foto maksimal 2MB.',
        ];
    }
}
