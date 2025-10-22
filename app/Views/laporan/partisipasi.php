<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<div class="content-wrapper">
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
                                    $totalPanitia = count(array_unique(array_column($laporan ?? [], 'nama_lengkap')));
                                    echo $totalPanitia;
                                    ?>
                                </h5>
                                <small class="text-muted">Total Panitia Aktif</small>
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
                                    <i class="mdi mdi-briefcase mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0">
                                    <?php 
                                    $totalKepanitiaan = array_sum(array_column($laporan ?? [], 'jumlah_kepanitiaan'));
                                    echo $totalKepanitiaan;
                                    ?>
                                </h5>
                                <small class="text-muted">Total Kepanitiaan</small>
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
                                    <i class="mdi mdi-chart-line mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0">
                                    <?php 
                                    $avgKepanitiaan = $totalPanitia > 0 ? ($totalKepanitiaan / $totalPanitia) : 0;
                                    echo number_format($avgKepanitiaan, 1);
                                    ?> x
                                </h5>
                                <small class="text-muted">Rata-rata per Anggota</small>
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
                                    <i class="mdi mdi-star-circle mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0">
                                    <?php 
                                    $jenisPeran = count(array_unique(array_column($laporan ?? [], 'peran')));
                                    echo $jenisPeran;
                                    ?>
                                </h5>
                                <small class="text-muted">Jenis Peran</small>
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
                    <p class="text-muted mb-0">Laporan anggota paling aktif sebagai panitia dan distribusi peran</p>
                </div>
                <?php 
                $session = \Config\Services::session();
                $level = $session->get('level') ?? '';
                if ($level === 'admin' || $level === 'pengurus'): 
                ?>
                <div class="btn-group">
                    <a href="<?= base_url('laporan/partisipasi/export-pdf'); ?>" class="btn btn-danger btn-sm">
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
                                <th>Ranking</th>
                                <th>Nama Lengkap Anggota</th>
                                <th>Peran (Jabatan)</th>
                                <th>Jumlah Kepanitiaan</th>
                                <th>Level Partisipasi</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($laporan)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-account-multiple-outline mdi-48px d-block mb-2"></i>
                                            <p>Tidak ada data untuk ditampilkan.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php 
                                $no = 1;
                                usort($laporan, function($a, $b) {
                                    return $b['jumlah_kepanitiaan'] - $a['jumlah_kepanitiaan'];
                                });
                                
                                foreach ($laporan as $row): 
                                    if($row['jumlah_kepanitiaan'] >= 5) {
                                        $level = 'Sangat Aktif';
                                        $levelClass = 'success';
                                    } elseif($row['jumlah_kepanitiaan'] >= 3) {
                                        $level = 'Aktif';
                                        $levelClass = 'primary';
                                    } else {
                                        $level = 'Kurang Aktif';
                                        $levelClass = 'warning';
                                    }
                                    
                                    $barWidth = min(100, ($row['jumlah_kepanitiaan'] / 10) * 100);
                                ?>
                                    <tr>
                                        <td class="text-center">
                                            <?php if($no <= 3): ?>
                                                <i class="mdi mdi-trophy mdi-24px text-warning"></i>
                                            <?php endif; ?>
                                            <strong><?= $no++; ?></strong>
                                        </td>
                                        <td><strong><?= esc($row['nama_lengkap']); ?></strong></td>
                                        <td><span class="badge bg-info"><?= esc($row['peran']); ?></span></td>
                                        <td class="text-center">
                                            <span class="badge bg-dark" style="font-size: 1rem;">
                                                <?= esc($row['jumlah_kepanitiaan']); ?>
                                            </span>
                                        </td>
                                        <td><span class="badge bg-<?= $levelClass; ?>"><?= $level; ?></span></td>
                                        <td>
                                            <div class="progress" style="height: 25px;">
                                                <div class="progress-bar bg-<?= $levelClass; ?>" role="progressbar" 
                                                     style="width: <?= $barWidth; ?>%"
                                                     aria-valuenow="<?= $row['jumlah_kepanitiaan']; ?>" 
                                                     aria-valuemin="0" aria-valuemax="10">
                                                    <?= $row['jumlah_kepanitiaan']; ?> kali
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
    const tableTitle = 'Laporan_Partisipasi_' + new Date().getTime();
    
    const downloadLink = document.createElement("a");
    downloadLink.href = dataType + ', ' + tableHtml;
    downloadLink.download = tableTitle + '.xls';
    downloadLink.click();
}
</script>
<?= $this->endSection(); ?>