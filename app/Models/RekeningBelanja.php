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

    public function pptks(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Pptk::class, 'pptk_rekening_belanjas', 'rekening_belanja_id', 'pptk_id')
            ->withTimestamps();
    }

    public function operators(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class, 'operator_rekening_belanjas', 'rekening_belanja_id', 'user_id')
            ->withTimestamps();
    }

    /**
     * Scope untuk memfilter rekening berdasarkan hak akses user login
     */
    public function scopeForUser($query, ?User $user = null)
    {
        $user = $user ?: auth()->user();
        if (!$user || $user->isAdmin()) {
            return $query;
        }

        $accessibleIds = $user->getAccessibleRekeningIds();
        if ($accessibleIds !== null) {
            return $query->whereIn('id', $accessibleIds);
        }

        return $query;
    }

    /**
     * Nama PPTK penanggung jawab rekening belanja ini
     */
    public function getNamaPptkAttribute(): string
    {
        if ($this->relationLoaded('pptks')) {
            $names = $this->pptks->pluck('nama')->filter()->all();
        } else {
            $names = $this->pptks()->pluck('nama')->filter()->all();
        }
        return !empty($names) ? implode(', ', $names) : '-';
    }
}
