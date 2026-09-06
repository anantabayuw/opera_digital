<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RekeningBelanja extends Model
{
    use HasFactory;

    protected $table = 'rekening_belanjas';

    protected $fillable = [
        'kode_rekening',
        'nama_rekening',
        'kategori_rekening_id',
        'kategori',
        'keterangan',
    ];

    public function kategoriRekening(): BelongsTo
    {
        return $this->belongsTo(KategoriRekening::class, 'kategori_rekening_id');
    }

    public function paguAnggarans(): HasMany
    {
        return $this->hasMany(PaguAnggaran::class, 'rekening_belanja_id');
    }
}
