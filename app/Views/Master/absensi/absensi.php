<?= $this->extend('templates/doctype'); ?>
<?= $this->section('content'); ?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">
                        <i class="mdi mdi-clipboard-check-outline me-2"></i>Daftar Absensi Kegiatan
                    </h4>
                    <p class="text-muted mb-0">Daftar semua absensi kegiatan yang tercatat dalam sistem.</p>
                </div>
                <div>
                    <span class="badge bg-label-primary fs-6">
                        Total: <?= count($absensi) ?> Absensi
                    </span>
                </div>
            </div>

            <div class="card-body">
                <!-- Alert Messages -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <h4 class="alert-heading d-flex align-items-center">
                            <i class="mdi mdi-check-circle-outline mdi-24px me-2"></i>Berhasil!
                        </h4>
                        <p class="mb-0"><?= session()->getFlashdata('success') ?></p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <h4 class="alert-heading d-flex align-items-center">
                            <i class="mdi mdi-alert-circle-outline mdi-24px me-2"></i>Error!
                        </h4>
                        <p class="mb-0"><?= session()->getFlashdata('error') ?></p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <!-- Filter Kegiatan -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="filterKegiatan" class="form-label">
                            <i class="mdi mdi-filter-outline me-1"></i>Filter Berdasarkan Kegiatan
                        </label>
                        <select id="filterKegiatan" class="form-select">
                            <option value="">-- Semua Kegiatan --</option>
                            <?php 
                            $kegiatan_list = [];
                            foreach ($absensi as $item) {
                                if (!isset($kegiatan_list[$item['id_kegiatan']])) {
                                    $kegiatan_list[$item['id_kegiatan']] = $item['nama_kegiatan'];
                                }
                            }
                            ?>
                            <?php foreach ($kegiatan_list as $id => $nama): ?>
                                <option value="<?= $id ?>"><?= esc($nama) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="button" id="btnResetFilter" class="btn btn-label-secondary">
                            <i class="mdi mdi-refresh me-1"></i>Reset Filter
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered" id="absensiTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Anggota</th>
                                <th>Kegiatan</th>
                                <th>Status</th>
                                <th>Waktu Absen</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($absensi) && is_array($absensi)): ?>
                                <?php $no = 1; foreach ($absensi as $row): ?>
                                    <tr data-kegiatan-id="<?= $row['id_kegiatan'] ?>">
                                        <td><?= $no++; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-2">
                                                    <span class="avatar-initial rounded-circle bg-label-primary">
                                                        <?= substr($row['nama_lengkap'], 0, 1) ?>
                                                    </span>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0"><?= esc($row['nama_lengkap']); ?></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <small class="fw-semibold"><?= esc($row['nama_kegiatan']); ?></small>
                                        </td>
                                        <td>
                                            <?php
                                            $badge_class = 'secondary';
                                            $icon = 'mdi-help-circle';
                                            switch($row['status_hadir']) {
                                                case 'hadir': 
                                                    $badge_class = 'success'; 
                                                    $icon = 'mdi-check-circle';
                                                    break;
                                                case 'izin': 
                                                    $badge_class = 'warning'; 
                                                    $icon = 'mdi-information';
                                                    break;
                                                case 'alfa': 
                                                    $badge_class = 'danger'; 
                                                    $icon = 'mdi-close-circle';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge bg-<?= $badge_class ?>">
                                                <i class="mdi <?= $icon ?> me-1"></i>
                                                <?= esc(ucfirst($row['status_hadir'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <small><?= date('d M Y, H:i', strtotime($row['waktu_absen'])); ?></small>
                                        </td>
                                        <td>
                                            <span class="text-muted"><?= esc($row['keterangan'] ?: '-'); ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-clipboard-alert-outline mdi-48px d-block mb-2"></i>
                                            <p>Belum ada data absensi.</p>
                                        </div>
                                    </td>
                                </tr>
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
    var table;
    if ($.fn && $.fn.DataTable && $('#absensiTable').length) {
        try {
            table = $('#absensiTable').DataTable({
                "paging": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "responsive": true,
                "order": [[4, 'desc']],
                "language": {
                    "search": "Cari:",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data tidak ditemukan",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data tersedia",
                    "infoFiltered": "(difilter dari _MAX_ total data)",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                }
            });
        } catch (e) {
            console.warn('DataTable init failed:', e);
        }
    }

    $('#filterKegiatan').on('change', function() {
        var kegiatanId = $(this).val();
        
        if (table) {
            if (kegiatanId === '') {
                table.column(2).search('').draw();
            } else {
                var selectedText = $('#filterKegiatan option:selected').text();
                table.column(2).search('^' + selectedText + '$', true, false).draw();
            }
        }
    });

    $('#btnResetFilter').on('click', function() {
        $('#filterKegiatan').val('').trigger('change');
        if (table) {
            table.search('').columns().search('').draw();
        }
    });
});
</script>

<?= $this->endSection(); ?>
