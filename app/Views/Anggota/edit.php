<?= $this->extend('templates/doctype'); ?>

<!-- Tempat Edit Content -->
<?= $this->section('content'); ?>
<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-1">Edit Data Anggota</h4>
                <p class="text-muted mb-0">Perbarui data untuk: <strong><?= esc($anggota['nama_lengkap'] ?? '') ?></strong></p>
            </div>

            <div class="card-body">
                <!-- Tampilkan error validasi jika ada -->
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <h4 class="alert-heading d-flex align-items-center">
                            <i class="mdi mdi-alert-circle-outline mdi-24px me-2"></i>Terjadi Kesalahan!
                        </h4>
                        <ul class="mt-2 mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('anggota/update/' . $anggota['id_anggota']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">

                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_lengkap" id="nama_lengkap" value="<?= esc($anggota['nama_lengkap'] ?? '') ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="nama_panggilan" class="form-label">Nama Panggilan</label>
                                <input type="text" name="nama_panggilan" id="nama_panggilan" value="<?= esc($anggota['nama_panggilan'] ?? '') ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="nim" class="form-label">NIM</label>
                                <input type="text" name="nim" id="nim" value="<?= esc($anggota['nim'] ?? '') ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="fakultas" class="form-label">Fakultas</label>
                                <input type="text" name="fakultas" id="fakultas" value="<?= esc($anggota['fakultas'] ?? '') ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="program_studi" class="form-label">Program Studi</label>
                                <input type="text" name="program_studi" id="program_studi" value="<?= esc($anggota['program_studi'] ?? '') ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="nomor_anggota" class="form-label">Nomor Anggota</label>
                                <input type="text" name="nomor_anggota" id="nomor_anggota" value="<?= esc($anggota['nomor_anggota'] ?? '') ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" id="jenis_kelamin" class="form-select">
                                    <option value="L" <?= ($anggota['jenis_kelamin'] ?? '') == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="P" <?= ($anggota['jenis_kelamin'] ?? '') == 'P' ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" value="<?= esc($anggota['tempat_lahir'] ?? '') ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="<?= esc($anggota['tanggal_lahir'] ?? '') ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea name="alamat" id="alamat" rows="3" class="form-control"><?= esc($anggota['alamat'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="no_hp" class="form-label">No. HP</label>
                                <input type="tel" name="no_hp" id="no_hp" value="<?= esc($anggota['no_hp'] ?? '') ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" value="<?= esc($anggota['email'] ?? '') ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="komisariat" class="form-label">Komisariat</label>
                                <input type="text" name="komisariat" id="komisariat" value="<?= esc($anggota['komisariat'] ?? '') ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="cabang" class="form-label">Cabang</label>
                                <input type="text" name="cabang" id="cabang" value="<?= esc($anggota['cabang'] ?? '') ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="status_keanggotaan" class="form-label">Status Keanggotaan</label>
                                <select name="status_keanggotaan" id="status_keanggotaan" class="form-select">
                                    <option value="Aktif" <?= ($anggota['status_keanggotaan'] ?? '') == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="Non-Aktif" <?= ($anggota['status_keanggotaan'] ?? '') == 'Non-Aktif' ? 'selected' : '' ?>>Non-Aktif</option>
                                    <option value="Alumni" <?= ($anggota['status_keanggotaan'] ?? '') == 'Alumni' ? 'selected' : '' ?>>Alumni</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="tanggal_daftar" class="form-label">Tanggal Daftar</label>
                                <input type="date" name="tanggal_daftar" id="tanggal_daftar" value="<?= esc($anggota['tanggal_daftar'] ?? '') ?>" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="foto" class="form-label">Ganti Foto (Opsional)</label>
                                <div class="mb-2">
                                    <img src="<?= $anggota['foto'] ? base_url('uploads/foto_anggota/' . $anggota['foto']) : 'https://placehold.co/64x64/E2E8F0/A0AEC0?text=??' ?>" alt="Foto saat ini" class="rounded" style="width: 64px; height: 64px; object-fit: cover;">
                                </div>
                                <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                                <input type="hidden" name="foto_lama" value="<?= esc($anggota['foto'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="<?= base_url('anggota') ?>" class="btn btn-secondary">
                            <i class="mdi mdi-arrow-left me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-content-save me-1"></i>Update Anggota
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
        </div>
    </div>

</body>
</html>
