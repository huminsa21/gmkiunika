<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxxl flex-grow-1 container-p-y">
        
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar flex-shrink-0 me-3">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="mdi mdi-account-group mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0">
                                    <?php 
                                    $totalAnggota = array_sum(array_column($laporan ?? [], 'total_anggota'));
                                    echo number_format($totalAnggota);
                                    ?>
                                </h5>
                                <small class="text-muted">Total Anggota</small>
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
                                    <i class="mdi mdi-account mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0">
                                    <?php 
                                    $totalPria = array_sum(array_column($laporan ?? [], 'pria'));
                                    echo number_format($totalPria);
                                    ?>
                                </h5>
                                <small class="text-muted">Anggota Pria</small>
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
                                <span class="avatar-initial rounded bg-label-danger">
                                    <i class="mdi mdi-account mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0">
                                    <?php 
                                    $totalWanita = array_sum(array_column($laporan ?? [], 'wanita'));
                                    echo number_format($totalWanita);
                                    ?>
                                </h5>
                                <small class="text-muted">Anggota Wanita</small>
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
                                    <i class="mdi mdi-office-building mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0">
                                    <?php 
                                    $komisariat = count(array_unique(array_column($laporan ?? [], 'nama_komisariat')));
                                    echo number_format($komisariat);
                                    ?>
                                </h5>
                                <small class="text-muted">Komisariat</small>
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
                    <p class="text-muted mb-0">Statistik anggota berdasarkan komisariat dan status keanggotaan</p>
                </div>
                <?php 
                $session = \Config\Services::session();
                $level = $session->get('level') ?? '';
                if ($level === 'admin' || $level === 'pengurus'): 
                ?>
                <div class="btn-group">
                    <a href="<?= base_url('laporan/keanggotaan/export-pdf'); ?>" class="btn btn-danger btn-sm">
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
                                <th>Nama Komisariat</th>
                                <th>Status Keanggotaan</th>
                                <th>Total Anggota</th>
                                <th>Pria (L)</th>
                                <th>Wanita (P)</th>
                                <th>Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($laporan)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-file-document-outline mdi-48px d-block mb-2"></i>
                                            <p>Tidak ada data untuk ditampilkan.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php 
                                $no = 1;
                                foreach ($laporan as $row): 
                                    $persentasePria = $row['total_anggota'] > 0 ? ($row['pria'] / $row['total_anggota'] * 100) : 0;
                                    $persentaseWanita = $row['total_anggota'] > 0 ? ($row['wanita'] / $row['total_anggota'] * 100) : 0;
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><strong><?= esc($row['nama_komisariat']); ?></strong></td>
                                        <td><span class="badge bg-info"><?= esc($row['status_keanggotaan']); ?></span></td>
                                        <td class="text-center"><strong><?= esc($row['total_anggota']); ?></strong></td>
                                        <td class="text-center"><?= esc($row['pria']); ?></td>
                                        <td class="text-center"><?= esc($row['wanita']); ?></td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-info" role="progressbar" 
                                                     style="width: <?= $persentasePria; ?>%" 
                                                     title="Pria: <?= number_format($persentasePria, 1); ?>%">
                                                    <?= number_format($persentasePria, 0); ?>%
                                                </div>
                                                <div class="progress-bar bg-danger" role="progressbar" 
                                                     style="width: <?= $persentaseWanita; ?>%" 
                                                     title="Wanita: <?= number_format($persentaseWanita, 1); ?>%">
                                                    <?= number_format($persentaseWanita, 0); ?>%
                                                </div>
                                            </div>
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
    const tableTitle = 'Laporan_Keanggotaan_' + new Date().getTime();
    
    const downloadLink = document.createElement("a");
    downloadLink.href = dataType + ', ' + tableHtml;
    downloadLink.download = tableTitle + '.xls';
    downloadLink.click();
}
</script>
<?= $this->endSection(); ?>