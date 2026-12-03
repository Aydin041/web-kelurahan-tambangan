<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Umkm extends Model
{
    use HasFactory;

    protected $table = 'umkm';

    public const KATEGORI = [
        'kuliner' => 'Kuliner',
        'kerajinan' => 'Kerajinan',
        'daur_ulang' => 'Daur Ulang',
        'jasa' => 'Jasa',
        'pertanian' => 'Pertanian',
        'lainnya' => 'Lainnya',
    ];

    public const KONTAK_MODE = [
        'whatsapp' => 'WhatsApp Pemilik',
        'lokasi_saja' => 'Lokasi Saja',
        'via_kelurahan' => 'Via Kelurahan',
    ];

    public const STATUS = [
        'draf' => 'Draf',
        'tayang' => 'Tayang',
        'sembunyi' => 'Sembunyi',
    ];

    protected $fillable = [
        'kode',
        'slug',
        'nama',
        'kategori',
        'pemilik',
        'deskripsi',
        'alamat',
        'rt',
        'rw',
        'maps_url',
        'jam_operasional',
        'foto_utama',
        'kontak_mode',
        'wa_nomor',
        'menu_pdf_url',
        'persetujuan_pemilik',
        'status',
        'is_dummy',
    ];

    protected function casts(): array
    {
        return [
            'persetujuan_pemilik' => 'boolean',
            'is_dummy' => 'boolean',
        ];
    }

    public function produk(): HasMany
    {
        return $this->hasMany(UmkmProduk::class, 'umkm_id')
            ->orderBy('urutan')
            ->orderBy('id');
    }

    public function scopeTayang(Builder $query): Builder
    {
        return $query->where('status', 'tayang');
    }

    /**
     * Buat kode QR 8 karakter yang acak dan unik.
     */
    public static function generateKodeUnik(): string
    {
        $alfabet = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
        $panjang = strlen($alfabet);

        do {
            $kode = '';
            for ($i = 0; $i < 8; $i++) {
                $kode .= $alfabet[random_int(0, $panjang - 1)];
            }
        } while (static::where('kode', $kode)->exists());

        return $kode;
    }

    /**
     * Buat slug unik dari nama usaha.
     */
    public static function generateSlugUnik(string $nama, ?int $ignoreId = null): string
    {
        $dasar = Str::slug($nama) ?: 'umkm';
        $slug = $dasar;
        $urutan = 2;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$dasar}-{$urutan}";
            $urutan++;
        }

        return $slug;
    }

    public function labelKategori(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function labelKontakMode(): string
    {
        return self::KONTAK_MODE[$this->kontak_mode] ?? ucfirst($this->kontak_mode);
    }

    public function urlQr(): string
    {
        return route('qr.redirect', ['kode' => $this->kode]);
    }

    public function fotoUrl(): ?string
    {
        if (blank($this->foto_utama)) {
            return null;
        }

        if (str_starts_with($this->foto_utama, 'img/')) {
            return asset($this->foto_utama);
        }

        return asset('uploads/'.$this->foto_utama);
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

        return $inisial !== '' ? $inisial : 'U';
    }
}
