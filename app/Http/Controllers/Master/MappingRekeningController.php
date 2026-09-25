<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\KategoriRekening;
use App\Models\MappingHistory;
use App\Models\Pptk;
use App\Models\RekeningBelanja;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MappingRekeningController extends Controller
{
    /**
     * Tampilkan halaman utama Master Mapping Rekening Belanja.
     */
    public function index(Request $request)
    {
        $pptks = Pptk::with(['rekeningBelanjas.kategoriRekening'])
            ->withCount('rekeningBelanjas')
            ->orderBy('nama', 'asc')
            ->get();

        $operators = User::where('role', 'operator')
            ->with(['rekeningBelanjas.kategoriRekening'])
            ->withCount('rekeningBelanjas')
            ->orderBy('name', 'asc')
            ->get();

        $rekeningBelanjas = RekeningBelanja::with('kategoriRekening')
            ->orderBy('kode_rekening', 'asc')
            ->get();

        $kategoris = KategoriRekening::orderBy('kode_kategori', 'asc')->get();

        $histories = MappingHistory::with('admin')
            ->orderBy('created_at', 'desc')
            ->take(100)
            ->get();

        $totalPptk = $pptks->count();
        $totalOperator = $operators->count();
        $totalRekening = $rekeningBelanjas->count();
        $totalMappedPptk = $pptks->filter(fn($p) => $p->rekening_belanjas_count > 0)->count();
        $totalMappedOperator = $operators->filter(fn($o) => $o->rekening_belanjas_count > 0)->count();

        return view('master.mapping_rekening.index', compact(
            'pptks',
            'operators',
            'rekeningBelanjas',
            'kategoris',
            'histories',
            'totalPptk',
            'totalOperator',
            'totalRekening',
            'totalMappedPptk',
            'totalMappedOperator'
        ));
    }

    /**
     * Ambil data mapping rekening untuk 1 PPTK (JSON untuk modal checklist)
     */
    public function getPptkMapping(Pptk $pptk)
    {
        $selectedIds = $pptk->rekeningBelanjas()->pluck('rekening_belanjas.id')->toArray();
        $histories = MappingHistory::with('admin')
            ->where('type', 'pptk')
            ->where('target_id', $pptk->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $pptk->id,
                'nama' => $pptk->nama,
                'nip' => $pptk->nip,
                'selected_ids' => $selectedIds,
                'selected_count' => count($selectedIds),
                'histories' => $histories,
            ]
        ]);
    }

    /**
     * Simpan mapping rekening belanja untuk PPTK
     */
    public function updatePptk(Request $request, Pptk $pptk)
    {
        $validated = $request->validate([
            'rekening_ids' => 'nullable|array',
            'rekening_ids.*' => 'exists:rekening_belanjas,id',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $rekeningIds = $validated['rekening_ids'] ?? [];
        $catatan = $validated['catatan'] ?? null;

        DB::transaction(function () use ($pptk, $rekeningIds, $catatan, $request) {
            // 1. Sync pivot table
            $pptk->rekeningBelanjas()->sync($rekeningIds);

            // 2. Snapshot assigned rekenings
            $assignedRekeningData = [];
            if (!empty($rekeningIds)) {
                $assignedRekeningData = RekeningBelanja::whereIn('id', $rekeningIds)
                    ->get(['id', 'kode_rekening', 'nama_rekening', 'kategori'])
                    ->toArray();
            }

            // 3. Catat history log
            MappingHistory::create([
                'type' => 'pptk',
                'user_id' => Auth::id(),
                'target_id' => $pptk->id,
                'target_name' => $pptk->nama,
                'action' => count($rekeningIds) > 0 ? 'update_mapping' : 'clear_mapping',
                'assigned_count' => count($rekeningIds),
                'assigned_rekenings' => $assignedRekeningData,
                'catatan' => $catatan ?: 'Pembaruan mapping rekening belanja PPTK (' . count($rekeningIds) . ' rekening dipilih)',
                'ip_address' => $request->ip(),
            ]);
        });

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Mapping Rekening Belanja untuk PPTK ' . $pptk->nama . ' berhasil disimpan.',
            ]);
        }

        return redirect()->route('master.mapping-rekening.index', ['tab' => 'pptk'])
            ->with('success', 'Mapping Rekening Belanja untuk PPTK "' . $pptk->nama . '" berhasil diperbarui.');
    }

    /**
     * Ambil data mapping rekening untuk 1 Operator (JSON untuk modal checklist)
     */
    public function getOperatorMapping(User $user)
    {
        $selectedIds = $user->rekeningBelanjas()->pluck('rekening_belanjas.id')->toArray();
        $histories = MappingHistory::with('admin')
            ->where('type', 'operator')
            ->where('target_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'selected_ids' => $selectedIds,
                'selected_count' => count($selectedIds),
                'histories' => $histories,
            ]
        ]);
    }

    /**
     * Simpan mapping rekening belanja untuk User Operator
     */
    public function updateOperator(Request $request, User $user)
    {
        $validated = $request->validate([
            'rekening_ids' => 'nullable|array',
            'rekening_ids.*' => 'exists:rekening_belanjas,id',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $rekeningIds = $validated['rekening_ids'] ?? [];
        $catatan = $validated['catatan'] ?? null;

        DB::transaction(function () use ($user, $rekeningIds, $catatan, $request) {
            // 1. Sync pivot table
            $user->rekeningBelanjas()->sync($rekeningIds);

            // 2. Snapshot assigned rekenings
            $assignedRekeningData = [];
            if (!empty($rekeningIds)) {
                $assignedRekeningData = RekeningBelanja::whereIn('id', $rekeningIds)
                    ->get(['id', 'kode_rekening', 'nama_rekening', 'kategori'])
                    ->toArray();
            }

            // 3. Catat history log
            MappingHistory::create([
                'type' => 'operator',
                'user_id' => Auth::id(),
                'target_id' => $user->id,
                'target_name' => $user->name,
                'action' => count($rekeningIds) > 0 ? 'update_mapping' : 'clear_mapping',
                'assigned_count' => count($rekeningIds),
                'assigned_rekenings' => $assignedRekeningData,
                'catatan' => $catatan ?: 'Pembaruan mapping rekening belanja Operator (' . count($rekeningIds) . ' rekening dipilih)',
                'ip_address' => $request->ip(),
            ]);
        });

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Mapping Rekening Belanja untuk Operator ' . $user->name . ' berhasil disimpan.',
            ]);
        }

        return redirect()->route('master.mapping-rekening.index', ['tab' => 'operator'])
            ->with('success', 'Mapping Rekening Belanja untuk Operator "' . $user->name . '" berhasil diperbarui.');
    }

    /**
     * Ambil detail histori mapping tunggal (JSON)
     */
    public function getHistoriDetail(MappingHistory $history)
    {
        $history->load('admin');
        return response()->json([
            'status' => 'success',
            'data' => $history,
        ]);
    }
}
