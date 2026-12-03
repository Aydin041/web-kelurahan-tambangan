<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class KategoriUmkmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('kategori.kelola') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $kategori = $this->route('kategori');

        return [
            'nama' => ['required', 'string', 'max:100', Rule::unique('kategori_umkm', 'nama')->ignore($kategori)],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'aktif' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah ada.',
            'urutan.integer' => 'Urutan harus berupa angka.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $kategori = $this->route('kategori');
            if ($kategori && $kategori->kunci && ! $this->boolean('aktif')) {
                $validator->errors()->add(
                    'aktif',
                    'Kategori bawaan yang berkunci tidak dapat dinonaktifkan.'
                );
            }
        });
    }
}
