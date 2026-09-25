<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user is administrator.
     */
    public function isAdmin(): bool
    {
        return strtolower($this->role) === 'admin';
    }

    /**
     * Check if user is operator.
     */
    public function isOperator(): bool
    {
        return strtolower($this->role) === 'operator';
    }

    /**
     * Get human-readable role name.
     */
    public function getRoleLabelAttribute(): string
    {
        return match (strtolower($this->role)) {
            'admin' => 'Administrator',
            'operator' => 'Operator',
            default => ucfirst($this->role),
        };
    }

    /**
     * Rekening Belanja yang ditugaskan ke operator ini.
     */
    public function rekeningBelanjas(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(RekeningBelanja::class, 'operator_rekening_belanjas', 'user_id', 'rekening_belanja_id')
            ->withTimestamps();
    }

    /**
     * Dapatkan ID rekening belanja yang dimapping untuk user ini.
     * Jika admin, mengembalikan null (akses seluruh rekening tanpa batas).
     * Jika operator, mengembalikan array of ID rekening yang dimapping.
     */
    public function getAccessibleRekeningIds(): ?array
    {
        if ($this->isAdmin()) {
            return null; // Akses penuh ke semua rekening
        }

        return $this->rekeningBelanjas()->pluck('rekening_belanjas.id')->toArray();
    }
}
