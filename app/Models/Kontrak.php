<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kontrak extends Model
{
    use HasFactory;

    protected $table = 'kontraks';

    protected $fillable = [
        'nomor_kontrak',
        'tanggal_kontrak',
        'rekanan_id',
        'pagu_anggaran_id',
        'nama_pekerjaan',
        'nilai_kontrak',
        'jangka_waktu_mulai',
        'jangka_waktu_selesai',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kontrak' => 'date',
            'jangka_waktu_mulai' => 'date',
            'jangka_waktu_selesai' => 'date',
            'nilai_kontrak' => 'decimal:2',
        ];
    }

    public function rekanan(): BelongsTo
    {
        return $this->belongsTo(Rekanan::class, 'rekanan_id');
    }

    public function paguAnggaran(): BelongsTo
    {
        return $this->belongsTo(PaguAnggaran::class, 'pagu_anggaran_id');
    }

    public function realisasiAnggarans(): HasMany
    {
        return $this->hasMany(RealisasiAnggaran::class, 'kontrak_id');
    }

    // Helper: Total Realisasi untuk Kontrak ini
    public function getTotalRealisasiAttribute()
    {
        return $this->realisasiAnggarans()->sum('jumlah_realisasi');
    }

    // Helper: Sisa Pembayaran Kontrak
    public function getSisaPembayaranAttribute()
    {
        return $this->nilai_kontrak - $this->total_realisasi;
    }

    // Helper: Persentase Realisasi Kontrak
    public function getPersentaseRealisasiAttribute()
    {
        if ($this->nilai_kontrak <= 0) return 0;
        return round(($this->total_realisasi / $this->nilai_kontrak) * 100, 2);
    }
}
