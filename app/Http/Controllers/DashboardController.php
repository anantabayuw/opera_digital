<?php

namespace App\Http\Controllers;

use App\Models\Kontrak;
use App\Models\PaguAnggaran;
use App\Models\RealisasiAnggaran;
use App\Models\Rekanan;
use App\Models\RekeningBelanja;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Pastikan status kontrak tersinkronisasi
        Kontrak::forUser()->where('status', '!=', 'dibatalkan')->get()->each->updateStatusOtomatis();

        $totalPagu = (float) PaguAnggaran::forUser()->sum('jumlah_pagu');
        $totalRealisasi = (float) RealisasiAnggaran::forUser()->sum('jumlah_realisasi');
        $sisaAnggaran = $totalPagu - $totalRealisasi;
        $persenRealisasi = $totalPagu > 0 ? round(($totalRealisasi / $totalPagu) * 100, 2) : 0;

        $totalKontrak = Kontrak::forUser()->count();
        $totalKontrakNilai = (float) Kontrak::forUser()->sum('nilai_kontrak');
        $kontrakSelesai = Kontrak::forUser()->where('status', 'selesai')->count();
        $kontrakBelumSelesai = Kontrak::forUser()->where('status', 'berjalan')->count();
        $totalRekanan = Rekanan::count();
        $totalRekening = RekeningBelanja::forUser()->count();

        $recentRealisasi = RealisasiAnggaran::forUser()
            ->with(['paguAnggaran.rekeningBelanja.pptks', 'rekanan', 'kontrak'])
            ->latest('tanggal_realisasi')
            ->take(5)
            ->get();

        $recentKontrak = Kontrak::forUser()
            ->with(['rekanan', 'paguAnggaran.rekeningBelanja.pptks'])
            ->latest('tanggal_kontrak')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalPagu',
            'totalRealisasi',
            'sisaAnggaran',
            'persenRealisasi',
            'totalKontrak',
            'totalKontrakNilai',
            'kontrakSelesai',
            'kontrakBelumSelesai',
            'totalRekanan',
            'totalRekening',
            'recentRealisasi',
            'recentKontrak'
        ));
    }
}
