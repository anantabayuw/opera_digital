<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriPermasalahan extends Model
{
    use HasFactory;

    protected $table = 'kategori_permasalahans';

    protected $fillable = [
        'nama_permasalahan',
        'deskripsi',
    ];

    public function realisasiAnggarans(): HasMany
    {
        return $this->hasMany(RealisasiAnggaran::class, 'kategori_permasalahan_id');
    }
}
