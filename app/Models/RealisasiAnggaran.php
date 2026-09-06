<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RealisasiAnggaran extends Model
{
    use HasFactory;

    protected $table = 'realisasi_anggarans';

    protected $fillable = [
        'nomor_realisasi',
        'tanggal_realisasi',
        'pagu_anggaran_id',
        'kontrak_id',
        'rekanan_id',
        'jumlah_realisasi',
        'realisasi_fisik_persen',
        'realisasi_fisik_uraian',
        'jenis_pembayaran',
        'keterangan',
        'bukti_dokumen',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_realisasi' => 'date',
            'jumlah_realisasi' => 'decimal:2',
            'realisasi_fisik_persen' => 'decimal:2',
        ];
    }

    public function paguAnggaran(): BelongsTo
    {
        return $this->belongsTo(PaguAnggaran::class, 'pagu_anggaran_id');
    }

    public function kontrak(): BelongsTo
    {
        return $this->belongsTo(Kontrak::class, 'kontrak_id');
    }

    public function rekanan(): BelongsTo
    {
        return $this->belongsTo(Rekanan::class, 'rekanan_id');
    }
}
