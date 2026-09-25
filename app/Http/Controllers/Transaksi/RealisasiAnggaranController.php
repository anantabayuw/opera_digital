<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\KategoriPermasalahan;
use App\Models\Kontrak;
use App\Models\PaguAnggaran;
use App\Models\RealisasiAnggaran;
use App\Models\Rekanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RealisasiAnggaranController extends Controller
{
    public function index()
    {
        $data = RealisasiAnggaran::forUser()
            ->with(['paguAnggaran.rekeningBelanja.pptks', 'kontrak', 'rekanan', 'kategoriPermasalahan'])
            ->latest('tanggal_realisasi')
            ->get();

        return view('transaksi.realisasi.index', compact('data'));
    }

    public function create()
    {
        $pagus = PaguAnggaran::forUser()->with('rekeningBelanja.pptks')->get();
        
        // Sinkronisasi status kontrak
        Kontrak::forUser()->where('status', '!=', 'dibatalkan')->get()->each->updateStatusOtomatis();

        // Hanya kontrak yang berjalan dan masih ada sisa pembayaran yang dimunculkan
        $kontraks = Kontrak::forUser()
            ->with(['rekanan', 'realisasiAnggarans', 'paguAnggaran.rekeningBelanja.pptks'])
            ->where('status', 'berjalan')
            ->get()
            ->filter(function ($ktr) {
                return $ktr->sisa_pembayaran > 0;
            });

        $rekanans = Rekanan::orderBy('nama_perusahaan')->get();
        $permasalahans = KategoriPermasalahan::orderBy('id')->get();

        return view('transaksi.realisasi.create', compact('pagus', 'kontraks', 'rekanans', 'permasalahans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_realisasi' => 'required|string|max:100|unique:realisasi_anggarans,nomor_realisasi',
            'tanggal_realisasi' => 'required|date',
            'pagu_anggaran_id' => 'required|exists:pagu_anggarans,id',
            'kontrak_id' => 'nullable|exists:kontraks,id',
            'rekanan_id' => 'nullable|exists:rekanans,id',
            'jumlah_realisasi' => 'required|numeric|min:0',
            'realisasi_fisik_persen' => 'nullable|numeric|min:0|max:100',
            'realisasi_fisik_uraian' => 'nullable|string|max:255',
            'kategori_permasalahan_id' => 'nullable|exists:kategori_permasalahans,id',
            'permasalahan' => 'nullable|string|max:100',
            'uraian_permasalahan' => 'nullable|string',
            'jenis_pembayaran' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
            'bukti_dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'nomor_realisasi.required' => 'Nomor realisasi / SP2D / BKU wajib diisi.',
            'nomor_realisasi.unique' => 'Nomor realisasi sudah digunakan.',
            'tanggal_realisasi.required' => 'Tanggal realisasi wajib diisi.',
            'pagu_anggaran_id.required' => 'PAGU Anggaran wajib dipilih.',
            'jumlah_realisasi.required' => 'Jumlah realisasi wajib diisi.',
            'jumlah_realisasi.numeric' => 'Jumlah realisasi harus berupa angka.',
            'jumlah_realisasi.min' => 'Jumlah realisasi minimal 0.',
            'realisasi_fisik_persen.numeric' => 'Persentase realisasi fisik harus angka valid.',
            'realisasi_fisik_persen.min' => 'Realisasi fisik minimal 0%.',
            'realisasi_fisik_persen.max' => 'Realisasi fisik maksimal 100%.',
            'bukti_dokumen.max' => 'Ukuran dokumen maksimal 5MB.',
        ]);

        if ($request->hasFile('bukti_dokumen')) {
            $path = $request->file('bukti_dokumen')->store('bukti_realisasi', 'public');
            $validated['bukti_dokumen'] = $path;
        }

        // If kontrak selected, auto assign rekanan if empty
        if (!empty($validated['kontrak_id']) && empty($validated['rekanan_id'])) {
            $kontrak = Kontrak::find($validated['kontrak_id']);
            if ($kontrak) {
                $validated['rekanan_id'] = $kontrak->rekanan_id;
            }
        }

        // Auto assign nama permasalahan from kategori_permasalahan_id if empty
        if (!empty($validated['kategori_permasalahan_id']) && empty($validated['permasalahan'])) {
            $kat = KategoriPermasalahan::find($validated['kategori_permasalahan_id']);
            if ($kat) {
                $validated['permasalahan'] = $kat->nama_permasalahan;
            }
        }

        $realisasi = RealisasiAnggaran::create($validated);

        if (!empty($validated['kontrak_id'])) {
            $kontrak = Kontrak::find($validated['kontrak_id']);
            $kontrak?->updateStatusOtomatis();
        }

        return redirect()->route('transaksi.realisasi.index')
            ->with('success', 'Transaksi Realisasi Anggaran berhasil disimpan.');
    }

    public function show(RealisasiAnggaran $realisasi)
    {
        $realisasi->load(['paguAnggaran.rekeningBelanja', 'kontrak.rekanan', 'rekanan', 'kategoriPermasalahan']);
        return view('transaksi.realisasi.show', compact('realisasi'));
    }

    public function edit(RealisasiAnggaran $realisasi)
    {
        $pagus = PaguAnggaran::forUser()->with('rekeningBelanja.pptks')->get();

        // Sinkronisasi status kontrak
        Kontrak::forUser()->where('status', '!=', 'dibatalkan')->get()->each->updateStatusOtomatis();

        // Tampilkan kontrak yang berjalan (sisa > 0) ATAU kontrak yang sedang terpilih di data realisasi ini
        $kontraks = Kontrak::forUser()
            ->with(['rekanan', 'realisasiAnggarans', 'paguAnggaran.rekeningBelanja.pptks'])
            ->where(function ($query) use ($realisasi) {
                $query->where('status', 'berjalan');
                if ($realisasi->kontrak_id) {
                    $query->orWhere('id', $realisasi->kontrak_id);
                }
            })
            ->get()
            ->filter(function ($ktr) use ($realisasi) {
                return $ktr->id == $realisasi->kontrak_id || $ktr->sisa_pembayaran > 0;
            });

        $rekanans = Rekanan::orderBy('nama_perusahaan')->get();
        $permasalahans = KategoriPermasalahan::orderBy('id')->get();

        return view('transaksi.realisasi.edit', compact('realisasi', 'pagus', 'kontraks', 'rekanans', 'permasalahans'));
    }

    public function update(Request $request, RealisasiAnggaran $realisasi)
    {
        $validated = $request->validate([
            'nomor_realisasi' => 'required|string|max:100|unique:realisasi_anggarans,nomor_realisasi,' . $realisasi->id,
            'tanggal_realisasi' => 'required|date',
            'pagu_anggaran_id' => 'required|exists:pagu_anggarans,id',
            'kontrak_id' => 'nullable|exists:kontraks,id',
            'rekanan_id' => 'nullable|exists:rekanans,id',
            'jumlah_realisasi' => 'required|numeric|min:0',
            'realisasi_fisik_persen' => 'nullable|numeric|min:0|max:100',
            'realisasi_fisik_uraian' => 'nullable|string|max:255',
            'kategori_permasalahan_id' => 'nullable|exists:kategori_permasalahans,id',
            'permasalahan' => 'nullable|string|max:100',
            'uraian_permasalahan' => 'nullable|string',
            'jenis_pembayaran' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
            'bukti_dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'nomor_realisasi.required' => 'Nomor realisasi / SP2D / BKU wajib diisi.',
            'nomor_realisasi.unique' => 'Nomor realisasi sudah digunakan.',
            'tanggal_realisasi.required' => 'Tanggal realisasi wajib diisi.',
            'pagu_anggaran_id.required' => 'PAGU Anggaran wajib dipilih.',
            'jumlah_realisasi.required' => 'Jumlah realisasi wajib diisi.',
            'jumlah_realisasi.numeric' => 'Jumlah realisasi harus berupa angka.',
            'jumlah_realisasi.min' => 'Jumlah realisasi minimal 0.',
            'realisasi_fisik_persen.numeric' => 'Persentase realisasi fisik harus angka valid.',
            'realisasi_fisik_persen.min' => 'Realisasi fisik minimal 0%.',
            'realisasi_fisik_persen.max' => 'Realisasi fisik maksimal 100%.',
            'bukti_dokumen.max' => 'Ukuran dokumen maksimal 5MB.',
        ]);

        if ($request->hasFile('bukti_dokumen')) {
            if ($realisasi->bukti_dokumen && Storage::disk('public')->exists($realisasi->bukti_dokumen)) {
                Storage::disk('public')->delete($realisasi->bukti_dokumen);
            }
            $path = $request->file('bukti_dokumen')->store('bukti_realisasi', 'public');
            $validated['bukti_dokumen'] = $path;
        }

        if (!empty($validated['kontrak_id']) && empty($validated['rekanan_id'])) {
            $kontrak = Kontrak::find($validated['kontrak_id']);
            if ($kontrak) {
                $validated['rekanan_id'] = $kontrak->rekanan_id;
            }
        }

        // Auto assign nama permasalahan from kategori_permasalahan_id if empty
        if (!empty($validated['kategori_permasalahan_id']) && empty($validated['permasalahan'])) {
            $kat = KategoriPermasalahan::find($validated['kategori_permasalahan_id']);
            if ($kat) {
                $validated['permasalahan'] = $kat->nama_permasalahan;
            }
        }

        $oldKontrakId = $realisasi->kontrak_id;

        $realisasi->update($validated);

        if (!empty($validated['kontrak_id'])) {
            Kontrak::find($validated['kontrak_id'])?->updateStatusOtomatis();
        }
        if ($oldKontrakId && $oldKontrakId != ($validated['kontrak_id'] ?? null)) {
            Kontrak::find($oldKontrakId)?->updateStatusOtomatis();
        }

        return redirect()->route('transaksi.realisasi.index')
            ->with('success', 'Transaksi Realisasi Anggaran berhasil diperbarui.');
    }

    public function destroy(RealisasiAnggaran $realisasi)
    {
        $kontrakId = $realisasi->kontrak_id;

        if ($realisasi->bukti_dokumen && Storage::disk('public')->exists($realisasi->bukti_dokumen)) {
            Storage::disk('public')->delete($realisasi->bukti_dokumen);
        }

        $realisasi->delete();

        if ($kontrakId) {
            Kontrak::find($kontrakId)?->updateStatusOtomatis();
        }

        return redirect()->route('transaksi.realisasi.index')
            ->with('success', 'Transaksi Realisasi Anggaran berhasil dihapus.');
    }
}
