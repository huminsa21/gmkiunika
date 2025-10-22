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
                                    <i class="mdi mdi-account-group mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0"><?= count($laporan ?? []); ?></h5>
                                <small class="text-muted">Total Pengurus</small>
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
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="mdi mdi-shield-star mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0">
                                    <?php 
                                    $jabatanAktif = count(array_unique(array_column($laporan ?? [], 'nama_jabatan')));
                                    echo $jabatanAktif;
                                    ?>
                                </h5>
                                <small class="text-muted">Jabatan Aktif</small>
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
                                    <i class="mdi mdi-check-circle mdi-24px"></i>
                                </span>
                            </div>
                            <div class="card-info">
                                <h5 class="card-title mb-0"><span class="badge bg-success">Aktif</span></h5>
                                <small class="text-muted">Status</small>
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
                    <p class="text-muted mb-0">Daftar anggota yang menjabat sebagai pengurus aktif saat ini</p>
                </div>
                <?php 
                $session = \Config\Services::session();
                $level = $session->get('level') ?? '';
                if ($level === 'admin' || $level === 'pengurus'): 
                ?>
                <div class="btn-group">
                    <a href="<?= base_url('laporan/kepengurusan/export-pdf'); ?>" class="btn btn-danger btn-sm">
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
                                <th>Nama Lengkap</th>
                                <th>Jabatan</th>
                                <th>Periode Mulai</th>
                                <th>Periode Selesai</th>
                                <th>Durasi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($laporan)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-account-tie-outline mdi-48px d-block mb-2"></i>
                                            <p>Tidak ada data untuk ditampilkan.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php 
                                $no = 1;
                                foreach ($laporan as $row): 
                                    $mulai = new DateTime($row['tanggal_mulai']);
                                    $selesai = new DateTime($row['tanggal_selesai']);
                                    $durasi = $mulai->diff($selesai);
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><strong><?= esc($row['nama_lengkap']); ?></strong></td>
                                        <td><span class="badge bg-primary"><?= esc($row['nama_jabatan']); ?></span></td>
                                        <td><?= date('d M Y', strtotime($row['tanggal_mulai'])); ?></td>
                                        <td><?= date('d M Y', strtotime($row['tanggal_selesai'])); ?></td>
                                        <td><?= $durasi->y; ?> tahun <?= $durasi->m; ?> bulan</td>
                                        <td><span class="badge bg-success"><?= esc($row['status_jabatan']); ?></span></td>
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
    const tableTitle = 'Laporan_Kepengurusan_' + new Date().getTime();
    
    const downloadLink = document.createElement("a");
    downloadLink.href = dataType + ', ' + tableHtml;
    downloadLink.download = tableTitle + '.xls';
    downloadLink.click();
}
</script>
<?= $this->endSection(); ?>