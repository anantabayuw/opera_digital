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

    public function histori(Request $request, PaguAnggaran $paguAnggaran)
    {
        $paguAnggaran->load([
            'rekeningBelanja',
            'realisasiAnggarans' => function ($q) {
                $q->with(['kontrak', 'rekanan'])->orderBy('tanggal_realisasi', 'asc');
            },
            'kontraks' => function ($q) {
                $q->with(['rekanan', 'realisasiAnggarans'])->orderBy('tanggal_kontrak', 'desc');
            },
            'pergeseranKeluar.paguTujuan.rekeningBelanja',
            'pergeseranMasuk.paguAsal.rekeningBelanja',
        ]);

        $runningBalance = (float) $paguAnggaran->jumlah_pagu;
        $realisasiWithBalance = $paguAnggaran->realisasiAnggarans->map(function ($realisasi) use (&$runningBalance) {
            $runningBalance -= (float) $realisasi->jumlah_realisasi;
            $realisasi->sisa_setelah_realisasi = $runningBalance;
            return $realisasi;
        });

        // Kumpulkan histori pergeseran (Keluar & Masuk)
        $pergeserans = collect();
        foreach ($paguAnggaran->pergeseranKeluar as $out) {
            $pergeserans->push([
                'id' => $out->id,
                'nomor_pergeseran' => $out->nomor_pergeseran,
                'tanggal_pergeseran' => $out->tanggal_pergeseran ? $out->tanggal_pergeseran->format('d/m/Y') : '-',
                'tipe' => 'keluar',
                'nominal' => (float) $out->nominal_pergeseran,
                'pos_terkait' => '[' . ($out->paguTujuan->tahun_anggaran ?? '-') . '] ' . ($out->paguTujuan->rekeningBelanja->nama_rekening ?? '-'),
                'dasar_pergeseran' => $out->dasar_pergeseran ?? '-',
                'keterangan' => $out->keterangan ?? '-',
                'bukti_dokumen' => $out->bukti_dokumen ? asset('storage/' . $out->bukti_dokumen) : null,
            ]);
        }
        foreach ($paguAnggaran->pergeseranMasuk as $in) {
            $pergeserans->push([
                'id' => $in->id,
                'nomor_pergeseran' => $in->nomor_pergeseran,
                'tanggal_pergeseran' => $in->tanggal_pergeseran ? $in->tanggal_pergeseran->format('d/m/Y') : '-',
                'tipe' => 'masuk',
                'nominal' => (float) $in->nominal_pergeseran,
                'pos_terkait' => '[' . ($in->paguAsal->tahun_anggaran ?? '-') . '] ' . ($in->paguAsal->rekeningBelanja->nama_rekening ?? '-'),
                'dasar_pergeseran' => $in->dasar_pergeseran ?? '-',
                'keterangan' => $in->keterangan ?? '-',
                'bukti_dokumen' => $in->bukti_dokumen ? asset('storage/' . $in->bukti_dokumen) : null,
            ]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'pagu' => [
                    'id' => $paguAnggaran->id,
                    'tahun_anggaran' => $paguAnggaran->tahun_anggaran,
                    'kode_rekening' => $paguAnggaran->rekeningBelanja->kode_rekening ?? '-',
                    'nama_rekening' => $paguAnggaran->rekeningBelanja->nama_rekening ?? '-',
                    'jumlah_pagu' => (float) $paguAnggaran->jumlah_pagu,
                    'total_realisasi' => (float) $paguAnggaran->total_realisasi,
                    'sisa_anggaran' => (float) $paguAnggaran->sisa_anggaran,
                    'persentase_realisasi' => (float) $paguAnggaran->persentase_realisasi,
                    'keterangan' => $paguAnggaran->keterangan,
                ],
                'realisasis' => $realisasiWithBalance->map(function ($r) {
                    return [
                        'id' => $r->id,
                        'nomor_realisasi' => $r->nomor_realisasi,
                        'tanggal_realisasi' => $r->tanggal_realisasi ? $r->tanggal_realisasi->format('d/m/Y') : '-',
                        'jumlah_realisasi' => (float) $r->jumlah_realisasi,
                        'sisa_setelah_realisasi' => (float) $r->sisa_setelah_realisasi,
                        'jenis_pembayaran' => $r->jenis_pembayaran ?? '-',
                        'keterangan' => $r->keterangan ?? '-',
                        'kontrak' => $r->kontrak ? [
                            'id' => $r->kontrak->id,
                            'nomor_kontrak' => $r->kontrak->nomor_kontrak,
                            'nama_pekerjaan' => $r->kontrak->nama_pekerjaan,
                        ] : null,
                        'rekanan' => $r->rekanan ? $r->rekanan->nama_perusahaan : ($r->kontrak && $r->kontrak->rekanan ? $r->kontrak->rekanan->nama_perusahaan : 'Non-Kontrak / UP'),
                    ];
                }),
                'kontraks' => $paguAnggaran->kontraks->map(function ($k) {
                    return [
                        'id' => $k->id,
                        'nomor_kontrak' => $k->nomor_kontrak,
                        'tanggal_kontrak' => $k->tanggal_kontrak ? $k->tanggal_kontrak->format('d/m/Y') : '-',
                        'nama_pekerjaan' => $k->nama_pekerjaan,
                        'nilai_kontrak' => (float) $k->nilai_kontrak,
                        'status' => $k->status,
                        'rekanan' => $k->rekanan ? $k->rekanan->nama_perusahaan : '-',
                        'total_realisasi_kontrak' => (float) $k->total_realisasi,
                    ];
                }),
                'pergeserans' => $pergeserans,
            ]);
        }

        return view('master.pagu_anggaran.histori', compact('paguAnggaran', 'realisasiWithBalance', 'pergeserans'));
    }
}
