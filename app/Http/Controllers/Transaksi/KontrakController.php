<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Kontrak;
use App\Models\PaguAnggaran;
use App\Models\ProfilPerusahaan;
use App\Models\Rekanan;
use Illuminate\Http\Request;

class KontrakController extends Controller
{
    public function index()
    {
        $data = Kontrak::with(['rekanan', 'paguAnggaran.rekeningBelanja', 'realisasiAnggarans'])
            ->latest('tanggal_kontrak')
            ->get();

        return view('transaksi.kontrak.index', compact('data'));
    }

    public function create()
    {
        $rekanans = Rekanan::orderBy('nama_perusahaan')->get();
        $pagus = PaguAnggaran::with('rekeningBelanja')->where('tahun_anggaran', date('Y'))->orWhere('tahun_anggaran', '2026')->get();

        return view('transaksi.kontrak.create', compact('rekanans', 'pagus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kontrak' => 'required|string|max:100|unique:kontraks,nomor_kontrak',
            'tanggal_kontrak' => 'required|date',
            'rekanan_id' => 'required|exists:rekanans,id',
            'pagu_anggaran_id' => 'required|exists:pagu_anggarans,id',
            'nama_pekerjaan' => 'required|string',
            'nilai_kontrak' => 'required|numeric|min:0',
            'jangka_waktu_mulai' => 'nullable|date',
            'jangka_waktu_selesai' => 'nullable|date|after_or_equal:jangka_waktu_mulai',
            'status' => 'required|in:berjalan,selesai,dibatalkan',
            'keterangan' => 'nullable|string',
        ], [
            'nomor_kontrak.required' => 'Nomor kontrak wajib diisi.',
            'nomor_kontrak.unique' => 'Nomor kontrak sudah terdaftar.',
            'tanggal_kontrak.required' => 'Tanggal kontrak wajib diisi.',
            'rekanan_id.required' => 'Pihak rekanan wajib dipilih.',
            'pagu_anggaran_id.required' => 'PAGU Anggaran wajib dipilih.',
            'nama_pekerjaan.required' => 'Nama pekerjaan / kegiatan wajib diisi.',
            'nilai_kontrak.required' => 'Nilai kontrak wajib diisi.',
            'nilai_kontrak.numeric' => 'Nilai kontrak harus angka valid.',
            'jangka_waktu_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        Kontrak::create($validated);

        return redirect()->route('transaksi.kontrak.index')
            ->with('success', 'Data Kontrak berhasil disimpan.');
    }

    public function show(Kontrak $kontrak)
    {
        $kontrak->load(['rekanan', 'paguAnggaran.rekeningBelanja', 'realisasiAnggarans']);
        return view('transaksi.kontrak.show', compact('kontrak'));
    }

    public function edit(Kontrak $kontrak)
    {
        $rekanans = Rekanan::orderBy('nama_perusahaan')->get();
        $pagus = PaguAnggaran::with('rekeningBelanja')->get();

        return view('transaksi.kontrak.edit', compact('kontrak', 'rekanans', 'pagus'));
    }

    public function update(Request $request, Kontrak $kontrak)
    {
        $validated = $request->validate([
            'nomor_kontrak' => 'required|string|max:100|unique:kontraks,nomor_kontrak,' . $kontrak->id,
            'tanggal_kontrak' => 'required|date',
            'rekanan_id' => 'required|exists:rekanans,id',
            'pagu_anggaran_id' => 'required|exists:pagu_anggarans,id',
            'nama_pekerjaan' => 'required|string',
            'nilai_kontrak' => 'required|numeric|min:0',
            'jangka_waktu_mulai' => 'nullable|date',
            'jangka_waktu_selesai' => 'nullable|date|after_or_equal:jangka_waktu_mulai',
            'status' => 'required|in:berjalan,selesai,dibatalkan',
            'keterangan' => 'nullable|string',
        ], [
            'nomor_kontrak.required' => 'Nomor kontrak wajib diisi.',
            'nomor_kontrak.unique' => 'Nomor kontrak sudah terdaftar.',
            'tanggal_kontrak.required' => 'Tanggal kontrak wajib diisi.',
            'rekanan_id.required' => 'Pihak rekanan wajib dipilih.',
            'pagu_anggaran_id.required' => 'PAGU Anggaran wajib dipilih.',
            'nama_pekerjaan.required' => 'Nama pekerjaan / kegiatan wajib diisi.',
            'nilai_kontrak.required' => 'Nilai kontrak wajib diisi.',
            'nilai_kontrak.numeric' => 'Nilai kontrak harus angka valid.',
            'jangka_waktu_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        $kontrak->update($validated);

        return redirect()->route('transaksi.kontrak.index')
            ->with('success', 'Data Kontrak berhasil diperbarui.');
    }

    public function destroy(Kontrak $kontrak)
    {
        $kontrak->delete();

        return redirect()->route('transaksi.kontrak.index')
            ->with('success', 'Data Kontrak berhasil dihapus.');
    }

    public function cetak(Kontrak $kontrak)
    {
        $kontrak->load(['rekanan.masterBank', 'paguAnggaran.rekeningBelanja.kategoriRekening', 'realisasiAnggarans']);
        $terbilang = $this->terbilang($kontrak->nilai_kontrak);
        $profil = ProfilPerusahaan::getProfil();

        return view('transaksi.kontrak.cetak', compact('kontrak', 'terbilang', 'profil'));
    }

    private function terbilang($nilai): string
    {
        $nilai = abs((float) $nilai);
        $huruf = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"];
        $hasil = "";

        if ($nilai < 12) {
            $hasil = " " . $huruf[(int)$nilai];
        } else if ($nilai < 20) {
            $hasil = $this->terbilang($nilai - 10) . " Belas";
        } else if ($nilai < 100) {
            $hasil = $this->terbilang((int)($nilai / 10)) . " Puluh" . $this->terbilang($nilai % 10);
        } else if ($nilai < 200) {
            $hasil = " Seratus" . $this->terbilang($nilai - 100);
        } else if ($nilai < 1000) {
            $hasil = $this->terbilang((int)($nilai / 100)) . " Ratus" . $this->terbilang($nilai % 100);
        } else if ($nilai < 2000) {
            $hasil = " Seribu" . $this->terbilang($nilai - 1000);
        } else if ($nilai < 1000000) {
            $hasil = $this->terbilang((int)($nilai / 1000)) . " Ribu" . $this->terbilang($nilai % 1000);
        } else if ($nilai < 1000000000) {
            $hasil = $this->terbilang((int)($nilai / 1000000)) . " Juta" . $this->terbilang(fmod($nilai, 1000000));
        } else if ($nilai < 1000000000000) {
            $hasil = $this->terbilang((int)($nilai / 1000000000)) . " Miliar" . $this->terbilang(fmod($nilai, 1000000000));
        } else if ($nilai < 1000000000000000) {
            $hasil = $this->terbilang((int)($nilai / 1000000000000)) . " Triliun" . $this->terbilang(fmod($nilai, 1000000000000));
        }

        return trim($hasil);
    }
}
