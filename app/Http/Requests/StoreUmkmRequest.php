<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUmkmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'owner_name' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:1000'],
            'address' => ['required', 'string', 'max:255'],
            'rt' => ['nullable', 'string', 'max:3'],
            'rw' => ['nullable', 'string', 'max:3'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'opening_hours' => ['nullable', 'string', 'max:120'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'menu_url' => ['nullable', 'url', 'max:500', 'starts_with:https://drive.google.com/'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'name.required' => 'Nama usaha wajib diisi.',
            'owner_name.required' => 'Nama pemilik wajib diisi.',
            'description.required' => 'Deskripsi usaha wajib diisi.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
            'address.required' => 'Alamat wajib diisi.',
            'latitude.between' => 'Latitude harus antara -90 dan 90.',
            'longitude.between' => 'Longitude harus antara -180 dan 180.',
            'menu_url.url' => 'Tautan menu harus berupa URL yang valid.',
            'menu_url.starts_with' => 'Tautan menu harus diawali dengan https://drive.google.com/.',
        ];
    }
}
