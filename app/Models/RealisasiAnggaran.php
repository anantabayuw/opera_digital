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
        'kategori_permasalahan_id',
        'permasalahan',
        'uraian_permasalahan',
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

    public function kategoriPermasalahan(): BelongsTo
    {
        return $this->belongsTo(KategoriPermasalahan::class, 'kategori_permasalahan_id');
    }

    public function pergeseranPagu()
    {
        return $this->hasOne(PergeseranPagu::class, 'realisasi_anggaran_id');
    }

    public function syncPergeseranOtomatis(): void
    {
        // Jika tidak terkait kontrak
        if (!$this->kontrak_id) {
            PergeseranPagu::where('realisasi_anggaran_id', $this->id)->delete();
            return;
        }

        $kontrak = $this->kontrak ?? Kontrak::find($this->kontrak_id);
        if (!$kontrak || !$kontrak->pagu_anggaran_id) {
            PergeseranPagu::where('realisasi_anggaran_id', $this->id)->delete();
            return;
        }

        // Jika PAGU pembebanan realisasi BEDA dengan PAGU asli kontrak (mengambil dari rekening lain)
        if ($this->pagu_anggaran_id != $kontrak->pagu_anggaran_id) {
            $paguAsal = PaguAnggaran::find($this->pagu_anggaran_id);
            $paguTujuan = PaguAnggaran::find($kontrak->pagu_anggaran_id);

            $nomorPergeseran = 'PGS/' . str_replace(['/', '\\', ' '], '-', $this->nomor_realisasi);

            $pergeseran = PergeseranPagu::firstOrNew(['realisasi_anggaran_id' => $this->id]);
            $pergeseran->nomor_pergeseran = $nomorPergeseran;
            $pergeseran->tanggal_pergeseran = $this->tanggal_realisasi;
            $pergeseran->pagu_anggaran_asal_id = $this->pagu_anggaran_id; // Pos PAGU yang diambil dananya
            $pergeseran->pagu_anggaran_tujuan_id = $kontrak->pagu_anggaran_id; // Pos PAGU asli kontrak
            $pergeseran->nominal_pergeseran = $this->jumlah_realisasi;
            $pergeseran->dasar_pergeseran = 'Realisasi ' . $this->nomor_realisasi . ' (Pembebanan Lintas PAGU)';
            $pergeseran->keterangan = 'Pergeseran Otomatis: Pencairan dana pekerjaan "' . $kontrak->nama_pekerjaan . '" (' . $kontrak->nomor_kontrak . ') dibebankan ke rekening ' . ($paguAsal->rekeningBelanja->nama_rekening ?? '-');
            $pergeseran->bukti_dokumen = $this->bukti_dokumen;
            $pergeseran->save();
        } else {
            // Jika pagu sama (sesuai pagu asli kontrak), hapus data pergeseran jika sebelumnya ada
            PergeseranPagu::where('realisasi_anggaran_id', $this->id)->delete();
        }
    }

    protected static function booted(): void
    {
        static::saved(function (RealisasiAnggaran $realisasi) {
            if ($realisasi->kontrak_id) {
                $realisasi->kontrak?->updateStatusOtomatis();
            }
            if ($realisasi->isDirty('kontrak_id') && $realisasi->getOriginal('kontrak_id')) {
                $oldKontrak = Kontrak::find($realisasi->getOriginal('kontrak_id'));
                $oldKontrak?->updateStatusOtomatis();
            }

            // Sinkronisasi pergeseran otomatis jika mengambil dari pagu lain
            $realisasi->syncPergeseranOtomatis();
        });

        static::deleted(function (RealisasiAnggaran $realisasi) {
            if ($realisasi->kontrak_id) {
                $realisasi->kontrak?->updateStatusOtomatis();
            }

            // Hapus data pergeseran otomatis jika realisasi dihapus
            PergeseranPagu::where('realisasi_anggaran_id', $realisasi->id)->delete();
        });
    }

    /**
     * Scope untuk memfilter Realisasi berdasarkan hak akses user login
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
