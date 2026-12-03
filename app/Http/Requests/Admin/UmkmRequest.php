<?php

namespace App\Http\Requests\Admin;

use App\Models\Pengaturan;
use App\Models\Umkm;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UmkmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('umkm.kelola') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');

        $this->merge([
            'slug' => filled($slug) ? Str::slug((string) $slug) : null,
            'persetujuan_pemilik' => $this->boolean('persetujuan_pemilik'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $umkm = $this->route('umkm');

        return [
            'nama' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('umkm', 'slug')->ignore($umkm)],
            'kategori_id' => [
                'required',
                'integer',
                Rule::exists('kategori_umkm', 'id')->where(function ($query) use ($umkm): void {
                    $query->where('aktif', true);
                    if ($umkm) {
                        $query->orWhere('id', $umkm->kategori_id);
                    }
                }),
            ],
            'pemilik' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'alamat' => ['required', 'string', 'max:1000'],
            'rt' => ['nullable', 'string', 'max:10'],
            'rw' => ['nullable', 'string', 'max:10'],
            'maps_url' => ['nullable', 'url', 'max:500'],
            'jam_operasional' => ['nullable', 'string', 'max:255'],
            'foto_utama' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
            'kontak_mode' => ['required', 'string', Rule::in(array_keys(Umkm::KONTAK_MODE))],
            'wa_nomor' => [
                'nullable',
                'required_if:kontak_mode,whatsapp',
                'regex:/^62[0-9]{8,15}$/',
            ],
            'menu_pdf_url' => ['nullable', 'url', 'max:500'],
            'persetujuan_pemilik' => ['boolean'],
            'status' => ['required', 'string', Rule::in(array_keys(Umkm::STATUS))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama usaha wajib diisi.',
            'slug.unique' => 'Slug sudah digunakan oleh UMKM lain.',
            'kategori_id.required' => 'Kategori usaha wajib dipilih.',
            'kategori_id.exists' => 'Kategori usaha tidak valid atau sedang nonaktif.',
            'pemilik.required' => 'Nama pemilik wajib diisi.',
            'deskripsi.required' => 'Deskripsi usaha wajib diisi.',
            'alamat.required' => 'Alamat usaha wajib diisi.',
            'maps_url.url' => 'Tautan Google Maps harus berupa URL yang valid.',
            'foto_utama.image' => 'Foto utama harus berupa gambar.',
            'foto_utama.mimes' => 'Format foto harus jpg, jpeg, png, atau webp.',
            'foto_utama.max' => 'Ukuran foto maksimal 2 MB.',
            'kontak_mode.required' => 'Mode kontak wajib dipilih.',
            'kontak_mode.in' => 'Mode kontak tidak valid.',
            'wa_nomor.required_if' => 'Nomor WhatsApp wajib diisi saat mode kontak WhatsApp dipilih.',
            'wa_nomor.regex' => 'Nomor WhatsApp harus memakai format 62xxxxxxxxxx tanpa spasi atau tanda +.',
            'menu_pdf_url.url' => 'Tautan menu PDF harus berupa URL yang valid.',
            'status.required' => 'Status tayang wajib dipilih.',
            'status.in' => 'Status tayang tidak valid.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->input('status') === 'tayang' && ! $this->boolean('persetujuan_pemilik')) {
                $validator->errors()->add(
                    'status',
                    'UMKM tidak dapat ditayangkan sebelum persetujuan pemilik dicentang.'
                );
            }

            if ($this->input('kontak_mode') === 'via_kelurahan' && blank(Pengaturan::nilai('kontak_kelurahan'))) {
                $validator->errors()->add(
                    'kontak_mode',
                    'Mode kontak via kelurahan hanya dapat dipilih jika nomor kontak kelurahan pada Pengaturan sudah terisi.'
                );
            }
        });
    }
}
