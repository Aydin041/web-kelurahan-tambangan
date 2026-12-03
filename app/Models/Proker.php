<?php

namespace App\Models;

use App\Models\Concerns\MencatatAktivitas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Proker extends Model
{
    use HasFactory;
    use MencatatAktivitas;

    protected $table = 'proker';

    public const KATEGORI = [
        'kesehatan' => 'Kesehatan',
        'pendidikan' => 'Pendidikan',
        'lingkungan' => 'Lingkungan',
        'komunitas' => 'Komunitas',
        'perumahan' => 'Perumahan',
        'ekonomi' => 'Ekonomi',
    ];

    public const STATUS = [
        'draf' => 'Draf',
        'tayang' => 'Tayang',
    ];

    protected $fillable = [
        'slug',
        'judul',
        'kategori',
        'ringkasan',
        'tujuan',
        'isi',
        'foto_sampul',
        'tanggal_mulai',
        'tanggal_selesai',
        'urutan',
        'status',
        'is_dummy',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'urutan' => 'integer',
            'is_dummy' => 'boolean',
        ];
    }

    public function galeri(): HasMany
    {
        return $this->hasMany(Galeri::class, 'proker_id');
    }

    public function scopeTayang(Builder $query): Builder
    {
        return $query->where('status', 'tayang');
    }

    public function labelKategori(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status] ?? ucfirst($this->status);
    }

    public static function generateSlugUnik(string $judul, ?int $ignoreId = null): string
    {
        $dasar = Str::slug($judul) ?: 'proker';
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

    public function inisial(): string
    {
        $kata = preg_split('/\s+/', trim($this->judul)) ?: [];
        $inisial = '';

        foreach (array_slice($kata, 0, 2) as $bagian) {
            if ($bagian !== '') {
                $inisial .= mb_strtoupper(mb_substr($bagian, 0, 1));
            }
        }

        return $inisial !== '' ? $inisial : 'P';
    }

    public function fotoUrl(): ?string
    {
        if (blank($this->foto_sampul)) {
            return null;
        }

        if (str_starts_with($this->foto_sampul, 'img/')) {
            return asset($this->foto_sampul);
        }

        return asset('uploads/'.$this->foto_sampul);
    }
}
