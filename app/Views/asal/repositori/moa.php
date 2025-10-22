<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-6"><span class="text-muted fw-light">Repositori/Memorandum of Aggreement (MoA)</span></h4>

     <div class="card">
        <div class="card-header">
            <h5 class="card-title">Daftar Kerjasama MOA</h5>
            <div class="card-tools">
                <!-- Tombol Tambah Data --> 
                <a href="/repositori/add_moa/" class="btn btn-primary btn-sm">Tambah Kerjasama MOA</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="mou" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Jenis Kerjasama</th>
                            <th>Judul</th>
                            <th>Instansi</th>
                            <th>Status</th>
                            <th>Masa Berlaku</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($moa)): ?>
                            <?php foreach ($moa as $index => $row): ?>
                                <tr>
                                    <td><?= $index + 1; ?></td>
                                    <td><?= esc($row['kode_kerjasama']); ?></td>
                                    <td><?= esc($row['judul_kerjasama']); ?></td>
                                    <td><?= esc($row['nm_institusi']); ?></td>
                                    <td><?= esc($row['status']); ?></td>
                                    <td><?= esc($row['tgl_mulai']) . ' -> ' . esc($row['tgl_akhir']); ?></td>
                                    <td>
                                    <a href="/repositori/repo_editmoa/<?= esc($row['id_kerjasama']); ?>" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="/repositori/deletemoa/<?= esc($row['id_kerjasama']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?');">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#mou').DataTable({
            "paging": true,
            "searching": true
        });
    });
</script>

<?= $this->endSection(); ?>
