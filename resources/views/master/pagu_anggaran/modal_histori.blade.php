<!-- Modal Detail & Riwayat Realisasi PAGU Anggaran -->
<div class="modal fade" id="modalHistoriPagu" tabindex="-1" aria-labelledby="modalHistoriPaguLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 p-2 bg-primary-subtle text-primary">
                        <i class="fa-solid fa-clock-rotate-left fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="modalHistoriPaguLabel">
                            Riwayat Realisasi & Penggunaan PAGU
                        </h5>
                        <p class="text-muted small mb-0" id="historiSubtitle">Memuat informasi pagu...</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <!-- Loading State -->
                <div id="historiLoading" class="text-center py-5">
                    <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="text-muted fw-semibold">Memuat riwayat transaksi realisasi pagu...</div>
                </div>

                <!-- Content State -->
                <div id="historiContent" style="display: none;">
                    <!-- Ringkasan Stat Pagu Card -->
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-3">
                            <div class="card border-0 bg-primary-subtle rounded-3 p-3 h-100">
                                <div class="text-primary small fw-bold text-uppercase mb-1">
                                    <i class="fa-solid fa-vault me-1"></i> Nilai PAGU Asli
                                </div>
                                <div class="fs-5 fw-bold text-primary" id="historiPaguAsli">Rp 0</div>
                                <small class="text-muted" id="historiTahunAnggaran">Tahun -</small>
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="card border-0 bg-warning-subtle rounded-3 p-3 h-100">
                                <div class="text-warning-emphasis small fw-bold text-uppercase mb-1">
                                    <i class="fa-solid fa-money-bill-transfer me-1"></i> Total Realisasi
                                </div>
                                <div class="fs-5 fw-bold text-warning-emphasis" id="historiTotalRealisasi">Rp 0</div>
                                <small class="text-muted" id="historiPersenSerapan">0% serapan</small>
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="card border-0 bg-success-subtle rounded-3 p-3 h-100" id="historiSisaCard">
                                <div class="text-success small fw-bold text-uppercase mb-1">
                                    <i class="fa-solid fa-wallet me-1"></i> Sisa PAGU Tersedia
                                </div>
                                <div class="fs-5 fw-bold text-success" id="historiSisaPagu">Rp 0</div>
                                <small class="text-muted">Siap dialokasikan</small>
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="card border-0 bg-light rounded-3 p-3 h-100">
                                <div class="text-secondary small fw-bold text-uppercase mb-1">
                                    <i class="fa-solid fa-chart-pie me-1"></i> Progress Serapan
                                </div>
                                <div class="progress mt-2 mb-1" style="height: 10px;">
                                    <div id="historiProgressBar" class="progress-bar bg-success" role="progressbar" style="width: 0%"></div>
                                </div>
                                <small class="text-muted" id="historiProgressText">0% terealisasi</small>
                            </div>
                        </div>
                    </div>

                    <!-- Rekening Info Box -->
                    <div class="p-3 bg-light rounded-3 mb-4 border d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <span class="badge bg-secondary-subtle text-secondary border font-monospace me-2" id="historiKodeRekening">-</span>
                            <strong class="text-dark" id="historiNamaRekening">-</strong>
                        </div>
                        <div class="text-muted small fst-italic" id="historiKeterangan"></div>
                    </div>

                    <!-- Tabs Navigasi -->
                    <ul class="nav nav-pills mb-3" id="historiTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active rounded-3 px-3 py-2 fw-semibold" id="tab-realisasi-btn" data-bs-toggle="pill" data-bs-target="#tab-realisasi" type="button" role="tab">
                                <i class="fa-solid fa-receipt me-1"></i> Riwayat Realisasi / SP2D (<span id="countRealisasi">0</span>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-3 px-3 py-2 fw-semibold" id="tab-kontrak-btn" data-bs-toggle="pill" data-bs-target="#tab-kontrak" type="button" role="tab">
                                <i class="fa-solid fa-file-contract me-1"></i> Kontrak Terikat (<span id="countKontrak">0</span>)
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-3 px-3 py-2 fw-semibold" id="tab-pergeseran-btn" data-bs-toggle="pill" data-bs-target="#tab-pergeseran" type="button" role="tab">
                                <i class="fa-solid fa-arrow-right-arrow-left me-1"></i> Riwayat Pergeseran PAGU (<span id="countPergeseran">0</span>)
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="historiTabContent">
                        <!-- Tab 1: Realisasi Anggaran -->
                        <div class="tab-pane fade show active" id="tab-realisasi" role="tabpanel">
                            <div class="table-responsive border rounded-3">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="4%">No</th>
                                            <th width="10%">Tanggal</th>
                                            <th width="15%">No. Bukti / SP2D</th>
                                            <th width="22%">Untuk Keperluan / Uraian</th>
                                            <th width="18%">Pihak / Rekanan</th>
                                            <th width="15%" class="text-end">Jumlah Realisasi</th>
                                            <th width="16%" class="text-end">Sisa Pagu Berjalan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="historiRealisasiBody">
                                        <!-- Dynamic rows -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tab 2: Kontrak Terkait -->
                        <div class="tab-pane fade" id="tab-kontrak" role="tabpanel">
                            <div class="table-responsive border rounded-3">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="4%">No</th>
                                            <th width="12%">Tanggal</th>
                                            <th width="18%">Nomor Kontrak</th>
                                            <th width="24%">Nama Pekerjaan</th>
                                            <th width="18%">Rekanan / Vendor</th>
                                            <th width="12%" class="text-end">Nilai Kontrak</th>
                                            <th width="12%" class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="historiKontrakBody">
                                        <!-- Dynamic rows -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tab 3: Pergeseran PAGU -->
                        <div class="tab-pane fade" id="tab-pergeseran" role="tabpanel">
                            <div class="table-responsive border rounded-3">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="4%">No</th>
                                            <th width="12%">Tanggal</th>
                                            <th width="18%">No. Dokumen / SK</th>
                                            <th width="12%" class="text-center">Mutasi</th>
                                            <th width="26%">Pos PAGU Terkait</th>
                                            <th width="14%" class="text-end">Nominal</th>
                                            <th width="14%">Dasar / Ket</th>
                                        </tr>
                                    </thead>
                                    <tbody id="historiPergeseranBody">
                                        <!-- Dynamic rows -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark me-1"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function formatRp(val) {
        return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
    }

    function showModalHistoriPagu(paguId) {
        if (!paguId) return;

        $('#modalHistoriPagu').modal('show');
        $('#historiLoading').show();
        $('#historiContent').hide();

        let url = "{{ url('master/pagu-anggaran') }}/" + paguId + "/histori";

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                if (!res.success) {
                    $('#historiLoading').html('<div class="text-danger">Gagal memuat data riwayat pagu.</div>');
                    return;
                }

                let pagu = res.pagu;
                let realisasis = res.realisasis;
                let kontraks = res.kontraks;
                let pergeserans = res.pergeserans || [];

                // Header Info
                $('#historiSubtitle').text('Tahun Anggaran ' + pagu.tahun_anggaran + ' - ' + pagu.kode_rekening + ' ' + pagu.nama_rekening);
                $('#historiPaguAsli').text(formatRp(pagu.jumlah_pagu));
                $('#historiTahunAnggaran').text('Tahun Anggaran ' + pagu.tahun_anggaran);
                $('#historiTotalRealisasi').text(formatRp(pagu.total_realisasi));
                $('#historiPersenSerapan').text(pagu.persentase_realisasi + '% dari pagu asli');
                $('#historiSisaPagu').text(formatRp(pagu.sisa_anggaran));

                if (pagu.sisa_anggaran < 0) {
                    $('#historiSisaCard').removeClass('bg-success-subtle').addClass('bg-danger-subtle');
                    $('#historiSisaPagu').removeClass('text-success').addClass('text-danger');
                } else {
                    $('#historiSisaCard').removeClass('bg-danger-subtle').addClass('bg-success-subtle');
                    $('#historiSisaPagu').removeClass('text-danger').addClass('text-success');
                }

                // Progress bar
                let persen = Math.min(pagu.persentase_realisasi, 100);
                $('#historiProgressBar').css('width', persen + '%');
                if (persen >= 100) {
                    $('#historiProgressBar').removeClass('bg-success').addClass('bg-danger');
                } else if (persen >= 75) {
                    $('#historiProgressBar').removeClass('bg-success bg-danger').addClass('bg-warning');
                } else {
                    $('#historiProgressBar').removeClass('bg-warning bg-danger').addClass('bg-success');
                }
                $('#historiProgressText').text(pagu.persentase_realisasi + '% telah terealisasi');

                $('#historiKodeRekening').text(pagu.kode_rekening);
                $('#historiNamaRekening').text(pagu.nama_rekening);
                $('#historiKeterangan').text(pagu.keterangan ? 'Keterangan: ' + pagu.keterangan : 'Tidak ada catatan tambahan alokasi.');

                // Count Badges
                $('#countRealisasi').text(realisasis.length);
                $('#countKontrak').text(kontraks.length);
                $('#countPergeseran').text(pergeserans.length);

                // Populate Realisasi Table
                let realHtml = '';
                if (realisasis.length === 0) {
                    realHtml = '<tr><td colspan="7" class="text-center py-4 text-muted fst-italic"><i class="fa-solid fa-inbox me-1"></i> Belum ada transaksi realisasi anggaran yang dicatat untuk PAGU ini.</td></tr>';
                } else {
                    realisasis.forEach(function(item, idx) {
                        let kontrakInfo = item.kontrak ? `<div class="small fw-semibold text-primary font-monospace">${item.kontrak.nomor_kontrak}</div>` : '';
                        realHtml += `
                            <tr>
                                <td>${idx + 1}</td>
                                <td><small class="text-muted fw-semibold">${item.tanggal_realisasi}</small></td>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace">${item.nomor_realisasi}</span>
                                    <div class="small text-muted">${item.jenis_pembayaran}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">${item.keterangan}</div>
                                    ${kontrakInfo}
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary border">${item.rekanan}</span>
                                </td>
                                <td class="text-end fw-bold text-danger">
                                    - ${formatRp(item.jumlah_realisasi)}
                                </td>
                                <td class="text-end fw-bold ${item.sisa_setelah_realisasi < 0 ? 'text-danger' : 'text-success'}">
                                    ${formatRp(item.sisa_setelah_realisasi)}
                                </td>
                            </tr>
                        `;
                    });
                }
                $('#historiRealisasiBody').html(realHtml);

                // Populate Kontrak Table
                let ktrHtml = '';
                if (kontraks.length === 0) {
                    ktrHtml = '<tr><td colspan="7" class="text-center py-4 text-muted fst-italic"><i class="fa-solid fa-inbox me-1"></i> Belum ada kontrak pengadaan yang menggunakan PAGU ini.</td></tr>';
                } else {
                    kontraks.forEach(function(item, idx) {
                        let badgeStatus = 'bg-secondary';
                        if (item.status === 'berjalan') badgeStatus = 'bg-primary';
                        if (item.status === 'selesai') badgeStatus = 'bg-success';
                        if (item.status === 'dibatalkan') badgeStatus = 'bg-danger';

                        ktrHtml += `
                            <tr>
                                <td>${idx + 1}</td>
                                <td><small class="text-muted fw-semibold">${item.tanggal_kontrak}</small></td>
                                <td><span class="badge bg-light text-dark border font-monospace">${item.nomor_kontrak}</span></td>
                                <td><div class="fw-semibold text-dark">${item.nama_pekerjaan}</div></td>
                                <td>${item.rekanan}</td>
                                <td class="text-end fw-bold text-primary">${formatRp(item.nilai_kontrak)}</td>
                                <td class="text-center"><span class="badge ${badgeStatus} text-capitalize">${item.status}</span></td>
                            </tr>
                        `;
                    });
                }
                $('#historiKontrakBody').html(ktrHtml);

                // Populate Pergeseran Table
                let pgsHtml = '';
                if (pergeserans.length === 0) {
                    pgsHtml = '<tr><td colspan="7" class="text-center py-4 text-muted fst-italic"><i class="fa-solid fa-inbox me-1"></i> Belum ada riwayat pergeseran anggaran untuk PAGU ini.</td></tr>';
                } else {
                    pergeserans.forEach(function(item, idx) {
                        let badgeMutasi = item.tipe === 'masuk' 
                            ? '<span class="badge bg-success-subtle text-success border"><i class="fa-solid fa-arrow-down-to-bracket me-1"></i> Masuk (+)</span>' 
                            : '<span class="badge bg-danger-subtle text-danger border"><i class="fa-solid fa-arrow-up-from-bracket me-1"></i> Keluar (-)</span>';
                        let textNominal = item.tipe === 'masuk' ? `+ ${formatRp(item.nominal)}` : `- ${formatRp(item.nominal)}`;
                        let classNominal = item.tipe === 'masuk' ? 'text-success' : 'text-danger';

                        pgsHtml += `
                            <tr>
                                <td>${idx + 1}</td>
                                <td><small class="text-muted fw-semibold">${item.tanggal_pergeseran}</small></td>
                                <td><span class="badge bg-light text-dark border font-monospace">${item.nomor_pergeseran}</span></td>
                                <td class="text-center">${badgeMutasi}</td>
                                <td><div class="small fw-semibold text-dark">${item.pos_terkait}</div></td>
                                <td class="text-end fw-bold ${classNominal}">${textNominal}</td>
                                <td>
                                    <div class="small text-dark">${item.dasar_pergeseran}</div>
                                    <small class="text-muted text-truncate d-block" style="max-width: 140px;">${item.keterangan}</small>
                                </td>
                            </tr>
                        `;
                    });
                }
                $('#historiPergeseranBody').html(pgsHtml);

                // Switch states
                $('#historiLoading').hide();
                $('#historiContent').fadeIn(200);
            },
            error: function(xhr) {
                $('#historiLoading').html('<div class="text-danger py-4"><i class="fa-solid fa-triangle-exclamation me-1"></i> Terjadi kesalahan saat memuat data riwayat pagu.</div>');
            }
        });
    }
</script>
