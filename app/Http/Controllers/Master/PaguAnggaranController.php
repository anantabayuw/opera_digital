<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\PaguAnggaran;
use App\Models\RekeningBelanja;
use Illuminate\Http\Request;

class PaguAnggaranController extends Controller
{
    public function index()
    {
        $data = PaguAnggaran::with(['rekeningBelanja', 'realisasiAnggarans'])
            ->latest('tahun_anggaran')
            ->latest()
            ->get();
        $rekenings = RekeningBelanja::orderBy('kode_rekening')->get();

        return view('master.pagu_anggaran.index', compact('data', 'rekenings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun_anggaran' => 'required|digits:4',
            'rekening_belanja_id' => 'required|exists:rekening_belanjas,id',
            'jumlah_pagu' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ], [
            'tahun_anggaran.required' => 'Tahun anggaran wajib diisi.',
            'tahun_anggaran.digits' => 'Tahun anggaran harus 4 digit angka.',
            'rekening_belanja_id.required' => 'Rekening belanja wajib dipilih.',
            'rekening_belanja_id.exists' => 'Rekening belanja tidak valid.',
            'jumlah_pagu.required' => 'Jumlah PAGU wajib diisi.',
            'jumlah_pagu.numeric' => 'Jumlah PAGU harus berupa angka.',
        ]);

        PaguAnggaran::create($validated);

        return redirect()->route('master.pagu-anggaran.index')
            ->with('success', 'PAGU Anggaran berhasil ditambahkan.');
    }

    public function update(Request $request, PaguAnggaran $paguAnggaran)
    {
        $validated = $request->validate([
            'tahun_anggaran' => 'required|digits:4',
            'rekening_belanja_id' => 'required|exists:rekening_belanjas,id',
            'jumlah_pagu' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ], [
            'tahun_anggaran.required' => 'Tahun anggaran wajib diisi.',
            'tahun_anggaran.digits' => 'Tahun anggaran harus 4 digit angka.',
            'rekening_belanja_id.required' => 'Rekening belanja wajib dipilih.',
            'rekening_belanja_id.exists' => 'Rekening belanja tidak valid.',
            'jumlah_pagu.required' => 'Jumlah PAGU wajib diisi.',
            'jumlah_pagu.numeric' => 'Jumlah PAGU harus berupa angka.',
        ]);

        $paguAnggaran->update($validated);

        return redirect()->route('master.pagu-anggaran.index')
            ->with('success', 'PAGU Anggaran berhasil diperbarui.');
    }

    public function destroy(PaguAnggaran $paguAnggaran)
    {
        $paguAnggaran->delete();

        return redirect()->route('master.pagu-anggaran.index')
            ->with('success', 'PAGU Anggaran berhasil dihapus.');
    }
}
