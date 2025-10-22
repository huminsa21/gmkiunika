<?= $this->extend('templates/doctype'); ?>
<?= $this->section('content'); ?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Referensi /</span> Edit Sumberdana
    </h4>

    <div class="card mb-4">
        <div class="card-body">
            <!-- Form untuk Edit Sumberdana -->
            <form action="<?= base_url('referensi/ref_updatedana/' . $sumberdana['id']); ?>" method="post">
                <?= csrf_field(); ?>

                <div class="mb-3">
                    <label for="sumber_dana" class="form-label">Sumberdana</label>
                    <input type="text" name="sumber_dana" 
                           class="form-control" 
                           value="<?= esc($sumberdana['sumber_dana']); ?>" 
                           required>
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea name="keterangan" 
                              class="form-control" 
                              required><?= esc($sumberdana['keterangan']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="on" <?= ($sumberdana['status'] == 'on') ? 'selected' : ''; ?>>On</option>
                        <option value="off" <?= ($sumberdana['status'] == 'off') ? 'selected' : ''; ?>>Off</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="<?= base_url('referensi/ref_sumberdana') ?>" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
