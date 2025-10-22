<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<div class="content-wrapper">
    <div class="container-xxxl flex-grow-1 container-p-y">
        
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">Edit Laporan Kegiatan</h4>
                    <p class="text-muted mb-0">Edit laporan untuk: <strong><?= esc($kegiatan['nama_kegiatan']) ?></strong></p>
                </div>
                <a href="<?= site_url('master/kegiatan/laporan/' . $kegiatan['id_kegiatan']) ?>" class="btn btn-secondary">
                    <i class="mdi mdi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            
            <div class="card-body">
                <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <form action="<?= site_url('master/kegiatan/update_laporan/' . $laporan['id_laporan']) ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Jenis Laporan <span class="text-danger">*</span></label>
                            <select name="jenis_laporan" class="form-select" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option <?= ($laporan['jenis_laporan'] ?? '') == 'Laporan Awal' ? 'selected' : '' ?>>Laporan Awal</option>
                                <option <?= ($laporan['jenis_laporan'] ?? '') == 'Laporan Akhir' ? 'selected' : '' ?>>Laporan Akhir</option>
                                <option <?= ($laporan['jenis_laporan'] ?? '') == 'Laporan Keuangan' ? 'selected' : '' ?>>Laporan Keuangan</option>
                                <option <?= ($laporan['jenis_laporan'] ?? '') == 'Laporan Evaluasi' ? 'selected' : '' ?>>Laporan Evaluasi</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Target Peserta</label>
                            <input type="number" name="jumlah_peserta_target" class="form-control" min="0" 
                                   value="<?= old('jumlah_peserta_target', $laporan['jumlah_peserta_target'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Peserta Hadir</label>
                            <input type="number" name="jumlah_peserta_hadir" class="form-control" min="0"
                                   value="<?= old('jumlah_peserta_hadir', $laporan['jumlah_peserta_hadir'] ?? '') ?>">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Rating Kepuasan (0-5)</label>
                            <input type="number" name="rating_kepuasan_peserta" class="form-control" step="0.1" min="0" max="5"
                                   value="<?= old('rating_kepuasan_peserta', $laporan['rating_kepuasan_peserta'] ?? '') ?>">
                            <small class="text-muted">Skala 0-5 (desimal diperbolehkan)</small>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Anggaran Rencana (Rp)</label>
                            <input type="number" name="anggaran_rencana" class="form-control" min="0" step="1000"
                                   value="<?= old('anggaran_rencana', $laporan['anggaran_rencana'] ?? $default_anggaran_rencana) ?>">
                            <small class="text-muted">Default: Rp <?= number_format($default_anggaran_rencana ?? 0, 0, ',', '.') ?></small>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label">Anggaran Realisasi (Rp)</label>
                            <input type="number" name="anggaran_realisasi" class="form-control" min="0" step="1000"
                                   value="<?= old('anggaran_realisasi', $laporan['anggaran_realisasi'] ?? $default_anggaran_realisasi) ?>">
                            <small class="text-muted">Default: Rp <?= number_format($default_anggaran_realisasi ?? 0, 0, ',', '.') ?></small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Sumber Dana</label>
                            <input type="text" name="sumber_dana" class="form-control" 
                                   value="<?= old('sumber_dana', $laporan['sumber_dana'] ?? '') ?>"
                                   placeholder="APBD, Swadaya, Sponsor, dll">
                            <small class="text-muted">Contoh: APBD Kabupaten, Swadaya Anggota, Sponsor PT ABC</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Keterangan Keuangan</label>
                            <textarea name="keterangan_keuangan" class="form-control" rows="2" 
                                      placeholder="Catatan tambahan terkait keuangan kegiatan..."><?= old('keterangan_keuangan', $laporan['keterangan_keuangan'] ?? '') ?></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Ringkasan Kegiatan</label>
                            <textarea name="ringkasan_kegiatan" class="form-control" rows="4" 
                                      placeholder="Tuliskan ringkasan jalannya kegiatan..."><?= old('ringkasan_kegiatan', $laporan['ringkasan_kegiatan'] ?? '') ?></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Pencapaian Target</label>
                            <textarea name="pencapaian_target" class="form-control" rows="4"
                                      placeholder="Jelaskan pencapaian target yang telah diraih..."><?= old('pencapaian_target', $laporan['pencapaian_target'] ?? '') ?></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Kendala & Hambatan</label>
                            <textarea name="kendala_hambatan" class="form-control" rows="3"
                                      placeholder="Jelaskan kendala yang dihadapi..."><?= old('kendala_hambatan', $laporan['kendala_hambatan'] ?? '') ?></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Pembelajaran</label>
                            <textarea name="pembelajaran" class="form-control" rows="3"
                                      placeholder="Pelajaran yang didapat dari kegiatan..."><?= old('pembelajaran', $laporan['pembelajaran'] ?? '') ?></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Rekomendasi</label>
                            <textarea name="rekomendasi" class="form-control" rows="3"
                                      placeholder="Saran untuk kegiatan selanjutnya..."><?= old('rekomendasi', $laporan['rekomendasi'] ?? '') ?></textarea>
                        </div>

                        <!-- Upload Dokumen -->
                        <div class="col-12"><hr><h5 class="mb-3">Upload Dokumen</h5></div>

                        <div class="col-md-4">
                            <label class="form-label d-flex align-items-center">
                                <i class="mdi mdi-file-document text-primary me-2"></i>
                                Dokumen Laporan
                            </label>
                            <input type="file" name="dokumen_laporan" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx">
                            <?php if(!empty($laporan['dokumen_laporan'])): ?>
                            <small class="text-success">
                                <i class="mdi mdi-file-check"></i> <?= basename($laporan['dokumen_laporan']) ?>
                                <a href="<?= site_url('uploads/laporan/' . $laporan['dokumen_laporan']) ?>" target="_blank" class="ms-2">
                                    <i class="mdi mdi-eye"></i> Lihat
                                </a>
                            </small>
                            <?php endif; ?>
                            <small class="text-muted d-block">PDF, Word, Excel (Max: 5MB)</small>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-flex align-items-center">
                                <i class="mdi mdi-camera text-success me-2"></i>
                                Foto Kegiatan (PDF)
                            </label>
                            <input type="file" name="dokumen_foto" class="form-control" accept=".pdf">
                            <?php if(!empty($laporan['dokumen_foto'])): ?>
                            <small class="text-success">
                                <i class="mdi mdi-file-check"></i> <?= basename($laporan['dokumen_foto']) ?>
                                <a href="<?= site_url('uploads/laporan/' . $laporan['dokumen_foto']) ?>" target="_blank" class="ms-2">
                                    <i class="mdi mdi-eye"></i> Lihat
                                </a>
                            </small>
                            <?php endif; ?>
                            <small class="text-muted d-block">Format PDF (Max: 10MB)</small>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-flex align-items-center">
                                <i class="mdi mdi-clipboard-text text-warning me-2"></i>
                                Dokumen Absensi
                            </label>
                            <input type="file" name="dokumen_absensi" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx">
                            <?php if(!empty($laporan['dokumen_absensi'])): ?>
                            <small class="text-success">
                                <i class="mdi mdi-file-check"></i> <?= basename($laporan['dokumen_absensi']) ?>
                                <a href="<?= site_url('uploads/laporan/' . $laporan['dokumen_absensi']) ?>" target="_blank" class="ms-2">
                                    <i class="mdi mdi-eye"></i> Lihat
                                </a>
                            </small>
                            <?php endif; ?>
                            <small class="text-muted d-block">PDF, Word, Excel (Max: 3MB)</small>
                        </div>

                        <div class="col-12">
                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="<?= site_url('master/kegiatan/laporan/' . $kegiatan['id_kegiatan']) ?>" class="btn btn-secondary">
                                    <i class="mdi mdi-arrow-left me-1"></i>Batal
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="mdi mdi-content-save me-1"></i>Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection(); ?>
