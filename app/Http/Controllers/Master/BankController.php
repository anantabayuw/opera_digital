<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use Illuminate\Http\Request;

class BankController extends Controller
{
    public function index()
    {
        $data = Bank::withCount('rekanans')->orderBy('nama_bank', 'asc')->get();
        return view('master.bank.index', compact('data'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_bank' => 'nullable|string|max:20',
            'nama_bank' => 'required|string|max:150|unique:banks,nama_bank',
            'keterangan' => 'nullable|string',
        ], [
            'nama_bank.required' => 'Nama bank wajib diisi.',
            'nama_bank.unique' => 'Nama bank tersebut sudah terdaftar.',
            'nama_bank.max' => 'Nama bank maksimal 150 karakter.',
        ]);

        Bank::create($validated);

        return redirect()->route('master.bank.index')
            ->with('success', 'Data Master Bank berhasil ditambahkan.');
    }

    public function update(Request $request, Bank $bank)
    {
        $validated = $request->validate([
            'kode_bank' => 'nullable|string|max:20',
            'nama_bank' => 'required|string|max:150|unique:banks,nama_bank,' . $bank->id,
            'keterangan' => 'nullable|string',
        ], [
            'nama_bank.required' => 'Nama bank wajib diisi.',
            'nama_bank.unique' => 'Nama bank tersebut sudah terdaftar.',
            'nama_bank.max' => 'Nama bank maksimal 150 karakter.',
        ]);

        $bank->update($validated);

        return redirect()->route('master.bank.index')
            ->with('success', 'Data Master Bank berhasil diperbarui.');
    }

    public function destroy(Bank $bank)
    {
        if ($bank->rekanans()->count() > 0) {
            return redirect()->route('master.bank.index')
                ->with('error', 'Bank tidak dapat dihapus karena masih digunakan oleh data Pihak Rekanan.');
        }

        $bank->delete();

        return redirect()->route('master.bank.index')
            ->with('success', 'Data Master Bank berhasil dihapus.');
    }
}
