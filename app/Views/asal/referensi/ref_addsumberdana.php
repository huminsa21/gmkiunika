<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-6"><span class="text-muted fw-light">Referensi/</span> Tambah Status Kerjasama</h4>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">Tambah Sumber Dana</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('referensi/ref_storeSumberdana') ?>" method="post">
                <?= csrf_field(); ?>

                    <div class="mb-3">
                        <label for="sumber_dana" class="form-label">Sumberdana</label>
                        <input type="text" name="sumber_dana" class="form-control" required>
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

                    <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('referensi/ref_sumberdana') ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>  
</div>

<?= $this->endSection(); ?>
