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
        $totalPagu = PaguAnggaran::sum('jumlah_pagu');
        $totalRealisasi = RealisasiAnggaran::sum('jumlah_realisasi');
        $sisaAnggaran = $totalPagu - $totalRealisasi;
        $persenRealisasi = $totalPagu > 0 ? round(($totalRealisasi / $totalPagu) * 100, 2) : 0;

        $totalKontrak = Kontrak::count();
        $totalKontrakNilai = Kontrak::sum('nilai_kontrak');
        $totalRekanan = Rekanan::count();
        $totalRekening = RekeningBelanja::count();

        $recentRealisasi = RealisasiAnggaran::with(['paguAnggaran.rekeningBelanja', 'rekanan', 'kontrak'])
            ->latest('tanggal_realisasi')
            ->take(5)
            ->get();

        $recentKontrak = Kontrak::with(['rekanan', 'paguAnggaran.rekeningBelanja'])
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
            'totalRekanan',
            'totalRekening',
            'recentRealisasi',
            'recentKontrak'
        ));
    }
}
