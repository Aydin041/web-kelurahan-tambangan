<?php

namespace App\Http\Requests;

use App\Models\Aspirasi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AspirasiStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['nullable', 'string', 'max:100'],
            'rw' => ['nullable', 'string', 'max:10'],
            'kategori' => ['required', 'string', Rule::in(Aspirasi::KATEGORI)],
            'pesan' => ['required', 'string', 'min:10', 'max:1000'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kategori.required' => 'Kategori aspirasi wajib dipilih.',
            'kategori.in' => 'Kategori aspirasi tidak valid.',
            'pesan.required' => 'Pesan aspirasi wajib diisi.',
            'pesan.min' => 'Pesan aspirasi minimal 10 karakter.',
            'pesan.max' => 'Pesan aspirasi maksimal 1000 karakter.',
            'website.max' => 'Permintaan tidak valid.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $ipHash = Aspirasi::buatIpHash((string) $this->ip());
            $jumlahTerakhir = Aspirasi::where('ip_hash', $ipHash)
                ->where('created_at', '>=', now()->subHour())
                ->count();

            if ($jumlahTerakhir >= 3) {
                $validator->errors()->add(
                    'pesan',
                    'Batas maksimal 3 kiriman aspirasi per jam telah tercapai. Silakan coba lagi nanti.'
                );
            }
        });
    }
}
