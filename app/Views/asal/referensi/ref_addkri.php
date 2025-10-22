<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-6"><span class="text-muted fw-light">Referensi/</span> Tambah Status Kerjasama</h4>

<div class="card mb-4">
    <h3>Kriteria Mitra</h3>
    <div class="card-header">
            <h5 class="card-title">Tambah Kriteria Mitra</h5>
        </div>
        <div class="card-body">

            <form action="<?= base_url('referensi/ref_storekriteria') ?>" method="post">
                <?= csrf_field(); ?>
                <div class="mb-3">
                    <label for="kode_klasifikasi" class="form-label">Kode Klasifikasi</label>
                    <input type="text" name="kode_klasifikasi" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="nm_klasifikasi" class="form-label">Klasifikasi Mitra</label>
                    <input type="text" name="nm_klasifikasi" class="form-control"  required>
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">Tambah</button>
                <a href="<?= base_url('referensi/ref_kriteriaMitra') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
