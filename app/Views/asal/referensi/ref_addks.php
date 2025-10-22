<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-6"><span class="text-muted fw-light">Referensi/</span> Tambah Status Kerjasama</h4>

    <!-- Card for Add Status Kerjasama -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">Tambah Status Kerjasama</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('referensi/ref_storeks') ?>" method="post">
                <?= csrf_field(); ?>

                <div class="mb-3">
                    <label for="nm_status" class="form-label">Status</label>
                    <input type="text" name="nm_status" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="ket" class="form-label">Keterangan</label>
                    <textarea name="ket" class="form-control" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('referensi/ref_kerjasama') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

</div>

<?= $this->endSection(); ?>
