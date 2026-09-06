<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bank extends Model
{
    use HasFactory;

    protected $table = 'banks';

    protected $fillable = [
        'kode_bank',
        'nama_bank',
        'keterangan',
    ];

    public function rekanans(): HasMany
    {
        return $this->hasMany(Rekanan::class, 'bank_id');
    }
}
