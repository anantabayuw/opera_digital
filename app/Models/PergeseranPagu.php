<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PergeseranPagu extends Model
{
    use HasFactory;

    protected $table = 'pergeseran_pagus';

    protected $fillable = [
        'nomor_pergeseran',
        'tanggal_pergeseran',
        'realisasi_anggaran_id',
        'pagu_anggaran_asal_id',
        'pagu_anggaran_tujuan_id',
        'nominal_pergeseran',
        'dasar_pergeseran',
        'keterangan',
        'bukti_dokumen',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pergeseran' => 'date',
            'nominal_pergeseran' => 'decimal:2',
        ];
    }

    public function realisasiAnggaran(): BelongsTo
    {
        return $this->belongsTo(RealisasiAnggaran::class, 'realisasi_anggaran_id');
    }

    public function paguAsal(): BelongsTo
    {
        return $this->belongsTo(PaguAnggaran::class, 'pagu_anggaran_asal_id');
    }

    public function paguTujuan(): BelongsTo
    {
        return $this->belongsTo(PaguAnggaran::class, 'pagu_anggaran_tujuan_id');
    }
}
