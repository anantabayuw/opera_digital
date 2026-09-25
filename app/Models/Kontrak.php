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
        'rekanan_nama_manual',
        'rekanan_pimpinan_manual',
        'rekanan_npwp_manual',
        'rekanan_alamat_manual',
        'rekanan_telepon_manual',
        'rekanan_email_manual',
        'rekanan_bank_manual',
        'rekanan_rekening_manual',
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

    /**
     * Generate Nomor Kontrak / SPK otomatis sesuai format standar.
     * Format: {URUT}/SPK/OPERA/{BULAN_ROMAWI}/{TAHUN} (Contoh: 001/SPK/OPERA/IX/2026)
     */
    public static function generateNomorKontrak(?string $tanggal = null): string
    {
        $date = $tanggal ? \Carbon\Carbon::parse($tanggal) : now();
        $year = $date->format('Y');
        $month = (int) $date->format('n');

        $romanMonths = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        $romanMonth = $romanMonths[$month] ?? 'I';

        $existingInYear = self::whereYear('tanggal_kontrak', $year)->pluck('nomor_kontrak');
        $maxNumber = 0;
        foreach ($existingInYear as $no) {
            if (preg_match('/^(\d+)/', (string) $no, $matches)) {
                $maxNumber = max($maxNumber, (int) $matches[1]);
            }
        }
        $nextNumber = max($maxNumber + 1, $existingInYear->count() + 1);

        do {
            $nomor = sprintf('%03d', $nextNumber) . "/SPK/OPERA/{$romanMonth}/{$year}";
            $exists = self::where('nomor_kontrak', $nomor)->exists();
            if ($exists) {
                $nextNumber++;
            }
        } while ($exists);

        return $nomor;
    }

    public function rekanan(): BelongsTo
    {
        return $this->belongsTo(Rekanan::class, 'rekanan_id');
    }

    // Helper: Cek apakah rekanan manual (teks bebas)
    public function getIsRekananManualAttribute(): bool
    {
        return empty($this->rekanan_id) && !empty($this->rekanan_nama_manual);
    }

    // Helper: Nama Rekanan / Perusahaan
    public function getNamaRekananAttribute(): string
    {
        if ($this->rekanan_id && $this->rekanan) {
            return $this->rekanan->nama_perusahaan;
        }
        return $this->rekanan_nama_manual ?: '-';
    }

    // Helper: Nama Pimpinan / Direktur
    public function getNamaPimpinanRekananAttribute(): ?string
    {
        if ($this->rekanan_id && $this->rekanan) {
            return $this->rekanan->nama_pimpinan;
        }
        return $this->rekanan_pimpinan_manual;
    }

    // Helper: Alamat Rekanan
    public function getAlamatRekananAttribute(): ?string
    {
        if ($this->rekanan_id && $this->rekanan) {
            return $this->rekanan->alamat;
        }
        return $this->rekanan_alamat_manual;
    }

    // Helper: NPWP Rekanan
    public function getNpwpRekananAttribute(): ?string
    {
        if ($this->rekanan_id && $this->rekanan) {
            return $this->rekanan->npwp;
        }
        return $this->rekanan_npwp_manual;
    }

    // Helper: No Telepon Rekanan
    public function getTeleponRekananAttribute(): ?string
    {
        if ($this->rekanan_id && $this->rekanan) {
            return $this->rekanan->no_telepon;
        }
        return $this->rekanan_telepon_manual;
    }

    // Helper: Email Rekanan
    public function getEmailRekananAttribute(): ?string
    {
        if ($this->rekanan_id && $this->rekanan) {
            return $this->rekanan->email;
        }
        return $this->rekanan_email_manual;
    }

    // Helper: Bank Rekanan
    public function getBankRekananAttribute(): ?string
    {
        if ($this->rekanan_id && $this->rekanan) {
            return $this->rekanan->masterBank->nama_bank ?? $this->rekanan->bank;
        }
        return $this->rekanan_bank_manual;
    }

    // Helper: Nomor Rekening Rekanan
    public function getNomorRekeningRekananAttribute(): ?string
    {
        if ($this->rekanan_id && $this->rekanan) {
            return $this->rekanan->nomor_rekening;
        }
        return $this->rekanan_rekening_manual;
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

    // Helper: Update status otomatis jika total realisasi sudah lunas/mencapai nilai kontrak
    public function updateStatusOtomatis(): void
    {
        if ($this->status === 'dibatalkan') {
            return;
        }

        $totalReal = (float) $this->realisasiAnggarans()->sum('jumlah_realisasi');
        $nilaiKtr = (float) $this->nilai_kontrak;

        if ($nilaiKtr > 0 && $totalReal >= $nilaiKtr) {
            if ($this->status !== 'selesai') {
                $this->status = 'selesai';
                $this->saveQuietly();
            }
        } else {
            if ($this->status === 'selesai') {
                $this->status = 'berjalan';
                $this->saveQuietly();
            }
        }
    }

    /**
     * Scope untuk memfilter Kontrak berdasarkan hak akses user login
     */
    public function scopeForUser($query, ?User $user = null)
    {
        $user = $user ?: auth()->user();
        if (!$user || $user->isAdmin()) {
            return $query;
        }

        $accessibleIds = $user->getAccessibleRekeningIds();
        if ($accessibleIds !== null) {
            return $query->whereHas('paguAnggaran', function ($q) use ($accessibleIds) {
                $q->whereIn('rekening_belanja_id', $accessibleIds);
            });
        }

        return $query;
    }

    /**
     * Helper nama PPTK terkait
     */
    public function getNamaPptkAttribute(): string
    {
        return $this->paguAnggaran?->nama_pptk ?: '-';
    }
}
