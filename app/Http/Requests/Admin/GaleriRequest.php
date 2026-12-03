<?php

namespace App\Http\Requests\Admin;

use App\Models\Galeri;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GaleriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('galeri.kelola') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $galeri = $this->route('galeri');

        return [
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', Rule::in(array_keys(Galeri::KATEGORI))],
            'proker_id' => ['nullable', 'integer', 'exists:proker,id'],
            'foto' => [$galeri ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tanggal_kegiatan' => ['nullable', 'date'],
            'status' => ['required', 'string', Rule::in(array_keys(Galeri::STATUS))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul foto galeri wajib diisi.',
            'kategori.required' => 'Kategori galeri wajib dipilih.',
            'kategori.in' => 'Kategori galeri tidak valid.',
            'proker_id.exists' => 'Proker yang dipilih tidak ditemukan.',
            'foto.required' => 'Foto galeri wajib diunggah.',
            'foto.image' => 'Berkas harus berupa gambar.',
            'foto.mimes' => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'status.in' => 'Status publikasi tidak valid.',
        ];
    }
}
