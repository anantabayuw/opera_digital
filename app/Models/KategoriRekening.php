<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriRekening extends Model
{
    use HasFactory;

    protected $table = 'kategori_rekenings';

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'deskripsi',
    ];

    public function rekeningBelanjas(): HasMany
    {
        return $this->hasMany(RekeningBelanja::class, 'kategori_rekening_id');
    }
}
