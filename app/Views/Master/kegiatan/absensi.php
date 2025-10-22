<?= $this->extend('templates/doctype'); ?>
<?= $this->section('content'); ?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="mb-3">Daftar Absensi</h4>

    <a href="<?= base_url('master/absensi/create'); ?>" class="btn btn-primary mb-3">+ Tambah Absensi</a>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Anggota</th>
                        <th>Kegiatan</th>
                        <th>Status</th>
                        <th>Waktu Absen</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($absensi as $row): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= esc($row['nama_lengkap']); ?></td>
                            <td><?= esc($row['nama_kegiatan']); ?></td>
                            <td><?= esc($row['status_kehadiran']); ?></td>
                            <td><?= esc($row['waktu_absen']); ?></td>
                            <td><?= esc($row['keterangan']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
