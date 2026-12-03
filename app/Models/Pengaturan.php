<?php

namespace App\Models;

use App\Models\Concerns\MencatatAktivitas;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    use HasFactory;
    use MencatatAktivitas;

    protected $table = 'pengaturan';

    protected $fillable = [
        'kunci',
        'nilai',
    ];

    public static function nilai(string $kunci, ?string $default = null): ?string
    {
        $row = static::where('kunci', $kunci)->first();

        return $row?->nilai ?? $default;
    }

    public static function simpan(string $kunci, ?string $nilai): void
    {
        static::updateOrCreate(
            ['kunci' => $kunci],
            ['nilai' => $nilai]
        );
    }
}
