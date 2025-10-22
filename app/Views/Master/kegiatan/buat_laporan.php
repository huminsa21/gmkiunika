<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<div class="content-wrapper">
    <div class="container-xxxl flex-grow-1 container-p-y">
        
        <!-- Header -->
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">Buat Laporan Kegiatan</h4>
                    <p class="text-muted mb-0">Kegiatan: <strong><?= esc($kegiatan['nama_kegiatan']) ?></strong></p>
                </div>
                <a href="<?= site_url('master/kegiatan/laporan/' . $kegiatan['id_kegiatan']) ?>" class="btn btn-secondary">
                    <i class="mdi mdi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body py-2">
                <div class="row">
                    <div class="col-md-4">
                        <small><strong>Tanggal:</strong> <?= $kegiatan['tanggal_mulai'] ? date('d/m/Y', strtotime($kegiatan['tanggal_mulai'])) : '-' ?></small>
                    </div>
                    <div class="col-md-4">
                        <small><strong>Status:</strong> <span class="badge bg-<?= $kegiatan['status'] == 'Selesai' ? 'success' : 'warning' ?>"><?= esc($kegiatan['status']) ?></span></small>
                    </div>
                    <div class="col-md-4">
                        <small><strong>Jumlah Panitia:</strong> <?= $jumlah_panitia ?> orang</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form -->
        <form action="<?= site_url('master/kegiatan/simpan_laporan') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id_kegiatan" value="<?= $kegiatan['id_kegiatan'] ?>">

            <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                <h5 class="alert-heading"><i class="mdi mdi-alert me-2"></i>Terdapat Kesalahan</h5>
                <ul class="mb-0">
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="mdi mdi-file-document-outline me-1"></i>Informasi Laporan</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Jenis Laporan <span class="text-danger">*</span></label>
                            <select name="jenis_laporan" class="form-select" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="Laporan Awal">Laporan Awal</option>
                                <option value="Laporan Akhir">Laporan Akhir</option>
                                <option value="Laporan Keuangan">Laporan Keuangan</option>
                                <option value="Laporan Evaluasi">Laporan Evaluasi</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Target Peserta</label>
                            <input type="number" name="jumlah_peserta_target" class="form-control" min="0" placeholder="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Peserta Hadir</label>
                            <input type="number" name="jumlah_peserta_hadir" class="form-control" min="0" placeholder="0">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="mdi mdi-chart-line me-1"></i>Evaluasi & Anggaran</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Rating Kepuasan (0-5)</label>
                            <input type="number" name="rating_kepuasan_peserta" class="form-control" step="0.1" min="0" max="5" placeholder="4.5">
                            <small class="text-muted">Skala 0-5 (desimal diperbolehkan)</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Anggaran Rencana (Rp)</label>
                            <input type="number" name="anggaran_rencana" class="form-control" min="0" step="1000" 
                                   value="<?= $default_anggaran_rencana ?>" placeholder="1000000">
                            <small class="text-muted">Default: Rp <?= number_format($default_anggaran_rencana ?? 0, 0, ',', '.') ?></small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Anggaran Realisasi (Rp)</label>
                            <input type="number" name="anggaran_realisasi" class="form-control" min="0" step="1000"
                                   value="<?= $default_anggaran_realisasi ?>" placeholder="800000">
                            <small class="text-muted">Default: Rp <?= number_format($default_anggaran_realisasi ?? 0, 0, ',', '.') ?></small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sumber Dana</label>
                            <input type="text" name="sumber_dana" class="form-control" placeholder="APBD, Swadaya, Sponsor, dll">
                            <small class="text-muted">Contoh: APBD Kabupaten, Swadaya Anggota, Sponsor PT ABC</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Keterangan Keuangan</label>
                            <textarea name="keterangan_keuangan" class="form-control" rows="2" 
                                      placeholder="Catatan tambahan terkait keuangan kegiatan..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="mdi mdi-text-box-outline me-1"></i>Deskripsi Laporan</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Ringkasan Kegiatan</label>
                            <textarea name="ringkasan_kegiatan" class="form-control" rows="3" 
                                      placeholder="Tuliskan ringkasan pelaksanaan kegiatan..."></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Pencapaian Target</label>
                            <textarea name="pencapaian_target" class="form-control" rows="3"
                                      placeholder="Jelaskan pencapaian target yang telah diraih..."></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Kendala & Hambatan</label>
                            <textarea name="kendala_hambatan" class="form-control" rows="2"
                                      placeholder="Jelaskan kendala yang dihadapi..."></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Pembelajaran</label>
                            <textarea name="pembelajaran" class="form-control" rows="2"
                                      placeholder="Pelajaran yang didapat dari kegiatan..."></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Rekomendasi</label>
                            <textarea name="rekomendasi" class="form-control" rows="2"
                                      placeholder="Saran untuk kegiatan selanjutnya..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="mdi mdi-paperclip me-1"></i>Upload Dokumen Pendukung</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label d-flex align-items-center">
                                <i class="mdi mdi-file-document text-primary me-2"></i>
                                Dokumen Laporan
                            </label>
                            <input type="file" name="dokumen_laporan" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx">
                            <small class="text-muted">PDF, Word, Excel (Max: 5MB)</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label d-flex align-items-center">
                                <i class="mdi mdi-camera text-success me-2"></i>
                                Foto Kegiatan (PDF)
                            </label>
                            <input type="file" name="dokumen_foto" class="form-control" accept=".pdf">
                            <small class="text-muted">Format PDF (Max: 10MB)</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label d-flex align-items-center">
                                <i class="mdi mdi-clipboard-text text-warning me-2"></i>
                                Dokumen Absensi
                            </label>
                            <input type="file" name="dokumen_absensi" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx">
                            <small class="text-muted">PDF, Word, Excel (Max: 3MB)</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body d-flex justify-content-between">
                    <a href="<?= site_url('master/kegiatan/laporan/' . $kegiatan['id_kegiatan']) ?>" class="btn btn-secondary">
                        <i class="mdi mdi-close me-1"></i>Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="mdi mdi-content-save me-1"></i>Simpan Laporan
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>
<?= $this->endSection(); ?>