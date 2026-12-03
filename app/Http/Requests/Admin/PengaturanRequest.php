<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PengaturanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('pengaturan.kelola') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kontak_kelurahan' => ['nullable', 'string', 'max:30', 'regex:/^[0-9]{8,20}$/'],
            'alamat_kelurahan' => ['nullable', 'string', 'max:500'],
            'tautan_resmi' => ['nullable', 'url', 'max:500'],
            'tautan_iumk' => ['nullable', 'url', 'max:500'],
            'foto_selayang_pandang' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kontak_kelurahan.regex' => 'Nomor kontak kelurahan hanya boleh berisi angka (8–20 digit, misalnya 628xxxxxxxxxx).',
            'tautan_resmi.url' => 'Tautan situs resmi harus berupa URL yang valid.',
            'tautan_iumk.url' => 'Tautan IUMK harus berupa URL yang valid.',
            'foto_selayang_pandang.image' => 'Foto selayang pandang harus berupa gambar.',
            'foto_selayang_pandang.mimes' => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto_selayang_pandang.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
