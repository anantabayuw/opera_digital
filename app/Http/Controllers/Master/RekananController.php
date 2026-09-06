<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\Rekanan;
use Illuminate\Http\Request;

class RekananController extends Controller
{
    public function index()
    {
        $data = Rekanan::with(['masterBank'])->withCount(['kontraks', 'realisasiAnggarans'])->latest()->get();
        $banks = Bank::orderBy('nama_bank', 'asc')->get();
        return view('master.rekanan.index', compact('data', 'banks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'nama_pimpinan' => 'nullable|string|max:150',
            'npwp' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'bank_id' => 'nullable|exists:banks,id',
            'bank' => 'nullable|string|max:100',
            'nomor_rekening' => 'nullable|string|max:100',
        ], [
            'nama_perusahaan.required' => 'Nama perusahaan rekanan wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'bank_id.exists' => 'Bank yang dipilih tidak valid.',
        ]);

        if (!empty($validated['bank_id'])) {
            $bankObj = Bank::find($validated['bank_id']);
            if ($bankObj) {
                $validated['bank'] = $bankObj->nama_bank;
            }
        } elseif (!empty($validated['bank'])) {
            $bankObj = Bank::where('nama_bank', $validated['bank'])->first();
            if ($bankObj) {
                $validated['bank_id'] = $bankObj->id;
            }
        }

        Rekanan::create($validated);

        return redirect()->route('master.rekanan.index')
            ->with('success', 'Data Pihak Rekanan berhasil ditambahkan.');
    }

    public function update(Request $request, Rekanan $rekanan)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'nama_pimpinan' => 'nullable|string|max:150',
            'npwp' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'bank_id' => 'nullable|exists:banks,id',
            'bank' => 'nullable|string|max:100',
            'nomor_rekening' => 'nullable|string|max:100',
        ], [
            'nama_perusahaan.required' => 'Nama perusahaan rekanan wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'bank_id.exists' => 'Bank yang dipilih tidak valid.',
        ]);

        if (!empty($validated['bank_id'])) {
            $bankObj = Bank::find($validated['bank_id']);
            if ($bankObj) {
                $validated['bank'] = $bankObj->nama_bank;
            }
        } elseif (!empty($validated['bank'])) {
            $bankObj = Bank::where('nama_bank', $validated['bank'])->first();
            if ($bankObj) {
                $validated['bank_id'] = $bankObj->id;
            } else {
                $validated['bank_id'] = null;
            }
        } else {
            $validated['bank_id'] = null;
            $validated['bank'] = null;
        }

        $rekanan->update($validated);

        return redirect()->route('master.rekanan.index')
            ->with('success', 'Data Pihak Rekanan berhasil diperbarui.');
    }

    public function destroy(Rekanan $rekanan)
    {
        $rekanan->delete();

        return redirect()->route('master.rekanan.index')
            ->with('success', 'Data Pihak Rekanan berhasil dihapus.');
    }
}
