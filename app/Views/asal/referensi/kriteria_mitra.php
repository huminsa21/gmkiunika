<?= $this->extend('templates/doctype'); ?> 

<!--Tempat Edit Content -->
<?= $this->section('content'); ?>

   <!-- Content wrapper -->
   <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-6"><span class="text-muted fw-light">Referensi/Kriteria Mitra</span></h4>

    <!-- Card for DataTables -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Daftar Kriteria Mitra</h5>
            <div class="card-tools">
                <!-- Tombol Tambah Data -->
                <a href="<?= base_url('referensi/ref_addkriteria') ?>" class="btn btn-primary btn-sm">Tambah Kriteria Mitra</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">        
                <table id="kriteria" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode</th>
                            <th>Nama Klasifikasi</th>
                            <th>Keterangan</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($kriteria)): ?>
                        <?php foreach ($kriteria as $row): ?>
                            <tr>
                                <td><?= esc($row['id']); ?></td>
                                <td><?= esc($row['kode_klasifikasi']); ?></td> <!-- Pastikan kolom ini ada -->
                                <td><?= esc($row['nm_klasifikasi']); ?></td> <!-- Pastikan kolom ini ada -->
                                <td><?= esc($row['keterangan']); ?></td>
                                <td>
                                    <!-- Tombol Edit dan Delete, jika diperlukan -->
                                    <!-- <a href="/referensi/ref_editks/<?//= esc($row['id']); ?>" class="btn btn-primary btn-sm">Edit</a> -->
                                    <!-- <a href="<?= base_url('referensi/ref_deleteks/') ?><?= esc($row['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?');">Delete</a> -->
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">Tidak ada data ditemukan.</td>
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
        $('#kriteria').DataTable({
            "paging": true,
            "searching": true
        });
    });
</script>

<!-- / Content -->
<?= $this->endSection(); ?>
