<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxxl flex-grow-1 container-p-y">
        
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-4 col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="mdi mdi-calendar-multiple mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0"><?= count($laporan ?? []); ?></h5>
                                <small class="text-muted">Total Kegiatan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-warning">
                                    <i class="mdi mdi-cash-multiple mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0" style="font-size: 0.9rem;">
                                    Rp <?php 
                                    $totalDiajukan = array_sum(array_column($laporan ?? [], 'anggaran_diajukan'));
                                    echo number_format($totalDiajukan / 1000000, 1);
                                    ?> M
                                </h5>
                                <small class="text-muted">Total Anggaran Rencana</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-info">
                                    <i class="mdi mdi-shape mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0">
                                    <?php 
                                    $jenisKegiatan = count(array_unique(array_column($laporan ?? [], 'jenis_kegiatan')));
                                    echo $jenisKegiatan;
                                    ?>
                                </h5>
                                <small class="text-muted">Jenis Kegiatan</small>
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
                    <h4 class="card-title mb-1"><?= $title; ?></h4>
                    <p class="text-muted mb-0">Daftar kegiatan beserta status dan anggaran rencana</p>
                </div>
                <?php 
                $session = \Config\Services::session();
                $level = $session->get('level') ?? '';
                if ($level === 'admin' || $level === 'pengurus'): 
                ?>
                <div class="btn-group">
                    <a href="<?= base_url('laporan/kegiatan/export-pdf'); ?>" class="btn btn-danger btn-sm">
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
                                <th>Jenis</th>
                                <th>Status</th>
                                <th>Taksasi Anggaran (Rencana)</th>
                                <th>Periode</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($laporan)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-calendar-blank-outline mdi-48px d-block mb-2"></i>
                                            <p>Tidak ada data untuk ditampilkan.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php 
                                $no = 1;
                                foreach ($laporan as $row): 
                                    $statusColor = match($row['status']) {
                                        'Selesai' => 'success',
                                        'Berlangsung' => 'primary',
                                        'Direncanakan' => 'warning',
                                        'Dibatalkan' => 'danger',
                                        default => 'secondary'
                                    };
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><strong><?= esc($row['nama_kegiatan']); ?></strong></td>
                                        <td><span class="badge bg-info"><?= esc($row['jenis_kegiatan']); ?></span></td>
                                        <td><span class="badge bg-<?= $statusColor; ?>"><?= esc($row['status']); ?></span></td>
                                        <td class="text-end">Rp <?= number_format($row['anggaran_diajukan'], 0, ',', '.'); ?></td>
                                        <td class="text-center">
                                            <small>
                                                <?= date('d/m/Y', strtotime($row['tanggal_mulai'])); ?><br>
                                                s/d <?= date('d/m/Y', strtotime($row['tanggal_selesai'])); ?>
                                            </small>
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
    const tableTitle = 'Laporan_Kegiatan_' + new Date().getTime();
    
    const downloadLink = document.createElement("a");
    downloadLink.href = dataType + ', ' + tableHtml;
    downloadLink.download = tableTitle + '.xls';
    downloadLink.click();
}
</script>
<?= $this->endSection(); ?>