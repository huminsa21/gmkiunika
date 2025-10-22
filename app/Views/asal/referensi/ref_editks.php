<?= $this->extend('templates/doctype'); ?>
<?= $this->section('content'); ?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h3 class="py-3 mb-4">Edit Status Kerjasama</h3>

    <div class="card mb-4">
        <div class="card-body">
            <form action="<?= base_url('referensi/ref_updateks/') ?><?= esc($kerjasama['id']); ?>" method="post">
                <?= csrf_field(); ?>

                <div class="mb-3">
                    <label for="nm_status" class="form-label">Status</label>
                    <input type="text" name="nm_status" 
                           class="form-control" 
                           value="<?= esc($kerjasama['nm_status']); ?>" 
                           required>
                </div>

                <div class="mb-3">
                    <label for="ket" class="form-label">Keterangan</label>
                    <textarea name="ket" 
                              class="form-control" 
                              required><?= esc($kerjasama['ket']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="Aktif" <?= $kerjasama['status'] == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="Nonaktif" <?= $kerjasama['status'] == 'Nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">Update</button>
                    <a href="<?= base_url('referensi/ref_kerjasama/') ?>" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
