<?php

namespace App\Models;

use App\Models\Concerns\MencatatAktivitas;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UmkmProduk extends Model
{
    use HasFactory;
    use MencatatAktivitas;

    protected $table = 'umkm_produk';

    protected $fillable = [
        'umkm_id',
        'nama',
        'harga',
        'keterangan',
        'foto',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'urutan' => 'integer',
        ];
    }

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'umkm_id');
    }

    public function hargaFormat(): string
    {
        return 'Rp '.number_format($this->harga, 0, ',', '.');
    }

    public function fotoUrl(): ?string
    {
        if (blank($this->foto)) {
            return null;
        }

        if (str_starts_with($this->foto, 'img/')) {
            return asset($this->foto);
        }

        return asset('uploads/'.$this->foto);
    }

    public function inisial(): string
    {
        $kata = preg_split('/\s+/', trim($this->nama)) ?: [];
        $inisial = '';

        foreach (array_slice($kata, 0, 2) as $bagian) {
            if ($bagian !== '') {
                $inisial .= mb_strtoupper(mb_substr($bagian, 0, 1));
            }
        }

        return $inisial !== '' ? $inisial : 'P';
    }
}
