<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaguAnggaran extends Model
{
    use HasFactory;

    protected $table = 'pagu_anggarans';

    protected $fillable = [
        'tahun_anggaran',
        'rekening_belanja_id',
        'jumlah_pagu',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_pagu' => 'decimal:2',
        ];
    }

    public function rekeningBelanja(): BelongsTo
    {
        return $this->belongsTo(RekeningBelanja::class, 'rekening_belanja_id');
    }

    public function kontraks(): HasMany
    {
        return $this->hasMany(Kontrak::class, 'pagu_anggaran_id');
    }

    public function realisasiAnggarans(): HasMany
    {
        return $this->hasMany(RealisasiAnggaran::class, 'pagu_anggaran_id');
    }

    public function pergeseranKeluar(): HasMany
    {
        return $this->hasMany(PergeseranPagu::class, 'pagu_anggaran_asal_id');
    }

    public function pergeseranMasuk(): HasMany
    {
        return $this->hasMany(PergeseranPagu::class, 'pagu_anggaran_tujuan_id');
    }

    // Helper: Total Realisasi
    public function getTotalRealisasiAttribute()
    {
        return $this->realisasiAnggarans()->sum('jumlah_realisasi');
    }

    // Helper: Sisa Anggaran
    public function getSisaAnggaranAttribute()
    {
        return $this->jumlah_pagu - $this->total_realisasi;
    }

    // Helper: Persentase Realisasi
    public function getPersentaseRealisasiAttribute()
    {
        if ($this->jumlah_pagu <= 0) return 0;
        return round(($this->total_realisasi / $this->jumlah_pagu) * 100, 2);
    }
}
