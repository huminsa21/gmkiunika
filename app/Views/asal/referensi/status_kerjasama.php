<?= $this->extend('templates/doctype'); ?>

<!--Tempat Edit Content -->
<?= $this->section('content'); ?>

   <!-- Content wrapper -->
   <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-6"><span class="text-muted fw-light">Referensi/</span> Status Kerjasama</h4>

    <!-- Card for DataTables -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Daftar Status Kerjasama</h5>
            <div class="card-tools d-flex justify-content-end"> <!-- Added flex utilities -->
                <!-- Tombol Tambah Data -->
                <a href="<?= base_url('referensi/ref_addks') ?>" class="btn btn-primary btn-sm">Tambah Kerjasama</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">        
                <table id="kerjasama" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($kerjasama)): ?>
                            <?php foreach ($kerjasama as $row): ?>
                                <tr>
                                    <td><?= esc($row['id']); ?></td>
                                    <td><?= esc($row['nm_status']); ?></td>
                                    <td><?= esc($row['ket']); ?></td>
                                    <td class="d-flex justify-content-start"> <!-- Added flex utilities -->
                                        <a href="<?= base_url('referensi/ref_editks/') ?><?= esc($row['id']); ?>" class="btn btn-primary btn-sm me-2">Edit</a>
                                        <a href="<?= base_url('referensi/ref_deleteks/') ?><?= esc($row['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?');">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4">Tidak ada data ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#kerjasama').DataTable({
            "paging": true,
            "searching": true
        });
    });
</script>

<!-- / Content -->
<?= $this->endSection(); ?>
