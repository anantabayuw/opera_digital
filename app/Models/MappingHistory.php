<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MappingHistory extends Model
{
    use HasFactory;

    protected $table = 'mapping_histories';

    protected $fillable = [
        'type',
        'user_id',
        'target_id',
        'target_name',
        'action',
        'assigned_count',
        'assigned_rekenings',
        'catatan',
        'ip_address',
    ];

    protected $casts = [
        'assigned_rekenings' => 'array',
        'assigned_count' => 'integer',
    ];

    /**
     * Admin yang melakukan aksi mapping
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Label tipe mapping
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'pptk' => 'PPTK',
            'operator' => 'Operator',
            default => ucfirst($this->type),
        };
    }
}
