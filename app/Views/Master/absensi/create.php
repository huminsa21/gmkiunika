<?= $this->extend('templates/doctype'); ?>
<?= $this->section('content'); ?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <a href="<?= base_url('master/absensi/myAttendance'); ?>" class="btn btn-sm btn-secondary me-3">
                        <i class="mdi mdi-arrow-left"></i>
                    </a>
                    <div>
                        <h4 class="card-title mb-1">
                            <i class="mdi mdi-clipboard-edit-outline me-2"></i>Isi Absensi Kegiatan
                        </h4>
                        <p class="text-muted mb-0">Lengkapi formulir di bawah untuk mencatat kehadiran Anda.</p>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Alert Messages -->
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <h4 class="alert-heading d-flex align-items-center">
                            <i class="mdi mdi-alert-circle-outline mdi-24px me-2"></i>Terdapat kesalahan!
                        </h4>
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <h4 class="alert-heading d-flex align-items-center">
                            <i class="mdi mdi-alert-circle-outline mdi-24px me-2"></i>Error!
                        </h4>
                        <p class="mb-0"><?= session()->getFlashdata('error') ?></p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('master/absensi/store'); ?>" method="post" id="formAbsensi">
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="id_kegiatan" class="form-label">
                                Pilih Kegiatan <span class="text-danger">*</span>
                            </label>
                            <select class="form-select <?= isset($validation) && $validation->hasError('id_kegiatan') ? 'is-invalid' : '' ?>" 
                                    id="id_kegiatan" name="id_kegiatan" required>
                                <option value="">-- Pilih Kegiatan --</option>
                                <?php if (empty($kegiatan)): ?>
                                    <option value="" disabled>Tidak ada kegiatan tersedia</option>
                                <?php else: ?>
                                    <?php foreach ($kegiatan as $k): ?>
                                        <option value="<?= $k['id_kegiatan'] ?>" 
                                            <?= old('id_kegiatan') == $k['id_kegiatan'] ? 'selected' : '' ?>>
                                            <?= esc($k['nama_kegiatan']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <?php if (isset($validation) && $validation->hasError('id_kegiatan')): ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('id_kegiatan') ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="status_hadir" class="form-label">
                                Status Kehadiran <span class="text-danger">*</span>
                            </label>
                            <select class="form-select <?= isset($validation) && $validation->hasError('status_hadir') ? 'is-invalid' : '' ?>" 
                                    id="status_hadir" name="status_hadir" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="hadir" <?= old('status_hadir') == 'hadir' ? 'selected' : '' ?>>
                                    ✅ Hadir
                                </option>
                                <option value="izin" <?= old('status_hadir') == 'izin' ? 'selected' : '' ?>>
                                    ℹ️ Izin
                                </option>
                                <option value="alfa" <?= old('status_hadir') == 'alfa' ? 'selected' : '' ?>>
                                    ❌ Alfa
                                </option>
                            </select>
                            <?php if (isset($validation) && $validation->hasError('status_hadir')): ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('status_hadir') ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control <?= isset($validation) && $validation->hasError('keterangan') ? 'is-invalid' : '' ?>" 
                                      id="keterangan" name="keterangan" rows="3" 
                                      placeholder="Keterangan tambahan (opsional)" 
                                      maxlength="500"><?= old('keterangan') ?></textarea>
                            <div class="form-text">
                                <i class="mdi mdi-information-outline"></i>
                                Maksimal 500 karakter
                            </div>
                            <?php if (isset($validation) && $validation->hasError('keterangan')): ?>
                                <div class="invalid-feedback">
                                    <?= $validation->getError('keterangan') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-content-save me-1"></i>Simpan Absensi
                        </button>
                        <a href="<?= base_url('master/absensi/myAttendance'); ?>" class="btn btn-label-secondary">
                            <i class="mdi mdi-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>