<?= $this->extend('templates/doctype'); ?>
<?= $this->section('content'); ?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxxl flex-grow-1 container-p-y">
        <!-- User Info Card -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar avatar-lg me-3">
                        <span class="avatar-initial rounded-circle bg-label-primary">
                            <?= substr($nama_anggota, 0, 1) ?>
                        </span>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="mb-1"><?= esc($nama_anggota) ?></h5>
                        <p class="mb-0 text-muted">
                            <i class="mdi mdi-shield-check-outline me-1"></i>
                            Status: <?= esc($user_data['status_keanggotaan'] ?? 'Aktif') ?>
                        </p>
                    </div>
                    <div>
                        <div class="text-end">
                            <h4 class="mb-0 text-primary"><?= count($absensi) ?></h4>
                            <small class="text-muted">Total Absensi</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Absensi Table Card -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">
                        <i class="mdi mdi-account-clock-outline me-2"></i>Riwayat Absensi Saya
                    </h4>
                    <p class="text-muted mb-0">Daftar absensi kegiatan yang telah Anda ikuti.</p>
                </div>
                <div>
                    <button type="button" 
                            id="btnIsiAbsensi"
                            class="btn btn-primary">
                        <i class="mdi mdi-plus me-1"></i>Isi Absensi
                    </button>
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

                <?php if (session()->getFlashdata('info')): ?>
                    <div class="alert alert-info alert-dismissible" role="alert">
                        <h4 class="alert-heading d-flex align-items-center">
                            <i class="mdi mdi-information-outline mdi-24px me-2"></i>Informasi
                        </h4>
                        <p class="mb-0"><?= session()->getFlashdata('info') ?></p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-bordered" id="myAbsensiTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kegiatan</th>
                                <th>Status</th>
                                <th>Waktu Absen</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($absensi) && is_array($absensi)): ?>
                                <?php $no = 1; foreach ($absensi as $row): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td>
                                            <div>
                                                <small class="fw-semibold"><?= esc($row['nama_kegiatan']); ?></small>
                                            </div>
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
                                            <small>
                                                <i class="mdi mdi-clock-outline me-1"></i>
                                                <?= date('d M Y, H:i', strtotime($row['waktu_absen'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <span class="text-muted"><?= esc($row['keterangan'] ?: '-'); ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-clipboard-text-outline mdi-48px d-block mb-2"></i>
                                            <p class="mb-3">Anda belum memiliki riwayat absensi.</p>
                                            <button type="button" class="btn btn-sm btn-primary js-isi-absensi">
                                                <i class="mdi mdi-plus me-1"></i>Isi Absensi Sekarang
                                            </button>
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

<!-- SweetAlert2 (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
/* Custom styling untuk tombol SweetAlert2 */
.swal2-container { z-index: 20000 !important; }
.swal2-actions { gap: 0.75rem !important; }
.swal2-styled {
    font-size: 0.875rem !important;
    padding: 0.5rem 1.25rem !important;
    min-width: 100px !important;
    font-weight: 500 !important;
}
</style>

<script>
$(document).ready(function() {
    // Initialize DataTables
    if ($.fn && $.fn.DataTable && $('#myAbsensiTable').length) {
        try {
            $('#myAbsensiTable').DataTable({
                "paging": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "responsive": true,
                "order": [[3, 'desc']] // Sort by waktu_absen descending
            });
        } catch (e) {
            console.warn('DataTable init failed:', e);
        }
    }

    // Konfirmasi sebelum membuka halaman isi absensi
    $('#btnIsiAbsensi, .js-isi-absensi').on('click', function() {
        Swal.fire({
            icon: 'question',
            title: 'Konfirmasi',
            text: 'Apakah Anda ingin mengisi absensi kegiatan?',
            showCancelButton: true,
            confirmButtonText: 'Ya, Isi Absensi',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            buttonsStyling: false,
            customClass: { 
                confirmButton: 'btn btn-primary me-2', 
                cancelButton: 'btn btn-secondary' 
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('master/absensi/create'); ?>';
            }
        });
    });
});
</script>

<?= $this->endSection(); ?>