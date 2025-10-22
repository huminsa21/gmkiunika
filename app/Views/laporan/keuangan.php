<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<div class="content-wrapper">
    <div class="container-xxxl flex-grow-1 container-p-y">
        
        <!-- Alert Warning Internal -->
        <div class="alert alert-warning alert-dismissible d-flex align-items-center" role="alert">
            <i class="mdi mdi-lock-outline mdi-24px me-2"></i>
            <div>
                <strong>Laporan Internal BPH</strong> - Data ini hanya untuk akuntabilitas internal pengurus. 
                Tidak untuk konsumsi publik. Ringkasan keuangan akan dilaporkan pada Rapat Anggota.
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-warning">
                                    <i class="mdi mdi-trending-up mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0" style="font-size: 0.85rem;">
                                    Rp <?php 
                                    $totalRencana = array_sum(array_column($laporan ?? [], 'anggaran_diajukan'));
                                    echo number_format($totalRencana, 0, ',', '.');
                                    ?>
                                </h5>
                                <small class="text-muted">Total Rencana</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="mdi mdi-cash mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0" style="font-size: 0.85rem;">
                                    Rp <?php 
                                    $totalRealisasi = array_sum(array_column($laporan ?? [], 'anggaran_realisasi'));
                                    echo number_format($totalRealisasi, 0, ',', '.');
                                    ?>
                                </h5>
                                <small class="text-muted">Total Realisasi</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-<?= ($totalRencana - $totalRealisasi) >= 0 ? 'success' : 'danger'; ?>">
                                    <i class="mdi mdi-chart-line mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0" style="font-size: 0.85rem;">
                                    Rp <?= number_format(abs($totalRencana - $totalRealisasi), 0, ',', '.'); ?>
                                </h5>
                                <small class="text-muted">
                                    <?= ($totalRencana - $totalRealisasi) >= 0 ? 'Hemat' : 'Lebih'; ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-info">
                                    <i class="mdi mdi-percent mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0">
                                    <?php 
                                    $efisiensi = $totalRencana > 0 ? ($totalRealisasi / $totalRencana * 100) : 0;
                                    echo number_format($efisiensi, 1);
                                    ?>%
                                </h5>
                                <small class="text-muted">Efisiensi</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">
                        <i class="mdi mdi-lock me-1 text-warning"></i><?= $title; ?>
                    </h4>
                    <p class="text-muted mb-0">Perbandingan Anggaran Rencana vs Realisasi Aktual (Laporan Terakhir Disetujui)</p>
                </div>
                <?php 
                $session = \Config\Services::session();
                $level = $session->get('level') ?? '';
                if ($level === 'admin' || $level === 'pengurus'): 
                ?>
                <div class="btn-group">
                    <a href="<?= base_url('laporan/keuangan/export-pdf'); ?>" class="btn btn-danger btn-sm">
                        <i class="mdi mdi-file-pdf-box me-1"></i>Export PDF
                    </a>
                    <button type="button" class="btn btn-success btn-sm" onclick="exportExcel()">
                        <i class="mdi mdi-file-excel me-1"></i>Export Excel
                    </button>
                    <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
                        <i class="mdi mdi-printer me-1"></i>Print
                    </button>
                </div>
                <?php endif; ?>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kegiatan</th>
                                <th>Anggaran Diajukan (Rencana)</th>
                                <th>Realisasi Anggaran (Aktual)</th>
                                <th>Selisih</th>
                                <th>Sumber Dana</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($laporan)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-cash-multiple mdi-48px d-block mb-2"></i>
                                            <p>Tidak ada data laporan keuangan yang disetujui.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php 
                                $no = 1;
                                foreach ($laporan as $row): 
                                    $rencana = (float)($row['anggaran_diajukan'] ?? 0);
                                    $realisasi = (float)($row['anggaran_realisasi'] ?? 0);
                                    $selisih = $rencana - $realisasi;
                                    $selisihClass = $selisih >= 0 ? 'text-success' : 'text-danger';
                                    $efisiensiKegiatan = $rencana > 0 ? ($realisasi / $rencana * 100) : 0;
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><strong><?= esc($row['nama_kegiatan']); ?></strong></td>
                                        <td class="text-end">Rp <?= number_format($rencana, 0, ',', '.'); ?></td>
                                        <td class="text-end">
                                            Rp <?= number_format($realisasi, 0, ',', '.'); ?>
                                            <br><small class="text-muted">(<?= number_format($efisiensiKegiatan, 1); ?>%)</small>
                                        </td>
                                        <td class="text-end <?= $selisihClass; ?>">
                                            <?php if ($selisih > 0): ?>
                                                <strong>Hemat</strong><br>
                                                Rp <?= number_format($selisih, 0, ',', '.'); ?>
                                            <?php elseif ($selisih < 0): ?>
                                                <strong>Lebih</strong><br>
                                                Rp <?= number_format(abs($selisih), 0, ',', '.'); ?>
                                            <?php else: ?>
                                                <strong>Sesuai</strong><br>
                                                Rp 0
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge bg-secondary"><?= esc($row['sumber_dana'] ?? '-'); ?></span></td>
                                        <td><small><?= esc($row['keterangan_keuangan'] ?? '-'); ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        responsive: true,
        language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json' },
        columnDefs: [{ targets: 0, orderable: false, searchable: false }]
    });
});

function exportExcel() {
    const table = document.getElementById('dataTable');
    let tableHtml = table.outerHTML.replace(/ /g, '%20');
    const dataType = 'data:application/vnd.ms-excel';
    const tableTitle = 'Laporan_Keuangan_' + new Date().getTime();
    
    const downloadLink = document.createElement("a");
    downloadLink.href = dataType + ', ' + tableHtml;
    downloadLink.download = tableTitle + '.xls';
    downloadLink.click();
}
</script>
<?= $this->endSection(); ?>