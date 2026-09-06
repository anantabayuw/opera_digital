<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilPerusahaanController extends Controller
{
    public function index()
    {
        $profil = ProfilPerusahaan::getProfil();
        return view('master.profil.index', compact('profil'));
    }

    public function update(Request $request)
    {
        $profil = ProfilPerusahaan::getProfil();

        $validated = $request->validate([
            'nama_instansi_atas' => 'required|string|max:255',
            'nama_perusahaan' => 'required|string|max:255',
            'nama_aplikasi' => 'nullable|string|max:100',
            'alamat' => 'nullable|string|max:500',
            'no_telepon' => 'nullable|string|max:50',
            'fax' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'website' => 'nullable|string|max:100',
            'nama_ppk' => 'required|string|max:255',
            'nip_ppk' => 'nullable|string|max:50',
            'jabatan_ppk' => 'required|string|max:255',
            'kota_surat' => 'required|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ], [
            'nama_instansi_atas.required' => 'Nama instansi header atas wajib diisi.',
            'nama_perusahaan.required' => 'Nama perusahaan / instansi wajib diisi.',
            'nama_ppk.required' => 'Nama Pejabat Pembuat Komitmen (PPK) wajib diisi.',
            'jabatan_ppk.required' => 'Jabatan PPK wajib diisi.',
            'kota_surat.required' => 'Kota surat perjanjian wajib diisi.',
            'logo.image' => 'File logo harus berupa gambar valid.',
            'logo.max' => 'Ukuran file logo maksimal 2MB.',
        ]);

        if ($request->has('hapus_logo') && $request->hapus_logo == '1') {
            if ($profil->logo && Storage::disk('public')->exists($profil->logo)) {
                Storage::disk('public')->delete($profil->logo);
            }
            $validated['logo'] = null;
        } elseif ($request->hasFile('logo')) {
            if ($profil->logo && Storage::disk('public')->exists($profil->logo)) {
                Storage::disk('public')->delete($profil->logo);
            }
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $profil->update($validated);

        return redirect()->route('master.profil.index')
            ->with('success', 'Profil Perusahaan & Header Surat berhasil diperbarui.');
    }
}
