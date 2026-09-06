<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\KategoriRekening;
use Illuminate\Http\Request;

class KategoriRekeningController extends Controller
{
    public function index()
    {
        $data = KategoriRekening::withCount('rekeningBelanjas')->latest()->get();
        return view('master.kategori_rekening.index', compact('data'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kategori' => 'nullable|string|max:50|unique:kategori_rekenings,kode_kategori',
            'nama_kategori' => 'required|string|max:150|unique:kategori_rekenings,nama_kategori',
            'deskripsi' => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori rekening wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori rekening sudah ada.',
            'kode_kategori.unique' => 'Kode kategori rekening sudah digunakan.',
        ]);

        KategoriRekening::create($validated);

        return redirect()->route('master.kategori-rekening.index')
            ->with('success', 'Kategori Rekening berhasil ditambahkan.');
    }

    public function update(Request $request, KategoriRekening $kategoriRekening)
    {
        $validated = $request->validate([
            'kode_kategori' => 'nullable|string|max:50|unique:kategori_rekenings,kode_kategori,' . $kategoriRekening->id,
            'nama_kategori' => 'required|string|max:150|unique:kategori_rekenings,nama_kategori,' . $kategoriRekening->id,
            'deskripsi' => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori rekening wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori rekening sudah ada.',
            'kode_kategori.unique' => 'Kode kategori rekening sudah digunakan.',
        ]);

        $kategoriRekening->update($validated);

        return redirect()->route('master.kategori-rekening.index')
            ->with('success', 'Kategori Rekening berhasil diperbarui.');
    }

    public function destroy(KategoriRekening $kategoriRekening)
    {
        // Check if has associated rekening belanjas
        if ($kategoriRekening->rekeningBelanjas()->count() > 0) {
            return redirect()->route('master.kategori-rekening.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh beberapa Rekening Belanja.');
        }

        $kategoriRekening->delete();

        return redirect()->route('master.kategori-rekening.index')
            ->with('success', 'Kategori Rekening berhasil dihapus.');
    }
}
