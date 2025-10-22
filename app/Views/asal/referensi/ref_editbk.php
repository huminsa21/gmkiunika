<?= $this->extend('templates/doctype'); ?>
<?= $this->section('content'); ?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-6">
        <span class="text-muted fw-light">Referensi /</span> Edit Bentuk Kegiatan
    </h4>

    <div class="card mb-4">
        <div class="card-body">
            <!-- Form untuk Edit Kegiatan -->
            <form action="<?= base_url('referensi/ref_update/' . $kegiatan['id']); ?>" method="post">
                <?= csrf_field(); ?>

                <div class="mb-3">
                    <label for="nm_bentukkegiatan" class="form-label">Nama Kegiatan</label>
                    <input type="text" name="nm_bentukkegiatan" 
                           class="form-control" 
                           value="<?= esc($kegiatan['nm_bentukkegiatan']); ?>" 
                           required>
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea name="keterangan" 
                              class="form-control" 
                              required><?= esc($kegiatan['keterangan']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="kd_kegiatan" class="form-label">Kode Kegiatan</label>
                    <input type="text" name="kd_kegiatan" 
                           class="form-control" 
                           value="<?= esc($kegiatan['kd_kegiatan']); ?>">
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="on" <?= ($kegiatan['status'] == 'on') ? 'selected' : ''; ?>>On</option>
                        <option value="off" <?= ($kegiatan['status'] == 'off') ? 'selected' : ''; ?>>Off</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
