@extends('layouts.app')

@section('title', 'Master Mapping Rekening Belanja')

@section('content')
<div class="container-fluid p-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Master Mapping Rekening Belanja</h4>
            <p class="text-muted small mb-0">Kelola alokasi dan pemetaan Rekening Belanja untuk PPTK dan Operator Anggaran</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('master.pptk.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-user-tie me-1"></i> Data PPTK
            </a>
            <a href="{{ route('master.user.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-users me-1"></i> Data Operator
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card-custom h-100 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center bg-primary-subtle text-primary" style="width: 50px; height: 50px; font-size: 22px;">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">PPTK Ter-mapping</div>
                        <h4 class="fw-bold text-primary mb-0">
                            {{ $totalMappedPptk }} <span class="fs-6 fw-normal text-muted">/ {{ $totalPptk }} PPTK</span>
                        </h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card-custom h-100 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center bg-info-subtle text-info" style="width: 50px; height: 50px; font-size: 22px;">
                        <i class="fa-solid fa-user-gear"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Operator Ter-mapping</div>
                        <h4 class="fw-bold text-info mb-0">
                            {{ $totalMappedOperator }} <span class="fs-6 fw-normal text-muted">/ {{ $totalOperator }} Operator</span>
                        </h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card-custom h-100 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center bg-success-subtle text-success" style="width: 50px; height: 50px; font-size: 22px;">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Total Rekening Belanja</div>
                        <h4 class="fw-bold text-success mb-0">{{ $totalRekening }} <span class="fs-6 fw-normal text-muted">Rekening</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="card-custom mb-4">
        <div class="card-custom-body p-2">
            <ul class="nav nav-pills nav-fill gap-2" id="mappingTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ request('tab') !== 'operator' && request('tab') !== 'histori' ? 'active' : '' }} fw-semibold py-2 d-flex align-items-center justify-content-center gap-2" id="tab-pptk-btn" data-bs-toggle="pill" data-bs-target="#tab-pptk" type="button" role="tab" aria-controls="tab-pptk" aria-selected="true">
                        <i class="fa-solid fa-user-tie"></i>
                        <span>Mapping PPTK</span>
                        <span class="badge bg-primary rounded-pill">{{ $totalPptk }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ request('tab') === 'operator' ? 'active' : '' }} fw-semibold py-2 d-flex align-items-center justify-content-center gap-2" id="tab-operator-btn" data-bs-toggle="pill" data-bs-target="#tab-operator" type="button" role="tab" aria-controls="tab-operator" aria-selected="false">
                        <i class="fa-solid fa-user-gear"></i>
                        <span>Mapping Operator</span>
                        <span class="badge bg-info text-dark rounded-pill">{{ $totalOperator }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ request('tab') === 'histori' ? 'active' : '' }} fw-semibold py-2 d-flex align-items-center justify-content-center gap-2" id="tab-histori-btn" data-bs-toggle="pill" data-bs-target="#tab-histori" type="button" role="tab" aria-controls="tab-histori" aria-selected="false">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>Log Riwayat Catatan</span>
                        <span class="badge bg-secondary rounded-pill">{{ $histories->count() }}</span>
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <!-- Tab Contents -->
    <div class="tab-content" id="mappingTabsContent">
        <!-- 1. TAB MAPPING PPTK -->
        <div class="tab-pane fade {{ request('tab') !== 'operator' && request('tab') !== 'histori' ? 'show active' : '' }}" id="tab-pptk" role="tabpanel" aria-labelledby="tab-pptk-btn">
            <div class="card-custom">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="fa-solid fa-user-tie text-primary me-2"></i> Daftar Pemetaan Rekening Belanja per PPTK
                        </h6>
                        <span class="text-muted small">1 PPTK dapat membawahi satu atau lebih Rekening Belanja kegiatan.</span>
                    </div>
                </div>
                <div class="card-custom-body">
                    <div class="table-responsive">
                        <table class="table table-hover datatable align-middle w-100">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="30%">Nama PPTK & NIP</th>
                                    <th width="15%" class="text-center">Jumlah Rekening</th>
                                    <th width="35%">Daftar Rekening Belanja Terpilih</th>
                                    <th width="15%" class="text-center">Aksi Mapping</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pptks as $index => $pptk)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $pptk->nama }}</div>
                                            @if($pptk->nip)
                                                <div class="text-muted small font-monospace">NIP: {{ $pptk->nip }}</div>
                                            @else
                                                <div class="text-muted small fst-italic">NIP: Belum diisi</div>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($pptk->rekening_belanjas_count > 0)
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-bold fs-6">
                                                    {{ $pptk->rekening_belanjas_count }} Rekening
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-muted border px-2 py-1 rounded-pill">
                                                    Belum Dimapping
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($pptk->rekeningBelanjas->isNotEmpty())
                                                <div class="d-flex flex-wrap gap-1" style="max-height: 80px; overflow-y: auto;">
                                                    @foreach($pptk->rekeningBelanjas as $rek)
                                                        <span class="badge bg-light text-dark border small" title="{{ $rek->nama_rekening }}">
                                                            <strong class="text-primary font-monospace">{{ $rek->kode_rekening }}</strong> - {{ Str::limit($rek->nama_rekening, 30) }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted small fst-italic">Tidak ada rekening belanja terkait.</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-custom-primary btn-mapping-pptk rounded-2" 
                                                    data-id="{{ $pptk->id }}"
                                                    data-nama="{{ $pptk->nama }}"
                                                    data-nip="{{ $pptk->nip }}"
                                                    title="Atur Mapping Checklist">
                                                    <i class="fa-solid fa-list-check me-1"></i> Atur Rekening
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. TAB MAPPING OPERATOR -->
        <div class="tab-pane fade {{ request('tab') === 'operator' ? 'show active' : '' }}" id="tab-operator" role="tabpanel" aria-labelledby="tab-operator-btn">
            <div class="card-custom">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="fa-solid fa-user-gear text-info me-2"></i> Daftar Pemetaan Rekening Belanja per Operator
                        </h6>
                        <span class="text-muted small">1 Operator dapat ditugaskan untuk mengelola transaksi pada beberapa Rekening Belanja.</span>
                    </div>
                </div>
                <div class="card-custom-body">
                    <div class="table-responsive">
                        <table class="table table-hover datatable align-middle w-100">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="30%">Nama Operator & Email</th>
                                    <th width="15%" class="text-center">Jumlah Rekening</th>
                                    <th width="35%">Daftar Rekening Belanja Terpilih</th>
                                    <th width="15%" class="text-center">Aksi Mapping</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($operators as $index => $operator)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $operator->name }}</div>
                                            <div class="text-muted small"><i class="fa-regular fa-envelope me-1"></i> {{ $operator->email }}</div>
                                        </td>
                                        <td class="text-center">
                                            @if($operator->rekening_belanjas_count > 0)
                                                <span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-2 rounded-pill fw-bold fs-6">
                                                    {{ $operator->rekening_belanjas_count }} Rekening
                                                </span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-muted border px-2 py-1 rounded-pill">
                                                    Belum Dimapping
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($operator->rekeningBelanjas->isNotEmpty())
                                                <div class="d-flex flex-wrap gap-1" style="max-height: 80px; overflow-y: auto;">
                                                    @foreach($operator->rekeningBelanjas as $rek)
                                                        <span class="badge bg-light text-dark border small" title="{{ $rek->nama_rekening }}">
                                                            <strong class="text-info font-monospace">{{ $rek->kode_rekening }}</strong> - {{ Str::limit($rek->nama_rekening, 30) }}
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted small fst-italic">Tidak ada rekening belanja terkait.</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-outline-info text-dark fw-semibold btn-mapping-operator rounded-2" 
                                                    data-id="{{ $operator->id }}"
                                                    data-name="{{ $operator->name }}"
                                                    data-email="{{ $operator->email }}"
                                                    title="Atur Mapping Checklist">
                                                    <i class="fa-solid fa-list-check me-1"></i> Atur Rekening
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. TAB LOG RIWAYAT & CATATAN -->
        <div class="tab-pane fade {{ request('tab') === 'histori' ? 'show active' : '' }}" id="tab-histori" role="tabpanel" aria-labelledby="tab-histori-btn">
            <div class="card-custom">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="fa-solid fa-clock-rotate-left text-secondary me-2"></i> Log Riwayat Perubahan & Catatan Mapping
                        </h6>
                        <span class="text-muted small">Catatan audit log setiap kali Administrator melakukan perubahan mapping rekening belanja.</span>
                    </div>
                </div>
                <div class="card-custom-body">
                    <div class="table-responsive">
                        <table class="table table-hover datatable align-middle w-100">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">Waktu & Tanggal</th>
                                    <th width="10%">Tipe Target</th>
                                    <th width="20%">Nama Target</th>
                                    <th width="10%" class="text-center">Rekening</th>
                                    <th width="25%">Catatan / Keterangan</th>
                                    <th width="10%">Admin Pengubah</th>
                                    <th width="5%" class="text-center">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($histories as $index => $history)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark small">
                                                {{ $history->created_at ? $history->created_at->locale('id')->isoFormat('D MMM Y, HH:mm') : '-' }} WIB
                                            </div>
                                            <span class="text-muted" style="font-size: 11px;">{{ $history->created_at ? $history->created_at->diffForHumans() : '' }}</span>
                                        </td>
                                        <td>
                                            @if($history->type === 'pptk')
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-pill">
                                                    <i class="fa-solid fa-user-tie me-1"></i> PPTK
                                                </span>
                                            @else
                                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 rounded-pill">
                                                    <i class="fa-solid fa-user-gear me-1"></i> Operator
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $history->target_name }}</div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-dark px-2 py-1 rounded-pill">
                                                {{ $history->assigned_count }} Rekening
                                            </span>
                                        </td>
                                        <td>
                                            <div class="small text-dark fw-medium">{{ $history->catatan ?? '-' }}</div>
                                            @if($history->ip_address)
                                                <span class="text-muted" style="font-size: 10px;">IP: {{ $history->ip_address }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="small fw-semibold text-dark">
                                                <i class="fa-solid fa-user-shield text-danger me-1"></i>
                                                {{ $history->admin->name ?? 'Admin Sistem' }}
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-2 btn-detail-history" 
                                                data-id="{{ $history->id }}"
                                                title="Lihat Detail Snapshot Rekening">
                                                <i class="fa-solid fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL MAPPING PPTK (Checklist Model) -->
<div class="modal fade" id="modalMappingPptk" tabindex="-1" aria-labelledby="modalMappingPptkLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="modalMappingPptkLabel">
                        <i class="fa-solid fa-list-check me-2"></i> Mapping Rekening Belanja PPTK
                    </h5>
                    <div class="small opacity-75 mt-1" id="pptk_target_info">Pejabat: -</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formMappingPptk" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <!-- Filter Toolbar -->
                    <div class="bg-light p-3 rounded-3 border mb-3">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-6">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white"><i class="fa-solid fa-search text-muted"></i></span>
                                    <input type="text" class="form-control" id="searchRekeningPptk" placeholder="Cari Kode atau Nama Rekening...">
                                </div>
                            </div>
                            <div class="col-md-6 d-flex justify-content-md-end gap-2">
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-2" id="btnSelectAllPptk">
                                    <i class="fa-solid fa-check-double me-1"></i> Pilih Semua
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-2" id="btnUnselectAllPptk">
                                    <i class="fa-solid fa-xmark me-1"></i> Hapus Pilihan
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Checklist Box Container -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-dark small">Daftar Rekening Belanja:</span>
                        <div class="d-flex align-items-center gap-2">
                            <span id="saveStatusPptk" class="badge bg-success-subtle text-success border border-success-subtle d-none">
                                <i class="fa-solid fa-circle-check me-1"></i> Tersimpan Otomatis
                            </span>
                            <span class="badge bg-primary px-3 py-1 rounded-pill" id="counterSelectedPptk">0 Rekening Dipilih</span>
                        </div>
                    </div>

                    <div class="border rounded-3 p-2 bg-white" style="max-height: 320px; overflow-y: auto;" id="listRekeningPptk">
                        @foreach($kategoris as $kat)
                            @php
                                $rekInKat = $rekeningBelanjas->where('kategori_rekening_id', $kat->id);
                            @endphp
                            @if($rekInKat->isNotEmpty())
                                <div class="kategori-group-pptk mb-3">
                                    <div class="fw-bold text-muted small px-2 py-1 bg-light rounded d-flex justify-content-between align-items-center mb-2">
                                        <span><i class="fa-solid fa-tag text-primary me-1"></i> {{ $kat->kode_kategori }} - {{ $kat->nama_kategori }}</span>
                                        <span class="badge bg-secondary-subtle text-dark border" style="font-size: 10px;">{{ $rekInKat->count() }} Rekening</span>
                                    </div>
                                    <div class="px-1">
                                        @foreach($rekInKat as $rek)
                                            <div class="form-check custom-check-item p-2 rounded border mb-1 hover-shadow item-rekening-pptk" 
                                                data-search="{{ strtolower($rek->kode_rekening . ' ' . $rek->nama_rekening . ' ' . $rek->kategori) }}">
                                                <input class="form-check-input check-rek-pptk ms-1 me-2" type="checkbox" name="rekening_ids[]" value="{{ $rek->id }}" id="chk_pptk_{{ $rek->id }}">
                                                <label class="form-check-label w-100 cursor-pointer" for="chk_pptk_{{ $rek->id }}">
                                                    <span class="badge bg-primary-subtle text-primary font-monospace me-1">{{ $rek->kode_rekening }}</span>
                                                    <span class="fw-semibold text-dark">{{ $rek->nama_rekening }}</span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Input Catatan Log / History -->
                    <div class="mt-3">
                        <label for="catatan_pptk" class="form-label fw-semibold text-dark small">
                            <i class="fa-solid fa-pen text-primary me-1"></i> Catatan Riwayat Perubahan (History Log)
                        </label>
                        <textarea class="form-control form-control-sm" id="catatan_pptk" name="catatan" rows="2" placeholder="Contoh: Penugasan PPTK DPA Induk 2026, Penyesuaian SK Tim Pengelola..."></textarea>
                        <div class="form-text small">Catatan ini akan tersimpan permanen di Log Riwayat untuk keperluan audit.</div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-custom-primary">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Mapping PPTK
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL MAPPING OPERATOR (Checklist Model) -->
<div class="modal fade" id="modalMappingOperator" tabindex="-1" aria-labelledby="modalMappingOperatorLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-info text-dark">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="modalMappingOperatorLabel">
                        <i class="fa-solid fa-list-check me-2"></i> Mapping Rekening Belanja Operator
                    </h5>
                    <div class="small opacity-75 mt-1" id="operator_target_info">Operator: -</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formMappingOperator" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <!-- Filter Toolbar -->
                    <div class="bg-light p-3 rounded-3 border mb-3">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-6">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white"><i class="fa-solid fa-search text-muted"></i></span>
                                    <input type="text" class="form-control" id="searchRekeningOperator" placeholder="Cari Kode atau Nama Rekening...">
                                </div>
                            </div>
                            <div class="col-md-6 d-flex justify-content-md-end gap-2">
                                <button type="button" class="btn btn-outline-info text-dark btn-sm rounded-2" id="btnSelectAllOperator">
                                    <i class="fa-solid fa-check-double me-1"></i> Pilih Semua
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-2" id="btnUnselectAllOperator">
                                    <i class="fa-solid fa-xmark me-1"></i> Hapus Pilihan
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Checklist Box Container -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-dark small">Daftar Rekening Belanja:</span>
                        <div class="d-flex align-items-center gap-2">
                            <span id="saveStatusOperator" class="badge bg-success-subtle text-success border border-success-subtle d-none">
                                <i class="fa-solid fa-circle-check me-1"></i> Tersimpan Otomatis
                            </span>
                            <span class="badge bg-info text-dark px-3 py-1 rounded-pill" id="counterSelectedOperator">0 Rekening Dipilih</span>
                        </div>
                    </div>

                    <div class="border rounded-3 p-2 bg-white" style="max-height: 320px; overflow-y: auto;" id="listRekeningOperator">
                        @foreach($kategoris as $kat)
                            @php
                                $rekInKat = $rekeningBelanjas->where('kategori_rekening_id', $kat->id);
                            @endphp
                            @if($rekInKat->isNotEmpty())
                                <div class="kategori-group-operator mb-3">
                                    <div class="fw-bold text-muted small px-2 py-1 bg-light rounded d-flex justify-content-between align-items-center mb-2">
                                        <span><i class="fa-solid fa-tag text-info me-1"></i> {{ $kat->kode_kategori }} - {{ $kat->nama_kategori }}</span>
                                        <span class="badge bg-secondary-subtle text-dark border" style="font-size: 10px;">{{ $rekInKat->count() }} Rekening</span>
                                    </div>
                                    <div class="px-1">
                                        @foreach($rekInKat as $rek)
                                            <div class="form-check custom-check-item p-2 rounded border mb-1 hover-shadow item-rekening-operator" 
                                                data-search="{{ strtolower($rek->kode_rekening . ' ' . $rek->nama_rekening . ' ' . $rek->kategori) }}">
                                                <input class="form-check-input check-rek-operator ms-1 me-2" type="checkbox" name="rekening_ids[]" value="{{ $rek->id }}" id="chk_op_{{ $rek->id }}">
                                                <label class="form-check-label w-100 cursor-pointer" for="chk_op_{{ $rek->id }}">
                                                    <span class="badge bg-info-subtle text-info font-monospace me-1">{{ $rek->kode_rekening }}</span>
                                                    <span class="fw-semibold text-dark">{{ $rek->nama_rekening }}</span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Input Catatan Log / History -->
                    <div class="mt-3">
                        <label for="catatan_operator" class="form-label fw-semibold text-dark small">
                            <i class="fa-solid fa-pen text-info me-1"></i> Catatan Riwayat Perubahan (History Log)
                        </label>
                        <textarea class="form-control form-control-sm" id="catatan_operator" name="catatan" rows="2" placeholder="Contoh: Pembagian beban kerja operator pengadaan 2026..."></textarea>
                        <div class="form-text small">Catatan ini akan tersimpan permanen di Log Riwayat untuk keperluan audit.</div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info text-dark fw-bold rounded-3">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Mapping Operator
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL DETAIL RIWAYAT MAPPING -->
<div class="modal fade" id="modalDetailHistory" tabindex="-1" aria-labelledby="modalDetailHistoryLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold" id="modalDetailHistoryLabel">
                    <i class="fa-solid fa-clock-rotate-left me-2"></i> Rincian Snapshot Log Mapping
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="text-muted small">Tipe & Target Pemetaan</div>
                            <div class="fw-bold fs-6 text-dark" id="hist_target_name">-</div>
                            <div class="badge bg-primary-subtle text-primary mt-1" id="hist_type_badge">-</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="text-muted small">Admin Pengubah & Waktu</div>
                            <div class="fw-bold fs-6 text-dark" id="hist_admin_name">-</div>
                            <div class="text-muted small" id="hist_time">-</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 bg-light rounded-3 border">
                            <div class="text-muted small">Catatan / Keterangan Perubahan</div>
                            <div class="fw-semibold text-dark" id="hist_catatan">-</div>
                        </div>
                    </div>
                </div>

                <div class="fw-bold text-dark small mb-2 d-flex justify-content-between align-items-center">
                    <span>Daftar Rekening Belanja Terpilih (Snapshot saat disimpan):</span>
                    <span class="badge bg-dark" id="hist_count_badge">0 Rekening</span>
                </div>
                <div class="table-responsive border rounded-3" style="max-height: 250px; overflow-y: auto;">
                    <table class="table table-sm table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="30%">Kode Rekening</th>
                                <th width="65%">Nama Rekening Belanja</th>
                            </tr>
                        </thead>
                        <tbody id="hist_rekening_tbody">
                            <!-- Injected via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .cursor-pointer {
        cursor: pointer;
    }
    .hover-shadow:hover {
        background-color: #f1f5f9;
        border-color: #cbd5e1 !important;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        let currentPptkId = null;
        let currentOperatorId = null;
        let pptkSaveTimer = null;
        let operatorSaveTimer = null;

        // Function update counter PPTK
        function updateCounterPptk() {
            let totalChecked = $('.check-rek-pptk:checked').length;
            $('#counterSelectedPptk').text(totalChecked + ' Rekening Dipilih');
        }

        // Function update counter Operator
        function updateCounterOperator() {
            let totalChecked = $('.check-rek-operator:checked').length;
            $('#counterSelectedOperator').text(totalChecked + ' Rekening Dipilih');
        }

        // Live Auto-Save PPTK
        function triggerAutoSavePptk() {
            if (!currentPptkId) return;
            clearTimeout(pptkSaveTimer);

            $('#saveStatusPptk')
                .removeClass('d-none bg-success-subtle text-success bg-danger-subtle text-danger')
                .addClass('bg-warning-subtle text-dark')
                .html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan otomatis...');

            pptkSaveTimer = setTimeout(function() {
                let selectedIds = [];
                $('.check-rek-pptk:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                let catatan = $('#catatan_pptk').val();

                $.ajax({
                    url: "{{ url('master/mapping-rekening/pptk') }}/" + currentPptkId,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').first().val(),
                        'Accept': 'application/json'
                    },
                    data: {
                        rekening_ids: selectedIds,
                        catatan: catatan
                    },
                    success: function(response) {
                        $('#saveStatusPptk')
                            .removeClass('bg-warning-subtle text-dark')
                            .addClass('bg-success-subtle text-success')
                            .html('<i class="fa-solid fa-circle-check me-1"></i> Tersimpan otomatis')
                            .fadeIn();
                    },
                    error: function() {
                        $('#saveStatusPptk')
                            .removeClass('bg-warning-subtle text-dark')
                            .addClass('bg-danger-subtle text-danger')
                            .html('<i class="fa-solid fa-triangle-exclamation me-1"></i> Gagal menyimpan otomatis')
                            .fadeIn();
                    }
                });
            }, 300);
        }

        // Live Auto-Save Operator
        function triggerAutoSaveOperator() {
            if (!currentOperatorId) return;
            clearTimeout(operatorSaveTimer);

            $('#saveStatusOperator')
                .removeClass('d-none bg-success-subtle text-success bg-danger-subtle text-danger')
                .addClass('bg-warning-subtle text-dark')
                .html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan otomatis...');

            operatorSaveTimer = setTimeout(function() {
                let selectedIds = [];
                $('.check-rek-operator:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                let catatan = $('#catatan_operator').val();

                $.ajax({
                    url: "{{ url('master/mapping-rekening/operator') }}/" + currentOperatorId,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]').first().val(),
                        'Accept': 'application/json'
                    },
                    data: {
                        rekening_ids: selectedIds,
                        catatan: catatan
                    },
                    success: function(response) {
                        $('#saveStatusOperator')
                            .removeClass('bg-warning-subtle text-dark')
                            .addClass('bg-success-subtle text-success')
                            .html('<i class="fa-solid fa-circle-check me-1"></i> Tersimpan otomatis')
                            .fadeIn();
                    },
                    error: function() {
                        $('#saveStatusOperator')
                            .removeClass('bg-warning-subtle text-dark')
                            .addClass('bg-danger-subtle text-danger')
                            .html('<i class="fa-solid fa-triangle-exclamation me-1"></i> Gagal menyimpan otomatis')
                            .fadeIn();
                    }
                });
            }, 300);
        }

        // Click Mapping PPTK (Event delegation for DataTables pagination)
        $(document).on('click', '.btn-mapping-pptk', function() {
            let pptkId = $(this).data('id');
            let pptkNama = $(this).data('nama');
            let pptkNip = $(this).data('nip') ? ' | NIP: ' + $(this).data('nip') : '';

            currentPptkId = pptkId;
            $('#saveStatusPptk').addClass('d-none');
            $('#pptk_target_info').text('Pejabat PPTK: ' + pptkNama + pptkNip);
            $('#formMappingPptk').attr('action', "{{ url('master/mapping-rekening/pptk') }}/" + pptkId);
            $('#catatan_pptk').val('');
            $('#searchRekeningPptk').val('');
            $('.item-rekening-pptk').show();
            $('.kategori-group-pptk').show();

            // Uncheck all first
            $('.check-rek-pptk').prop('checked', false);

            // Fetch current mapping via AJAX
            $.ajax({
                url: "{{ url('master/mapping-rekening/pptk') }}/" + pptkId,
                method: 'GET',
                success: function(response) {
                    if (response.status === 'success') {
                        let selectedIds = response.data.selected_ids || [];
                        selectedIds.forEach(function(id) {
                            $('#chk_pptk_' + id).prop('checked', true);
                        });
                        updateCounterPptk();
                        $('#modalMappingPptk').modal('show');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Gagal memuat data mapping PPTK.', 'error');
                }
            });
        });

        // Click Mapping Operator (Event delegation for DataTables pagination)
        $(document).on('click', '.btn-mapping-operator', function() {
            let opId = $(this).data('id');
            let opNama = $(this).data('name');
            let opEmail = $(this).data('email') ? ' (' + $(this).data('email') + ')' : '';

            currentOperatorId = opId;
            $('#saveStatusOperator').addClass('d-none');
            $('#operator_target_info').text('Operator: ' + opNama + opEmail);
            $('#formMappingOperator').attr('action', "{{ url('master/mapping-rekening/operator') }}/" + opId);
            $('#catatan_operator').val('');
            $('#searchRekeningOperator').val('');
            $('.item-rekening-operator').show();
            $('.kategori-group-operator').show();

            // Uncheck all first
            $('.check-rek-operator').prop('checked', false);

            // Fetch current mapping via AJAX
            $.ajax({
                url: "{{ url('master/mapping-rekening/operator') }}/" + opId,
                method: 'GET',
                success: function(response) {
                    if (response.status === 'success') {
                        let selectedIds = response.data.selected_ids || [];
                        selectedIds.forEach(function(id) {
                            $('#chk_op_' + id).prop('checked', true);
                        });
                        updateCounterOperator();
                        $('#modalMappingOperator').modal('show');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Gagal memuat data mapping Operator.', 'error');
                }
            });
        });

        // Checkbox changes (Instant Auto Save)
        $(document).on('change', '.check-rek-pptk', function() {
            updateCounterPptk();
            triggerAutoSavePptk();
        });

        $(document).on('change', '.check-rek-operator', function() {
            updateCounterOperator();
            triggerAutoSaveOperator();
        });

        // Select All / Unselect All PPTK
        $('#btnSelectAllPptk').on('click', function() {
            $('.item-rekening-pptk:visible .check-rek-pptk').prop('checked', true);
            updateCounterPptk();
            triggerAutoSavePptk();
        });
        $('#btnUnselectAllPptk').on('click', function() {
            $('.check-rek-pptk').prop('checked', false);
            updateCounterPptk();
            triggerAutoSavePptk();
        });

        // Select All / Unselect All Operator
        $('#btnSelectAllOperator').on('click', function() {
            $('.item-rekening-operator:visible .check-rek-operator').prop('checked', true);
            updateCounterOperator();
            triggerAutoSaveOperator();
        });
        $('#btnUnselectAllOperator').on('click', function() {
            $('.check-rek-operator').prop('checked', false);
            updateCounterOperator();
            triggerAutoSaveOperator();
        });

        // Search PPTK Rekening
        $('#searchRekeningPptk').on('keyup', function() {
            let val = $(this).val().toLowerCase().trim();
            $('.kategori-group-pptk').each(function() {
                let hasVisible = false;
                $(this).find('.item-rekening-pptk').each(function() {
                    let searchData = $(this).data('search');
                    if (searchData.indexOf(val) !== -1) {
                        $(this).show();
                        hasVisible = true;
                    } else {
                        $(this).hide();
                    }
                });
                if (hasVisible) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Search Operator Rekening
        $('#searchRekeningOperator').on('keyup', function() {
            let val = $(this).val().toLowerCase().trim();
            $('.kategori-group-operator').each(function() {
                let hasVisible = false;
                $(this).find('.item-rekening-operator').each(function() {
                    let searchData = $(this).data('search');
                    if (searchData.indexOf(val) !== -1) {
                        $(this).show();
                        hasVisible = true;
                    } else {
                        $(this).hide();
                    }
                });
                if (hasVisible) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // Detail History Modal (Event delegation for DataTables pagination)
        $(document).on('click', '.btn-detail-history', function() {
            let historyId = $(this).data('id');
            $.ajax({
                url: "{{ url('master/mapping-rekening/histori') }}/" + historyId,
                method: 'GET',
                success: function(response) {
                    if (response.status === 'success') {
                        let data = response.data;
                        $('#hist_target_name').text(data.target_name);
                        $('#hist_type_badge').text(data.type === 'pptk' ? 'PPTK' : 'Operator');
                        $('#hist_admin_name').text(data.admin ? data.admin.name : 'Administrator');
                        $('#hist_time').text(data.created_at ? new Date(data.created_at).toLocaleString('id-ID') : '-');
                        $('#hist_catatan').text(data.catatan || '-');
                        $('#hist_count_badge').text((data.assigned_count || 0) + ' Rekening');

                        let tbody = $('#hist_rekening_tbody');
                        tbody.empty();
                        let assigned = data.assigned_rekenings || [];
                        if (assigned.length === 0) {
                            tbody.append('<tr><td colspan="3" class="text-center text-muted fst-italic py-3">Tidak ada rekening belanja yang dimapping (kosong).</td></tr>');
                        } else {
                            assigned.forEach(function(item, idx) {
                                tbody.append(`
                                    <tr>
                                        <td>${idx + 1}</td>
                                        <td><span class="badge bg-primary-subtle text-primary font-monospace">${item.kode_rekening}</span></td>
                                        <td>${item.nama_rekening}</td>
                                    </tr>
                                `);
                            });
                        }

                        $('#modalDetailHistory').modal('show');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Gagal memuat detail log riwayat.', 'error');
                }
            });
        });

        // Reload on modal hide to refresh summary counts
        $('#modalMappingPptk, #modalMappingOperator').on('hidden.bs.modal', function() {
            location.reload();
        });
    });
</script>
@endpush
