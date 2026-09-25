<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Pptk;
use Illuminate\Http\Request;

class PptkController extends Controller
{
    public function index()
    {
        $data = Pptk::withCount('rekeningBelanjas')->orderBy('nama', 'asc')->get();
        return view('master.pptk.index', compact('data'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'nip' => 'nullable|string|max:30',
            'keterangan' => 'nullable|string',
        ], [
            'nama.required' => 'Nama PPTK wajib diisi.',
            'nama.max' => 'Nama PPTK maksimal 150 karakter.',
            'nip.max' => 'NIP maksimal 30 karakter.',
        ]);

        Pptk::create($validated);

        return redirect()->route('master.pptk.index')
            ->with('success', 'Data Master PPTK berhasil ditambahkan.');
    }

    public function update(Request $request, Pptk $pptk)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'nip' => 'nullable|string|max:30',
            'keterangan' => 'nullable|string',
        ], [
            'nama.required' => 'Nama PPTK wajib diisi.',
            'nama.max' => 'Nama PPTK maksimal 150 karakter.',
            'nip.max' => 'NIP maksimal 30 karakter.',
        ]);

        $pptk->update($validated);

        return redirect()->route('master.pptk.index')
            ->with('success', 'Data Master PPTK berhasil diperbarui.');
    }

    public function destroy(Pptk $pptk)
    {
        $pptk->delete();

        return redirect()->route('master.pptk.index')
            ->with('success', 'Data Master PPTK berhasil dihapus.');
    }
}
