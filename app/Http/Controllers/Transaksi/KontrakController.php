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
        // Pastikan status kontrak tersinkronisasi dengan riwayat realisasi
        Kontrak::forUser()->where('status', '!=', 'dibatalkan')->get()->each->updateStatusOtomatis();

        $data = Kontrak::forUser()
            ->with(['rekanan', 'paguAnggaran.rekeningBelanja.pptks', 'realisasiAnggarans'])
            ->latest('tanggal_kontrak')
            ->get();

        return view('transaksi.kontrak.index', compact('data'));
    }

    public function create()
    {
        $nomorOtomatis = Kontrak::generateNomorKontrak();
        $rekanans = Rekanan::orderBy('nama_perusahaan')->get();
        $pagus = PaguAnggaran::forUser()
            ->with(['rekeningBelanja.pptks', 'realisasiAnggarans'])
            ->orderBy('tahun_anggaran', 'desc')
            ->latest()
            ->get();

        return view('transaksi.kontrak.create', compact('rekanans', 'pagus', 'nomorOtomatis'));
    }

    public function generateNomor(Request $request)
    {
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        $nomor = Kontrak::generateNomorKontrak($tanggal);
        return response()->json(['nomor_kontrak' => $nomor]);
    }

    public function store(Request $request)
    {
        if (empty($request->nomor_kontrak)) {
            $request->merge([
                'nomor_kontrak' => Kontrak::generateNomorKontrak($request->tanggal_kontrak)
            ]);
        }

        $rekananTipe = $request->input('rekanan_tipe', $request->filled('rekanan_id') ? 'master' : 'manual');

        $rules = [
            'nomor_kontrak' => 'required|string|max:100|unique:kontraks,nomor_kontrak',
            'tanggal_kontrak' => 'required|date',
            'pagu_anggaran_id' => 'required|exists:pagu_anggarans,id',
            'nama_pekerjaan' => 'required|string',
            'nilai_kontrak' => 'required|numeric|min:0',
            'jangka_waktu_mulai' => 'nullable|date',
            'jangka_waktu_selesai' => 'nullable|date|after_or_equal:jangka_waktu_mulai',
            'status' => 'required|in:berjalan,selesai,dibatalkan',
            'keterangan' => 'nullable|string',
        ];

        if ($rekananTipe === 'manual') {
            $rules['rekanan_nama_manual'] = 'required|string|max:255';
            $rules['rekanan_pimpinan_manual'] = 'nullable|string|max:150';
            $rules['rekanan_npwp_manual'] = 'nullable|string|max:50';
            $rules['rekanan_alamat_manual'] = 'nullable|string';
            $rules['rekanan_telepon_manual'] = 'nullable|string|max:30';
            $rules['rekanan_email_manual'] = 'nullable|string|max:100';
            $rules['rekanan_bank_manual'] = 'nullable|string|max:100';
            $rules['rekanan_rekening_manual'] = 'nullable|string|max:100';
            $rules['simpan_ke_master_rekanan'] = 'nullable|boolean';
        } else {
            $rules['rekanan_id'] = 'required|exists:rekanans,id';
        }

        $messages = [
            'nomor_kontrak.required' => 'Nomor kontrak wajib diisi.',
            'nomor_kontrak.unique' => 'Nomor kontrak sudah terdaftar.',
            'tanggal_kontrak.required' => 'Tanggal kontrak wajib diisi.',
            'rekanan_id.required' => 'Pihak rekanan master wajib dipilih.',
            'rekanan_nama_manual.required' => 'Nama rekanan / vendor (teks bebas) wajib diisi.',
            'pagu_anggaran_id.required' => 'PAGU Anggaran wajib dipilih.',
            'nama_pekerjaan.required' => 'Nama pekerjaan / kegiatan wajib diisi.',
            'nilai_kontrak.required' => 'Nilai kontrak wajib diisi.',
            'nilai_kontrak.numeric' => 'Nilai kontrak harus angka valid.',
            'jangka_waktu_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ];

        $validated = $request->validate($rules, $messages);

        if ($rekananTipe === 'manual') {
            if ($request->boolean('simpan_ke_master_rekanan')) {
                // Simpan juga ke database Master Rekanan
                $newRekanan = Rekanan::create([
                    'nama_perusahaan' => $validated['rekanan_nama_manual'],
                    'nama_pimpinan' => $validated['rekanan_pimpinan_manual'] ?? null,
                    'npwp' => $validated['rekanan_npwp_manual'] ?? null,
                    'alamat' => $validated['rekanan_alamat_manual'] ?? null,
                    'no_telepon' => $validated['rekanan_telepon_manual'] ?? null,
                    'email' => $validated['rekanan_email_manual'] ?? null,
                    'bank' => $validated['rekanan_bank_manual'] ?? null,
                    'nomor_rekening' => $validated['rekanan_rekening_manual'] ?? null,
                ]);
                $validated['rekanan_id'] = $newRekanan->id;
            } else {
                $validated['rekanan_id'] = null;
            }
        } else {
            $validated['rekanan_nama_manual'] = null;
            $validated['rekanan_pimpinan_manual'] = null;
            $validated['rekanan_npwp_manual'] = null;
            $validated['rekanan_alamat_manual'] = null;
            $validated['rekanan_telepon_manual'] = null;
            $validated['rekanan_email_manual'] = null;
            $validated['rekanan_bank_manual'] = null;
            $validated['rekanan_rekening_manual'] = null;
        }

        unset($validated['simpan_ke_master_rekanan']);

        $kontrak = Kontrak::create($validated);
        $kontrak->updateStatusOtomatis();

        return redirect()->route('transaksi.kontrak.index')
            ->with('success', 'Data Kontrak berhasil disimpan.');
    }

    public function show(Kontrak $kontrak)
    {
        $kontrak->updateStatusOtomatis();
        $kontrak->load(['rekanan', 'paguAnggaran.rekeningBelanja', 'realisasiAnggarans']);
        return view('transaksi.kontrak.show', compact('kontrak'));
    }

    public function edit(Kontrak $kontrak)
    {
        $rekanans = Rekanan::orderBy('nama_perusahaan')->get();
        $pagus = PaguAnggaran::forUser()
            ->with(['rekeningBelanja.pptks', 'realisasiAnggarans'])
            ->orderBy('tahun_anggaran', 'desc')
            ->latest()
            ->get();

        return view('transaksi.kontrak.edit', compact('kontrak', 'rekanans', 'pagus'));
    }

    public function update(Request $request, Kontrak $kontrak)
    {
        $rekananTipe = $request->input('rekanan_tipe', $request->filled('rekanan_id') ? 'master' : 'manual');

        $rules = [
            'nomor_kontrak' => 'required|string|max:100|unique:kontraks,nomor_kontrak,' . $kontrak->id,
            'tanggal_kontrak' => 'required|date',
            'pagu_anggaran_id' => 'required|exists:pagu_anggarans,id',
            'nama_pekerjaan' => 'required|string',
            'nilai_kontrak' => 'required|numeric|min:0',
            'jangka_waktu_mulai' => 'nullable|date',
            'jangka_waktu_selesai' => 'nullable|date|after_or_equal:jangka_waktu_mulai',
            'status' => 'required|in:berjalan,selesai,dibatalkan',
            'keterangan' => 'nullable|string',
        ];

        if ($rekananTipe === 'manual') {
            $rules['rekanan_nama_manual'] = 'required|string|max:255';
            $rules['rekanan_pimpinan_manual'] = 'nullable|string|max:150';
            $rules['rekanan_npwp_manual'] = 'nullable|string|max:50';
            $rules['rekanan_alamat_manual'] = 'nullable|string';
            $rules['rekanan_telepon_manual'] = 'nullable|string|max:30';
            $rules['rekanan_email_manual'] = 'nullable|string|max:100';
            $rules['rekanan_bank_manual'] = 'nullable|string|max:100';
            $rules['rekanan_rekening_manual'] = 'nullable|string|max:100';
            $rules['simpan_ke_master_rekanan'] = 'nullable|boolean';
        } else {
            $rules['rekanan_id'] = 'required|exists:rekanans,id';
        }

        $messages = [
            'nomor_kontrak.required' => 'Nomor kontrak wajib diisi.',
            'nomor_kontrak.unique' => 'Nomor kontrak sudah terdaftar.',
            'tanggal_kontrak.required' => 'Tanggal kontrak wajib diisi.',
            'rekanan_id.required' => 'Pihak rekanan master wajib dipilih.',
            'rekanan_nama_manual.required' => 'Nama rekanan / vendor (teks bebas) wajib diisi.',
            'pagu_anggaran_id.required' => 'PAGU Anggaran wajib dipilih.',
            'nama_pekerjaan.required' => 'Nama pekerjaan / kegiatan wajib diisi.',
            'nilai_kontrak.required' => 'Nilai kontrak wajib diisi.',
            'nilai_kontrak.numeric' => 'Nilai kontrak harus angka valid.',
            'jangka_waktu_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ];

        $validated = $request->validate($rules, $messages);

        if ($rekananTipe === 'manual') {
            if ($request->boolean('simpan_ke_master_rekanan')) {
                // Simpan juga ke database Master Rekanan
                $newRekanan = Rekanan::create([
                    'nama_perusahaan' => $validated['rekanan_nama_manual'],
                    'nama_pimpinan' => $validated['rekanan_pimpinan_manual'] ?? null,
                    'npwp' => $validated['rekanan_npwp_manual'] ?? null,
                    'alamat' => $validated['rekanan_alamat_manual'] ?? null,
                    'no_telepon' => $validated['rekanan_telepon_manual'] ?? null,
                    'email' => $validated['rekanan_email_manual'] ?? null,
                    'bank' => $validated['rekanan_bank_manual'] ?? null,
                    'nomor_rekening' => $validated['rekanan_rekening_manual'] ?? null,
                ]);
                $validated['rekanan_id'] = $newRekanan->id;
            } else {
                $validated['rekanan_id'] = null;
            }
        } else {
            $validated['rekanan_nama_manual'] = null;
            $validated['rekanan_pimpinan_manual'] = null;
            $validated['rekanan_npwp_manual'] = null;
            $validated['rekanan_alamat_manual'] = null;
            $validated['rekanan_telepon_manual'] = null;
            $validated['rekanan_email_manual'] = null;
            $validated['rekanan_bank_manual'] = null;
            $validated['rekanan_rekening_manual'] = null;
        }

        unset($validated['simpan_ke_master_rekanan']);

        $kontrak->update($validated);
        $kontrak->updateStatusOtomatis();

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
