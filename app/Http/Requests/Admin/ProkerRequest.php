<?php

namespace App\Http\Requests\Admin;

use App\Models\Proker;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProkerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('proker.kelola') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');

        $this->merge([
            'slug' => filled($slug) ? Str::slug((string) $slug) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $proker = $this->route('proker');

        return [
            'judul' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('proker', 'slug')->ignore($proker)],
            'kategori' => ['required', 'string', Rule::in(array_keys(Proker::KATEGORI))],
            'ringkasan' => ['required', 'string', 'max:1000'],
            'tujuan' => ['required', 'string', 'max:2000'],
            'isi' => ['required', 'string', 'max:20000'],
            'foto_sampul' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'status' => ['required', 'string', Rule::in(array_keys(Proker::STATUS))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul proker wajib diisi.',
            'slug.unique' => 'Slug proker sudah digunakan.',
            'kategori.required' => 'Kategori proker wajib dipilih.',
            'kategori.in' => 'Kategori proker tidak valid.',
            'ringkasan.required' => 'Ringkasan proker wajib diisi.',
            'tujuan.required' => 'Tujuan proker wajib diisi.',
            'isi.required' => 'Isi penjelasan proker wajib diisi.',
            'foto_sampul.image' => 'Foto sampul harus berupa gambar.',
            'foto_sampul.mimes' => 'Format foto sampul harus jpg, jpeg, png, atau webp.',
            'foto_sampul.max' => 'Ukuran foto sampul maksimal 2 MB.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'status.required' => 'Status publikasi wajib dipilih.',
            'status.in' => 'Status publikasi tidak valid.',
        ];
    }
}
