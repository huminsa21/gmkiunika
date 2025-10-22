<?= $this->extend('templates/doctype'); ?>
<?= $this->section('content'); ?>

<!-- Form Tambah Kegiatan -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Card -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Tambah Kegiatan</h3>
                </div>
                <div class="card-body">
                    <!-- Flashdata for errors -->
                    <?php if (session()->getFlashdata('errors')) : ?>
                        <div class="alert alert-danger">
                            <ul>
                                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                    <?php endif ?>

                    <!-- Flashdata for success message -->
                    <?php if (session()->getFlashdata('message')) : ?>
                        <div class="alert alert-success">
                            <?= session()->getFlashdata('message') ?>
                        </div>
                    <?php endif ?>

                    <!-- Form -->
                    <form action="/menu/ref_addbk" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="kd_kegiatan" class="form-label">Kode Kegiatan</label>
                            <input type="text" class="form-control" id="kd_kegiatan" name="kd_kegiatan" value="<?= old('kd_kegiatan') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="nm_bentukkegiatan" class="form-label">Nama Bentuk Kegiatan</label>
                            <input type="text" class="form-control" id="nm_bentukkegiatan" name="nm_bentukkegiatan" value="<?= old('nm_bentukkegiatan') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" required><?= old('keterangan') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <input type="text" class="form-control" id="status" name="status" value="<?= old('status') ?>" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
