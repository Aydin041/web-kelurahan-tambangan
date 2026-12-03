<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UmkmProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('umkm.kelola') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0', 'max:100000000'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama produk atau layanan wajib diisi.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka bulat rupiah.',
            'harga.min' => 'Harga tidak boleh negatif.',
            'foto.image' => 'Foto produk harus berupa gambar.',
            'foto.mimes' => 'Format foto produk harus jpg, jpeg, png, atau webp.',
            'foto.max' => 'Ukuran foto produk maksimal 2 MB.',
            'urutan.integer' => 'Urutan harus berupa angka.',
        ];
    }
}
