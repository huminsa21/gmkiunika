<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-6"><span class="text-muted fw-light">Repositori/Memorandum of Understanding (MoU)</span></h4>

     <div class="card">
        <div class="card-header">
            <h5 class="card-title">Daftar Kerjasama MOU</h5>
            <div class="card-tools">
                <!-- Tombol Tambah Data --> 
                <a href="/repositori/add_mou/" class="btn btn-primary btn-sm">Tambah Kerjasama MOU</a>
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
                <?php if (!empty($mou)): ?>
                    <?php foreach ($mou as $index => $row): ?>
                        <tr>
                            <td><?= $index + 1; ?></td>
                            <td><?= esc($row['kode_kerjasama']); ?></td> <!-- Jenis kerjasama -->
                            <td><?= esc($row['judul_kerjasama']); ?></td> <!-- Judul -->
                            <td><?= esc($row['nm_institusi']); ?></td> <!-- Instansi -->
                            <td><?= esc($row['status']); ?></td> <!-- Status -->
                            <td><?= esc($row['tgl_mulai']) . ' -> ' . esc($row['tgl_akhir']); ?></td> <!-- Masa Berlaku -->
                            <td>
                                <!-- Tombol Edit -->
                                <a href="/repositori/repo_editmou/<?= esc($row['id_kerjasama']); ?>" class="btn btn-primary btn-sm">Edit</a>
                                <!-- Tombol Delete dengan konfirmasi -->
                                <a href="deletemou/<?= esc($row['id_kerjasama']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <!-- Memastikan colspan sesuai dengan jumlah kolom -->
                        <td colspan="7" class="text-center">Tidak ada data ditemukan.</td>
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
