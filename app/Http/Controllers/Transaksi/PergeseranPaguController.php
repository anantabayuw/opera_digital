<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\PaguAnggaran;
use App\Models\PergeseranPagu;
use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PergeseranPaguController extends Controller
{
    public function index()
    {
        $data = PergeseranPagu::with([
            'paguAsal.rekeningBelanja',
            'paguTujuan.rekeningBelanja'
        ])
        ->latest('tanggal_pergeseran')
        ->latest('id')
        ->get();

        return view('transaksi.pergeseran.index', compact('data'));
    }

    public function create()
    {
        $pagus = PaguAnggaran::with(['rekeningBelanja', 'realisasiAnggarans'])
            ->orderBy('tahun_anggaran', 'desc')
            ->latest('id')
            ->get();

        return view('transaksi.pergeseran.create', compact('pagus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_pergeseran' => 'required|string|max:100|unique:pergeseran_pagus,nomor_pergeseran',
            'tanggal_pergeseran' => 'required|date',
            'pagu_anggaran_asal_id' => 'required|exists:pagu_anggarans,id|different:pagu_anggaran_tujuan_id',
            'pagu_anggaran_tujuan_id' => 'required|exists:pagu_anggarans,id|different:pagu_anggaran_asal_id',
            'nominal_pergeseran' => 'required|numeric|min:1',
            'dasar_pergeseran' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'bukti_dokumen' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'nomor_pergeseran.required' => 'Nomor pergeseran / SK wajib diisi.',
            'nomor_pergeseran.unique' => 'Nomor pergeseran sudah pernah digunakan.',
            'tanggal_pergeseran.required' => 'Tanggal pergeseran wajib diisi.',
            'pagu_anggaran_asal_id.required' => 'PAGU Sumber (Asal) wajib dipilih.',
            'pagu_anggaran_asal_id.different' => 'PAGU Sumber dan PAGU Tujuan tidak boleh sama.',
            'pagu_anggaran_tujuan_id.required' => 'PAGU Penerima (Tujuan) wajib dipilih.',
            'pagu_anggaran_tujuan_id.different' => 'PAGU Tujuan dan PAGU Sumber tidak boleh sama.',
            'nominal_pergeseran.required' => 'Nominal pergeseran wajib diisi.',
            'nominal_pergeseran.min' => 'Nominal pergeseran minimal Rp 1.',
            'bukti_dokumen.required' => 'Dokumen bukti pendukung (SK / Nota Dinas / Memo Intern) wajib diunggah.',
            'bukti_dokumen.file' => 'File bukti dokumen tidak valid.',
            'bukti_dokumen.mimes' => 'Format file dokumen harus berupa PDF, JPG, JPEG, atau PNG.',
            'bukti_dokumen.max' => 'Ukuran file dokumen maksimal 5MB.',
        ]);

        $nominal = (float) $validated['nominal_pergeseran'];

        DB::transaction(function () use ($request, $validated, $nominal) {
            $paguAsal = PaguAnggaran::findOrFail($validated['pagu_anggaran_asal_id']);
            $paguTujuan = PaguAnggaran::findOrFail($validated['pagu_anggaran_tujuan_id']);

            // Cek apakah sisa anggaran pada PAGU asal mencukupi
            if ($paguAsal->sisa_anggaran < $nominal) {
                throw ValidationException::withMessages([
                    'nominal_pergeseran' => 'Nominal pergeseran (Rp ' . number_format($nominal, 0, ',', '.') . ') melebihi sisa anggaran PAGU Sumber yang tersedia (Rp ' . number_format($paguAsal->sisa_anggaran, 0, ',', '.') . ').'
                ]);
            }

            if ($request->hasFile('bukti_dokumen')) {
                $path = $request->file('bukti_dokumen')->store('bukti_pergeseran', 'public');
                $validated['bukti_dokumen'] = $path;
            }

            // Kurangi saldo PAGU Asal
            $paguAsal->jumlah_pagu -= $nominal;
            $paguAsal->save();

            // Tambah saldo PAGU Tujuan
            $paguTujuan->jumlah_pagu += $nominal;
            $paguTujuan->save();

            PergeseranPagu::create($validated);
        });

        return redirect()->route('transaksi.pergeseran-pagu.index')
            ->with('success', 'Transaksi Pergeseran PAGU Anggaran berhasil disimpan.');
    }

    public function show(PergeseranPagu $pergeseranPagu)
    {
        $pergeseranPagu->load([
            'paguAsal.rekeningBelanja',
            'paguTujuan.rekeningBelanja'
        ]);

        return view('transaksi.pergeseran.show', compact('pergeseranPagu'));
    }

    public function edit(PergeseranPagu $pergeseranPagu)
    {
        $pagus = PaguAnggaran::with(['rekeningBelanja', 'realisasiAnggarans'])
            ->orderBy('tahun_anggaran', 'desc')
            ->latest('id')
            ->get();

        return view('transaksi.pergeseran.edit', compact('pergeseranPagu', 'pagus'));
    }

    public function update(Request $request, PergeseranPagu $pergeseranPagu)
    {
        $validated = $request->validate([
            'nomor_pergeseran' => 'required|string|max:100|unique:pergeseran_pagus,nomor_pergeseran,' . $pergeseranPagu->id,
            'tanggal_pergeseran' => 'required|date',
            'pagu_anggaran_asal_id' => 'required|exists:pagu_anggarans,id|different:pagu_anggaran_tujuan_id',
            'pagu_anggaran_tujuan_id' => 'required|exists:pagu_anggarans,id|different:pagu_anggaran_asal_id',
            'nominal_pergeseran' => 'required|numeric|min:1',
            'dasar_pergeseran' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'bukti_dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'nomor_pergeseran.required' => 'Nomor pergeseran / SK wajib diisi.',
            'nomor_pergeseran.unique' => 'Nomor pergeseran sudah pernah digunakan.',
            'tanggal_pergeseran.required' => 'Tanggal pergeseran wajib diisi.',
            'pagu_anggaran_asal_id.required' => 'PAGU Sumber (Asal) wajib dipilih.',
            'pagu_anggaran_asal_id.different' => 'PAGU Sumber dan PAGU Tujuan tidak boleh sama.',
            'pagu_anggaran_tujuan_id.required' => 'PAGU Penerima (Tujuan) wajib dipilih.',
            'pagu_anggaran_tujuan_id.different' => 'PAGU Tujuan dan PAGU Sumber tidak boleh sama.',
            'nominal_pergeseran.required' => 'Nominal pergeseran wajib diisi.',
            'nominal_pergeseran.min' => 'Nominal pergeseran minimal Rp 1.',
            'bukti_dokumen.max' => 'Ukuran file dokumen maksimal 5MB.',
        ]);

        $newNominal = (float) $validated['nominal_pergeseran'];
        $oldNominal = (float) $pergeseranPagu->nominal_pergeseran;

        DB::transaction(function () use ($request, $validated, $pergeseranPagu, $newNominal, $oldNominal) {
            // 1. Revert alokasi lama
            $oldPaguAsal = PaguAnggaran::findOrFail($pergeseranPagu->pagu_anggaran_asal_id);
            $oldPaguTujuan = PaguAnggaran::findOrFail($pergeseranPagu->pagu_anggaran_tujuan_id);

            $oldPaguAsal->jumlah_pagu += $oldNominal;
            $oldPaguAsal->save();

            $oldPaguTujuan->jumlah_pagu -= $oldNominal;
            $oldPaguTujuan->save();

            // 2. Cek alokasi baru
            $newPaguAsal = PaguAnggaran::findOrFail($validated['pagu_anggaran_asal_id']);
            $newPaguTujuan = PaguAnggaran::findOrFail($validated['pagu_anggaran_tujuan_id']);

            if ($newPaguAsal->sisa_anggaran < $newNominal) {
                throw ValidationException::withMessages([
                    'nominal_pergeseran' => 'Nominal pergeseran baru (Rp ' . number_format($newNominal, 0, ',', '.') . ') melebihi sisa anggaran PAGU Sumber (Rp ' . number_format($newPaguAsal->sisa_anggaran, 0, ',', '.') . ').'
                ]);
            }

            if ($request->hasFile('bukti_dokumen')) {
                if ($pergeseranPagu->bukti_dokumen && Storage::disk('public')->exists($pergeseranPagu->bukti_dokumen)) {
                    Storage::disk('public')->delete($pergeseranPagu->bukti_dokumen);
                }
                $path = $request->file('bukti_dokumen')->store('bukti_pergeseran', 'public');
                $validated['bukti_dokumen'] = $path;
            }

            // 3. Terapkan alokasi baru
            $newPaguAsal->jumlah_pagu -= $newNominal;
            $newPaguAsal->save();

            $newPaguTujuan->jumlah_pagu += $newNominal;
            $newPaguTujuan->save();

            $pergeseranPagu->update($validated);
        });

        return redirect()->route('transaksi.pergeseran-pagu.index')
            ->with('success', 'Data Pergeseran PAGU Anggaran berhasil diperbarui.');
    }

    public function destroy(PergeseranPagu $pergeseranPagu)
    {
        DB::transaction(function () use ($pergeseranPagu) {
            $nominal = (float) $pergeseranPagu->nominal_pergeseran;

            // Kembalikan dana ke PAGU Asal
            $paguAsal = PaguAnggaran::find($pergeseranPagu->pagu_anggaran_asal_id);
            if ($paguAsal) {
                $paguAsal->jumlah_pagu += $nominal;
                $paguAsal->save();
            }

            // Kurangi kembali dari PAGU Tujuan
            $paguTujuan = PaguAnggaran::find($pergeseranPagu->pagu_anggaran_tujuan_id);
            if ($paguTujuan) {
                $paguTujuan->jumlah_pagu -= $nominal;
                $paguTujuan->save();
            }

            if ($pergeseranPagu->bukti_dokumen && Storage::disk('public')->exists($pergeseranPagu->bukti_dokumen)) {
                Storage::disk('public')->delete($pergeseranPagu->bukti_dokumen);
            }

            $pergeseranPagu->delete();
        });

        return redirect()->route('transaksi.pergeseran-pagu.index')
            ->with('success', 'Data Pergeseran PAGU berhasil dihapus dan saldo PAGU telah dikembalikan.');
    }

    public function cetak(PergeseranPagu $pergeseranPagu)
    {
        $pergeseranPagu->load([
            'paguAsal.rekeningBelanja',
            'paguTujuan.rekeningBelanja'
        ]);
        $profil = ProfilPerusahaan::getProfil();

        return view('transaksi.pergeseran.cetak', compact('pergeseranPagu', 'profil'));
    }
}
