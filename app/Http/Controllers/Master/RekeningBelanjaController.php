<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\KategoriRekening;
use App\Models\RekeningBelanja;
use Illuminate\Http\Request;

class RekeningBelanjaController extends Controller
{
    public function index()
    {
        $data = RekeningBelanja::with(['kategoriRekening'])
            ->withCount('paguAnggarans')
            ->latest()
            ->get();
        $kategoriList = KategoriRekening::orderBy('nama_kategori')->get();

        return view('master.rekening_belanja.index', compact('data', 'kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_rekening' => 'required|string|max:50|unique:rekening_belanjas,kode_rekening',
            'nama_rekening' => 'required|string|max:255',
            'kategori_rekening_id' => 'nullable|exists:kategori_rekenings,id',
            'keterangan' => 'nullable|string',
        ], [
            'kode_rekening.required' => 'Kode rekening belanja wajib diisi.',
            'kode_rekening.unique' => 'Kode rekening belanja sudah digunakan.',
            'nama_rekening.required' => 'Nama rekening belanja wajib diisi.',
            'kategori_rekening_id.exists' => 'Kategori yang dipilih tidak valid.',
        ]);

        if (!empty($validated['kategori_rekening_id'])) {
            $kat = KategoriRekening::find($validated['kategori_rekening_id']);
            $validated['kategori'] = $kat ? $kat->nama_kategori : null;
        } else {
            $validated['kategori'] = null;
        }

        RekeningBelanja::create($validated);

        return redirect()->route('master.rekening-belanja.index')
            ->with('success', 'Rekening Belanja berhasil ditambahkan.');
    }

    public function update(Request $request, RekeningBelanja $rekeningBelanja)
    {
        $validated = $request->validate([
            'kode_rekening' => 'required|string|max:50|unique:rekening_belanjas,kode_rekening,' . $rekeningBelanja->id,
            'nama_rekening' => 'required|string|max:255',
            'kategori_rekening_id' => 'nullable|exists:kategori_rekenings,id',
            'keterangan' => 'nullable|string',
        ], [
            'kode_rekening.required' => 'Kode rekening belanja wajib diisi.',
            'kode_rekening.unique' => 'Kode rekening belanja sudah digunakan.',
            'nama_rekening.required' => 'Nama rekening belanja wajib diisi.',
            'kategori_rekening_id.exists' => 'Kategori yang dipilih tidak valid.',
        ]);

        if (!empty($validated['kategori_rekening_id'])) {
            $kat = KategoriRekening::find($validated['kategori_rekening_id']);
            $validated['kategori'] = $kat ? $kat->nama_kategori : null;
        } else {
            $validated['kategori'] = null;
        }

        $rekeningBelanja->update($validated);

        return redirect()->route('master.rekening-belanja.index')
            ->with('success', 'Rekening Belanja berhasil diperbarui.');
    }

    public function destroy(RekeningBelanja $rekeningBelanja)
    {
        $rekeningBelanja->delete();

        return redirect()->route('master.rekening-belanja.index')
            ->with('success', 'Rekening Belanja berhasil dihapus.');
    }
}
