<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pptk extends Model
{
    use HasFactory;

    protected $table = 'pptks';

    protected $fillable = [
        'nama',
        'nip',
        'keterangan',
    ];

    /**
     * Rekening belanja yang ditugaskan ke PPTK ini
     */
    public function rekeningBelanjas(): BelongsToMany
    {
        return $this->belongsToMany(RekeningBelanja::class, 'pptk_rekening_belanjas', 'pptk_id', 'rekening_belanja_id')
            ->withTimestamps();
    }
}
