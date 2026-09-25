<?php

namespace App\Http\Controllers;

use App\Models\KategoriRekening;
use App\Models\Kontrak;
use App\Models\PaguAnggaran;
use App\Models\PergeseranPagu;
use App\Models\ProfilPerusahaan;
use App\Models\RealisasiAnggaran;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    /**
     * Halaman Utama / Hub Menu Laporan
     */
    public function index()
    {
        // Rekap Statistik Keseluruhan (berdasarkan hak akses user/operator)
        $totalPagu = (float) PaguAnggaran::forUser()->sum('jumlah_pagu');
        $totalRealisasi = (float) RealisasiAnggaran::forUser()->sum('jumlah_realisasi');
        $totalSisa = $totalPagu - $totalRealisasi;
        $persenSerapan = $totalPagu > 0 ? round(($totalRealisasi / $totalPagu) * 100, 2) : 0;

        $totalKontrak = Kontrak::forUser()->count();
        $kontrakSelesai = Kontrak::forUser()->where('status', 'selesai')->count();
        $kontrakBerjalan = Kontrak::forUser()->where('status', 'berjalan')->count();
        $totalNilaiKontrak = (float) Kontrak::forUser()->sum('nilai_kontrak');

        $totalPergeseran = PergeseranPagu::count();
        $totalNominalPergeseran = (float) PergeseranPagu::sum('nominal_pergeseran');

        // Daftar tahun untuk filter cepat
        $daftarTahun = PaguAnggaran::forUser()->select('tahun_anggaran')
            ->distinct()
            ->orderBy('tahun_anggaran', 'desc')
            ->pluck('tahun_anggaran')
            ->toArray();

        if (empty($daftarTahun)) {
            $daftarTahun = [date('Y')];
        }

        return view('laporan.index', compact(
            'totalPagu',
            'totalRealisasi',
            'totalSisa',
            'persenSerapan',
            'totalKontrak',
            'kontrakSelesai',
            'kontrakBerjalan',
            'totalNilaiKontrak',
            'totalPergeseran',
            'totalNominalPergeseran',
            'daftarTahun'
        ));
    }

    /**
     * 1. Laporan Pergeseran PAGU - Tampilan Web Interaktif
     */
    public function pergeseranPagu(Request $request)
    {
        $query = PergeseranPagu::with([
            'paguAsal.rekeningBelanja',
            'paguTujuan.rekeningBelanja'
        ]);

        // Filter Tahun
        if ($request->filled('tahun')) {
            $tahun = $request->tahun;
            $query->where(function ($q) use ($tahun) {
                $q->whereYear('tanggal_pergeseran', $tahun)
                  ->orWhereHas('paguAsal', function ($sub) use ($tahun) {
                      $sub->where('tahun_anggaran', $tahun);
                  });
            });
        }

        // Filter Rentang Tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_pergeseran', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_pergeseran', '<=', $request->tanggal_selesai);
        }

        // Filter Keyword
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pergeseran', 'like', "%{$search}%")
                  ->orWhere('dasar_pergeseran', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhereHas('paguAsal.rekeningBelanja', function ($sub) use ($search) {
                      $sub->where('nama_rekening', 'like', "%{$search}%")
                          ->orWhere('kode_rekening', 'like', "%{$search}%");
                  })
                  ->orWhereHas('paguTujuan.rekeningBelanja', function ($sub) use ($search) {
                      $sub->where('nama_rekening', 'like', "%{$search}%")
                          ->orWhere('kode_rekening', 'like', "%{$search}%");
                  });
            });
        }

        $data = $query->latest('tanggal_pergeseran')->latest('id')->get();
        $totalNominal = $data->sum('nominal_pergeseran');

        $daftarTahun = PaguAnggaran::select('tahun_anggaran')
            ->distinct()
            ->orderBy('tahun_anggaran', 'desc')
            ->pluck('tahun_anggaran')
            ->toArray();

        return view('laporan.pergeseran', compact('data', 'totalNominal', 'daftarTahun'));
    }

    /**
     * 1. Laporan Pergeseran PAGU - Print Preview & PDF
     */
    public function cetakPergeseranPagu(Request $request)
    {
        $query = PergeseranPagu::with([
            'paguAsal.rekeningBelanja',
            'paguTujuan.rekeningBelanja'
        ]);

        if ($request->filled('tahun')) {
            $tahun = $request->tahun;
            $query->where(function ($q) use ($tahun) {
                $q->whereYear('tanggal_pergeseran', $tahun)
                  ->orWhereHas('paguAsal', function ($sub) use ($tahun) {
                      $sub->where('tahun_anggaran', $tahun);
                  });
            });
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_pergeseran', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_pergeseran', '<=', $request->tanggal_selesai);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pergeseran', 'like', "%{$search}%")
                  ->orWhere('dasar_pergeseran', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhereHas('paguAsal.rekeningBelanja', function ($sub) use ($search) {
                      $sub->where('nama_rekening', 'like', "%{$search}%")
                          ->orWhere('kode_rekening', 'like', "%{$search}%");
                  })
                  ->orWhereHas('paguTujuan.rekeningBelanja', function ($sub) use ($search) {
                      $sub->where('nama_rekening', 'like', "%{$search}%")
                          ->orWhere('kode_rekening', 'like', "%{$search}%");
                  });
            });
        }

        $data = $query->orderBy('tanggal_pergeseran', 'asc')->get();
        $totalNominal = $data->sum('nominal_pergeseran');
        $profil = ProfilPerusahaan::getProfil();

        return view('laporan.cetak_pergeseran', compact('data', 'totalNominal', 'profil'));
    }

    /**
     * 2. Laporan Realisasi Anggaran dan Sisanya - Tampilan Web Interaktif
     */
    public function realisasiAnggaran(Request $request)
    {
        $query = PaguAnggaran::forUser()->with([
            'rekeningBelanja.kategoriRekening',
            'rekeningBelanja.pptks',
            'realisasiAnggarans'
        ]);

        // Filter Tahun
        $tahun = $request->get('tahun', date('Y'));
        if ($tahun && $tahun !== 'semua') {
            $query->where('tahun_anggaran', $tahun);
        }

        // Filter Kategori Rekening
        if ($request->filled('kategori_id')) {
            $kategoriId = $request->kategori_id;
            $query->whereHas('rekeningBelanja', function ($q) use ($kategoriId) {
                $q->where('kategori_rekening_id', $kategoriId);
            });
        }

        // Filter Keyword
        if ($request->filled('q')) {
            $search = $request->q;
            $query->whereHas('rekeningBelanja', function ($q) use ($search) {
                $q->where('nama_rekening', 'like', "%{$search}%")
                  ->orWhere('kode_rekening', 'like', "%{$search}%");
            });
        }

        $data = $query->orderBy('tahun_anggaran', 'desc')->get();

        $totalPagu = $data->sum('jumlah_pagu');
        $totalRealisasi = $data->sum(function ($item) {
            return $item->total_realisasi;
        });
        $totalSisa = $totalPagu - $totalRealisasi;
        $persenSerapan = $totalPagu > 0 ? round(($totalRealisasi / $totalPagu) * 100, 2) : 0;

        $daftarTahun = PaguAnggaran::forUser()->select('tahun_anggaran')
            ->distinct()
            ->orderBy('tahun_anggaran', 'desc')
            ->pluck('tahun_anggaran')
            ->toArray();

        $kategoris = KategoriRekening::orderBy('nama_kategori')->get();

        return view('laporan.realisasi', compact(
            'data',
            'totalPagu',
            'totalRealisasi',
            'totalSisa',
            'persenSerapan',
            'daftarTahun',
            'kategoris',
            'tahun'
        ));
    }

    /**
     * 2. Laporan Realisasi Anggaran dan Sisanya - Print Preview & PDF
     */
    public function cetakRealisasiAnggaran(Request $request)
    {
        $query = PaguAnggaran::forUser()->with([
            'rekeningBelanja.kategoriRekening',
            'rekeningBelanja.pptks',
            'realisasiAnggarans'
        ]);

        $tahun = $request->get('tahun', date('Y'));
        if ($tahun && $tahun !== 'semua') {
            $query->where('tahun_anggaran', $tahun);
        }

        if ($request->filled('kategori_id')) {
            $kategoriId = $request->kategori_id;
            $query->whereHas('rekeningBelanja', function ($q) use ($kategoriId) {
                $q->where('kategori_rekening_id', $kategoriId);
            });
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->whereHas('rekeningBelanja', function ($q) use ($search) {
                $q->where('nama_rekening', 'like', "%{$search}%")
                  ->orWhere('kode_rekening', 'like', "%{$search}%");
            });
        }

        $data = $query->get();

        $totalPagu = $data->sum('jumlah_pagu');
        $totalRealisasi = $data->sum(function ($item) {
            return $item->total_realisasi;
        });
        $totalSisa = $totalPagu - $totalRealisasi;
        $persenSerapan = $totalPagu > 0 ? round(($totalRealisasi / $totalPagu) * 100, 2) : 0;

        $profil = ProfilPerusahaan::getProfil();

        return view('laporan.cetak_realisasi', compact(
            'data',
            'totalPagu',
            'totalRealisasi',
            'totalSisa',
            'persenSerapan',
            'profil',
            'tahun'
        ));
    }

    /**
     * 3. Laporan Kontrak Selesai dan Belum - Tampilan Web Interaktif
     */
    public function kontrak(Request $request)
    {
        $query = Kontrak::forUser()->with([
            'rekanan',
            'paguAnggaran.rekeningBelanja.pptks',
            'realisasiAnggarans'
        ]);

        // Filter Status
        $status = $request->get('status', 'semua');
        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }

        // Filter Tahun
        if ($request->filled('tahun') && $request->tahun !== 'semua') {
            $tahun = $request->tahun;
            $query->where(function ($q) use ($tahun) {
                $q->whereYear('tanggal_kontrak', $tahun)
                  ->orWhereHas('paguAnggaran', function ($sub) use ($tahun) {
                      $sub->where('tahun_anggaran', $tahun);
                  });
            });
        }

        // Filter Rentang Tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_kontrak', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_kontrak', '<=', $request->tanggal_selesai);
        }

        // Filter Keyword
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_kontrak', 'like', "%{$search}%")
                  ->orWhere('nama_pekerjaan', 'like', "%{$search}%")
                  ->orWhere('rekanan_nama_manual', 'like', "%{$search}%")
                  ->orWhereHas('rekanan', function ($sub) use ($search) {
                      $sub->where('nama_perusahaan', 'like', "%{$search}%");
                  });
            });
        }

        $data = $query->latest('tanggal_kontrak')->latest('id')->get();

        $totalNilaiKontrak = $data->sum('nilai_kontrak');
        $totalRealisasi = $data->sum(function ($item) {
            return $item->total_realisasi;
        });
        $totalSisa = $totalNilaiKontrak - $totalRealisasi;

        $countTotal = $data->count();
        $countSelesai = $data->where('status', 'selesai')->count();
        $countBerjalan = $data->where('status', 'berjalan')->count();
        $countBatal = $data->where('status', 'dibatalkan')->count();

        $daftarTahun = PaguAnggaran::forUser()->select('tahun_anggaran')
            ->distinct()
            ->orderBy('tahun_anggaran', 'desc')
            ->pluck('tahun_anggaran')
            ->toArray();

        return view('laporan.kontrak', compact(
            'data',
            'totalNilaiKontrak',
            'totalRealisasi',
            'totalSisa',
            'countTotal',
            'countSelesai',
            'countBerjalan',
            'countBatal',
            'daftarTahun',
            'status'
        ));
    }

    /**
     * 3. Laporan Kontrak Selesai dan Belum - Print Preview & PDF
     */
    public function cetakKontrak(Request $request)
    {
        $query = Kontrak::forUser()->with([
            'rekanan',
            'paguAnggaran.rekeningBelanja.pptks',
            'realisasiAnggarans'
        ]);

        $status = $request->get('status', 'semua');
        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }

        if ($request->filled('tahun') && $request->tahun !== 'semua') {
            $tahun = $request->tahun;
            $query->where(function ($q) use ($tahun) {
                $q->whereYear('tanggal_kontrak', $tahun)
                  ->orWhereHas('paguAnggaran', function ($sub) use ($tahun) {
                      $sub->where('tahun_anggaran', $tahun);
                  });
            });
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_kontrak', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_kontrak', '<=', $request->tanggal_selesai);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_kontrak', 'like', "%{$search}%")
                  ->orWhere('nama_pekerjaan', 'like', "%{$search}%")
                  ->orWhere('rekanan_nama_manual', 'like', "%{$search}%")
                  ->orWhereHas('rekanan', function ($sub) use ($search) {
                      $sub->where('nama_perusahaan', 'like', "%{$search}%");
                  });
            });
        }

        $data = $query->orderBy('tanggal_kontrak', 'asc')->get();

        $totalNilaiKontrak = $data->sum('nilai_kontrak');
        $totalRealisasi = $data->sum(function ($item) {
            return $item->total_realisasi;
        });
        $totalSisa = $totalNilaiKontrak - $totalRealisasi;

        $countTotal = $data->count();
        $countSelesai = $data->where('status', 'selesai')->count();
        $countBerjalan = $data->where('status', 'berjalan')->count();
        $countBatal = $data->where('status', 'dibatalkan')->count();

        $profil = ProfilPerusahaan::getProfil();

        return view('laporan.cetak_kontrak', compact(
            'data',
            'totalNilaiKontrak',
            'totalRealisasi',
            'totalSisa',
            'countTotal',
            'countSelesai',
            'countBerjalan',
            'countBatal',
            'profil',
            'status'
        ));
    }
}
