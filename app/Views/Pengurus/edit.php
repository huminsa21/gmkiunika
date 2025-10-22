<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Manajemen Pengurus /</span> Edit Data
        </h4>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Form Edit Pengurus</h5>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <h6 class="alert-heading mb-1">Terdapat kesalahan validasi:</h6>
                        <ul>
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('pengurus/update/' . $pengurus['id_pengurus']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT"> <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="id_anggota" class="form-label">ID Anggota <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="id_anggota" name="id_anggota" value="<?= old('id_anggota', $pengurus['id_anggota']) ?>" required>
                                <small class="form-text">Masukkan ID dari tabel anggota.</small>
                            </div>

                            <div class="mb-3">
                                <label for="jabatan_utama" class="form-label">Jabatan Utama <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="jabatan_utama" name="jabatan_utama" value="<?= old('jabatan_utama', $pengurus['jabatan_utama']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="bidang" class="form-label">Bidang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="bidang" name="bidang" value="<?= old('bidang', $pengurus['bidang']) ?>" required>
                            </div>

                             <div class="mb-3">
                                <label for="nama_departemen" class="form-label">Nama Departemen</label>
                                <input type="text" class="form-control" id="nama_departemen" name="nama_departemen" value="<?= old('nama_departemen', $pengurus['nama_departemen']) ?>">
                            </div>

                            <div class="mb-3">
                                <label for="tingkatan" class="form-label">Tingkatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="tingkatan" name="tingkatan" value="<?= old('tingkatan', $pengurus['tingkatan']) ?>" required>
                            </div>

                             <div class="mb-3">
                                <label for="status_jabatan" class="form-label">Status Jabatan <span class="text-danger">*</span></label>
                                <select class="form-select" id="status_jabatan" name="status_jabatan" required>
                                    <option value="Aktif" <?= old('status_jabatan', $pengurus['status_jabatan']) == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="Non-Aktif" <?= old('status_jabatan', $pengurus['status_jabatan']) == 'Non-Aktif' ? 'selected' : '' ?>>Non-Aktif</option>
                                    <option value="Selesai" <?= old('status_jabatan', $pengurus['status_jabatan']) == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="periode" class="form-label">Periode <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="periode" name="periode" value="<?= old('periode', $pengurus['periode']) ?>" placeholder="Contoh: 2024/2025" required>
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_mulai" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="<?= old('tanggal_mulai', $pengurus['tanggal_mulai']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                                <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" value="<?= old('tanggal_selesai', $pengurus['tanggal_selesai']) ?>">
                            </div>

                             <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3"><?= old('keterangan', $pengurus['keterangan']) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="dokumen_sk" class="form-label">Dokumen SK (PDF)</label>
                                <input class="form-control" type="file" id="dokumen_sk" name="dokumen_sk" accept=".pdf">
                                <small class="form-text">Biarkan kosong jika tidak ingin mengubah file.</small>
                            </div>

                            <div class="mb-3">
                                <label for="foto_jabatan" class="form-label">Foto Jabatan (JPG/PNG)</label>
                                <input class="form-control" type="file" id="foto_jabatan" name="foto_jabatan" accept="image/png, image/jpeg">
                                <small class="form-text">Biarkan kosong jika tidak ingin mengubah foto.</small>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end">
                        <a href="<?= site_url('pengurus') ?>" class="btn btn-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-primary">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>