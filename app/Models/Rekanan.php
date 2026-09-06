<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rekanan extends Model
{
    use HasFactory;

    protected $table = 'rekanans';

    protected $fillable = [
        'nama_perusahaan',
        'nama_pimpinan',
        'npwp',
        'alamat',
        'no_telepon',
        'email',
        'bank_id',
        'bank',
        'nomor_rekening',
    ];

    public function masterBank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function kontraks(): HasMany
    {
        return $this->hasMany(Kontrak::class, 'rekanan_id');
    }

    public function realisasiAnggarans(): HasMany
    {
        return $this->hasMany(RealisasiAnggaran::class, 'rekanan_id');
    }
}
