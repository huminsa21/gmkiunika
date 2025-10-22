<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<div class="content-wrapper">
    <div class="container-xxxl flex-grow-1 container-p-y">
        
        <!-- Alert Warning Internal -->
        <div class="alert alert-danger alert-dismissible d-flex align-items-center" role="alert">
            <i class="mdi mdi-lock-outline mdi-24px me-2"></i>
            <div>
                <strong>Laporan Internal BPH</strong> - Data evaluasi, kendala, dan rating adalah informasi sensitif 
                untuk perbaikan internal. Hanya untuk BPH dan tidak untuk dipublikasikan.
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
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="mdi mdi-clipboard-check mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0"><?= count($laporan ?? []); ?></h5>
                                <small class="text-muted">Kegiatan Dievaluasi</small>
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
                                <span class="avatar-initial rounded bg-label-warning">
                                    <i class="mdi mdi-star mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0">
                                    <?php 
                                    $avgPanitia = !empty($laporan) ? 
                                        array_sum(array_column($laporan, 'evaluasi_rating_panitia')) / count($laporan) : 0;
                                    echo number_format($avgPanitia, 2);
                                    ?> / 5
                                </h5>
                                <small class="text-muted">Avg Rating Panitia</small>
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
                                    <i class="mdi mdi-thumb-up mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0">
                                    <?php 
                                    $avgPeserta = !empty($laporan) ? 
                                        array_sum(array_column($laporan, 'rating_kepuasan_peserta')) / count($laporan) : 0;
                                    echo number_format($avgPeserta, 2);
                                    ?> / 5
                                </h5>
                                <small class="text-muted">Avg Rating Peserta</small>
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
                                    <i class="mdi mdi-check-circle mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0"><span class="badge bg-info">Selesai</span></h5>
                                <small class="text-muted">Status Evaluasi</small>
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
                        <i class="mdi mdi-lock me-1 text-danger"></i><?= $title; ?>
                    </h4>
                    <p class="text-muted mb-0">Evaluasi dari laporan terakhir yang telah disetujui (Bersifat Rahasia Internal)</p>
                </div>
                <?php 
                $session = \Config\Services::session();
                $level = $session->get('level') ?? '';
                if ($level === 'admin' || $level === 'pengurus'): 
                ?>
                <div class="btn-group">
                    <a href="<?= base_url('laporan/evaluasi/export-pdf'); ?>" class="btn btn-danger btn-sm">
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
                                <th>Kendala</th>
                                <th>Rekomendasi</th>
                                <th>Rating Panitia</th>
                                <th>Rating Peserta</th>
                                <th>Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($laporan)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-clipboard-text-outline mdi-48px d-block mb-2"></i>
                                            <p>Tidak ada data evaluasi yang disetujui.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php 
                                $no = 1;
                                foreach ($laporan as $row): 
                                    $avgRating = ($row['rating_kepuasan_panitia'] + $row['rating_kepuasan_peserta']) / 2;
                                    $ratingClass = $avgRating >= 4 ? 'success' : ($avgRating >= 3 ? 'warning' : 'danger');
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><strong><?= esc($row['nama_kegiatan']); ?></strong></td>
                                        <td><small><?= esc($row['kendala_hambatan'] ?? '-'); ?></small></td>
                                        <td><small><?= esc($row['rekomendasi'] ?? '-'); ?></small></td>
                                        <td class="text-center">
                                            <span class="badge bg-primary"><?= $row['rating_kepuasan_panitia'] ?? 0; ?> / 5</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success"><?= $row['rating_kepuasan_peserta'] ?? 0; ?> / 5</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-<?= $ratingClass; ?>">
                                                <?= number_format($avgRating, 2); ?> / 5
                                            </span>
                                        </td>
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
    const tableTitle = 'Laporan_Evaluasi_' + new Date().getTime();
    
    const downloadLink = document.createElement("a");
    downloadLink.href = dataType + ', ' + tableHtml;
    downloadLink.download = tableTitle + '.xls';
    downloadLink.click();
}
</script>
<?= $this->endSection(); ?>