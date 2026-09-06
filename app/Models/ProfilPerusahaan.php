<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    use HasFactory;

    protected $table = 'profil_perusahaans';

    protected $fillable = [
        'nama_instansi_atas',
        'nama_perusahaan',
        'nama_aplikasi',
        'alamat',
        'no_telepon',
        'fax',
        'email',
        'website',
        'nama_ppk',
        'nip_ppk',
        'jabatan_ppk',
        'kota_surat',
        'logo',
    ];

    /**
     * Get the single active profile record or create a default one.
     */
    public static function getProfil(): self
    {
        $profil = self::first();

        if (!$profil) {
            $profil = self::create([
                'nama_instansi_atas' => 'PEMERINTAH REPUBLIK INDONESIA',
                'nama_perusahaan' => 'SISTEM INFORMASI MONITORING REALISASI ANGGARAN (OPERA DIGITAL)',
                'nama_aplikasi' => 'OPERA DIGITAL',
                'alamat' => 'Gedung Perkantoran Pemerintah, Jl. Protokol No. 12, Jakarta Pusat 10110',
                'no_telepon' => '(021) 555-0199',
                'fax' => '(021) 555-0198',
                'email' => 'info@opera.digital',
                'website' => 'www.opera.digital',
                'nama_ppk' => 'Ir. H. AHMAD FAUZI, M.M., M.Kom.',
                'nip_ppk' => '19850612 201001 1 008',
                'jabatan_ppk' => 'Pejabat Pembuat Komitmen (PPK)',
                'kota_surat' => 'Jakarta',
            ]);
        }

        return $profil;
    }
}
