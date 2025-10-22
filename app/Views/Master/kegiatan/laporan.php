<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<div class="content-wrapper">
    <div class="container-xxxl flex-grow-1 container-p-y">
        
        <!-- Header -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">Manajemen Laporan</h4>
                    <p class="text-muted mb-0">Laporan dan evaluasi untuk: <strong><?= esc($kegiatan['nama_kegiatan']) ?></strong></p>
                </div>
                <div>
                    <?php
                    // Cek akses: Admin/Pengurus atau Panitia Aktif
                    $canCreateLaporan = false;
                    if (in_array(session('level'), ['superadmin', 'admin', 'pengurus'])) {
                        $canCreateLaporan = true;
                    } else {
                        $db = \Config\Database::connect();
                        $isPanitia = $db->table('panitia_kegiatan')
                            ->where('id_kegiatan', $kegiatan['id_kegiatan'])
                            ->where('id_anggota', session('id_anggota'))
                            ->where('status', 'Aktif')
                            ->countAllResults() > 0;
                        $canCreateLaporan = $isPanitia;
                    }
                    ?>
                    
                    <?php if($canCreateLaporan): ?>
                    <a href="<?= site_url('master/kegiatan/buat_laporan/' . $kegiatan['id_kegiatan']) ?>" 
                       class="btn btn-primary me-2">
                        <i class="mdi mdi-plus me-1"></i>Buat Laporan
                    </a>
                    <?php endif; ?>
                    
                    <a href="<?= site_url('master/kegiatan') ?>" class="btn btn-secondary">
                        <i class="mdi mdi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Deskripsi:</strong> <?= esc($kegiatan['deskripsi'] ?? '-') ?></p>
                        <p><strong>Tanggal:</strong> <?= $kegiatan['tanggal_mulai'] ? date('d/m/Y', strtotime($kegiatan['tanggal_mulai'])) : '-' ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status Kegiatan:</strong> 
                            <span class="badge bg-<?= $kegiatan['status'] == 'Selesai' ? 'success' : ($kegiatan['status'] == 'Berjalan' ? 'primary' : 'warning') ?>">
                                <?= esc($kegiatan['status']) ?>
                            </span>
                        </p>
                        <p><strong>Penanggung Jawab:</strong> <?= esc($kegiatan['penanggung_jawab_nama'] ?? '-') ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Laporan -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Daftar Laporan</h5>
            </div>
            <div class="card-body">
                <?php if($laporan): ?>
                <?php if(!$canCreateLaporan): ?>
                <div class="alert alert-info mb-3">
                    <i class="mdi mdi-information-outline me-2"></i>
                    <strong>Informasi:</strong> Anda dapat melihat laporan, namun tidak memiliki akses untuk membuat atau mengedit laporan kegiatan ini.
                    Hanya admin, pengurus, atau panitia aktif yang dapat membuat laporan.
                </div>
                <?php endif; ?>
                
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Jenis Laporan</th>
                                <th>Versi</th>
                                <th>Partisipasi</th>
                                <th>Rating Kepuasan</th>
                                <th>Anggaran</th>
                                <th>Status</th>
                                <th>Pembuat</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($laporan as $l): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($l['jenis_laporan']) ?></strong>
                                    <?php if($l['jenis_laporan'] == 'Laporan Akhir'): ?>
                                    <br><small class="text-muted">Evaluasi Final</small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">v<?= $l['versi_laporan'] ?></td>
                                <td>
                                    <small>Target: <?= $l['jumlah_peserta_target'] ?: '0' ?></small><br>
                                    <small>Hadir: <?= $l['jumlah_peserta_hadir'] ?: '0' ?></small>
                                </td>
                                <td>
                                    <?php if($l['rating_kepuasan_peserta']): ?>
                                    <div class="text-warning">
                                        <?= str_repeat('★', round($l['rating_kepuasan_peserta'])) ?>
                                        <?= str_repeat('☆', 5 - round($l['rating_kepuasan_peserta'])) ?>
                                        <br><small><?= number_format($l['rating_kepuasan_peserta'], 1) ?>/5.0</small>
                                    </div>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <small>Rencana: <?= $l['anggaran_rencana'] ? 'Rp ' . number_format($l['anggaran_rencana'], 0, ',', '.') : '-' ?></small><br>
                                    <small>Realisasi: <?= $l['anggaran_realisasi'] ? 'Rp ' . number_format($l['anggaran_realisasi'], 0, ',', '.') : '-' ?></small>
                                </td>
                                <td>
                                    <?php
                                    $badge_class = [
                                        'Draft' => 'secondary',
                                        'Diserahkan' => 'info', 
                                        'Ditinjau' => 'warning',
                                        'Revisi' => 'danger',
                                        'Disetujui' => 'success'
                                    ][$l['status_laporan']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $badge_class ?>"><?= esc($l['status_laporan']) ?></span>
                                </td>
                                <td><?= esc($l['pembuat_laporan'] ?? '-') ?></td>
                                <td><?= date('d/m/Y', strtotime($l['created_at'])) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-info js-detail-laporan" 
                                                data-id="<?= $l['id_laporan'] ?>">
                                            <i class="mdi mdi-eye"></i>
                                        </button>
                                        
                                        <!-- Preview/Lihat Dokumen -->
                                        <?php if(!empty($l['dokumen_laporan']) || !empty($l['dokumen_foto']) || !empty($l['dokumen_absensi'])): ?>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button type="button" class="btn btn-outline-success dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="mdi mdi-file-eye"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <?php if(!empty($l['dokumen_laporan'])): ?>
                                                <li><a class="dropdown-item" href="<?= site_url('uploads/laporan/' . $l['dokumen_laporan']) ?>" target="_blank"><i class="mdi mdi-file-document"></i> Dokumen Laporan</a></li>
                                                <?php endif; ?>
                                                <?php if(!empty($l['dokumen_foto'])): ?>
                                                <li><a class="dropdown-item" href="<?= site_url('uploads/laporan/' . $l['dokumen_foto']) ?>" target="_blank"><i class="mdi mdi-camera"></i> Foto Kegiatan</a></li>
                                                <?php endif; ?>
                                                <?php if(!empty($l['dokumen_absensi'])): ?>
                                                <li><a class="dropdown-item" href="<?= site_url('uploads/laporan/' . $l['dokumen_absensi']) ?>" target="_blank"><i class="mdi mdi-clipboard-text"></i> Absensi</a></li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                        <?php endif; ?> 
                                        
                                        <!-- Tombol Edit - Hanya jika punya akses DAN status Draft/Revisi -->
                                        <?php if($canCreateLaporan && ($l['status_laporan'] == 'Draft' || $l['status_laporan'] == 'Revisi')): ?>
                                        <a href="<?= site_url('master/kegiatan/edit_laporan/' . $l['id_laporan']) ?>"
                                           class="btn btn-outline-warning">
                                            <i class="mdi mdi-pencil"></i>
                                        </a>
                                        <?php endif; ?>
                                        
                                        <!-- Tombol Update Status - Hanya Admin -->
                                        <?php if(in_array(session('level'), ['superadmin', 'admin'])): ?>
                                        <button type="button" class="btn btn-outline-primary js-update-status"
                                                data-id="<?= $l['id_laporan'] ?>" 
                                                data-current-status="<?= $l['status_laporan'] ?>">
                                            <i class="mdi mdi-check-circle"></i>
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?> 
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-4">
                    <i class="mdi mdi-file-document-outline mdi-48px text-muted d-block mb-2"></i>
                    <p class="text-muted">Belum ada laporan untuk kegiatan ini.</p>
                    
                    <?php if($canCreateLaporan): ?>
                    <a href="<?= site_url('master/kegiatan/buat_laporan/' . $kegiatan['id_kegiatan']) ?>" 
                       class="btn btn-primary">
                        <i class="mdi mdi-plus me-1"></i>Buat Laporan Pertama
                    </a>
                    <?php else: ?>
                    <p class="text-warning">
                        <i class="mdi mdi-lock-outline me-1"></i>
                        Anda tidak memiliki akses untuk membuat laporan kegiatan ini.
                    </p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<!-- Modal Detail Laporan -->
<div class="modal fade" id="detailLaporanModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-0">Detail Laporan</h5>
                    <small class="text-muted" id="detailJudulKegiatan">-</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Dokumen Terlampir - Pojok Kanan Atas -->
                <div id="dokumenAttachments" class="mb-3" style="display:none;">
                    <div class="d-flex gap-2 flex-wrap" id="dokumenBadges"></div>
                </div>
                
                <div id="detailLaporanContent">
                    <!-- Content akan diisi via AJAX -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="mdi mdi-close me-1"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Update Status Laporan (tetap ada) -->
<div class="modal fade" id="statusLaporanModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formStatusLaporan" action="#" method="post">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title"><i class="mdi mdi-check-circle-outline me-2"></i>Update Status Laporan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status" id="sl_status" required>
              <option value="Draft">Draft</option>
              <option value="Diserahkan">Diserahkan</option>
              <option value="Ditinjau">Ditinjau</option>
              <option value="Revisi">Revisi</option>
              <option value="Disetujui">Disetujui</option>
            </select>
          </div>
          <div>
            <label class="form-label">Catatan Pemeriksa (opsional)</label>
            <textarea class="form-control" name="catatan_pemeriksa" id="sl_catatan" rows="3" placeholder="Tambahkan catatan jika diperlukan"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="mdi mdi-close me-1"></i>Batal</button>
          <button type="submit" class="btn btn-primary"><i class="mdi mdi-content-save me-1"></i>Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
.doc-badge {
    display: inline-flex;
    align-items: center;
    padding: 8px 15px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.doc-badge:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}
.doc-badge i {
    font-size: 1.25rem;
    margin-right: 8px;
}
.doc-badge-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}
.doc-badge-success {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}
.doc-badge-warning {
    background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
    color: #333;
}
</style>

<script>
// Detail laporan via AJAX
$(document).on('click', '.js-detail-laporan', function() {
    const id = $(this).data('id');
    
    fetch(`<?= site_url('master/kegiatan/detail_laporan/') ?>${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderDetailLaporan(data.data);
                new bootstrap.Modal('#detailLaporanModal').show();
            }
        });
});

function renderDetailLaporan(data) {
    // Set judul kegiatan
    document.getElementById('detailJudulKegiatan').textContent = data.nama_kegiatan || '-';
    
    // Render dokumen badges
    const dokumenBadgesEl = document.getElementById('dokumenBadges');
    const dokumenAttachmentsEl = document.getElementById('dokumenAttachments');
    const baseUrlUploads = '<?= site_url('uploads/laporan/') ?>';
    let badgesHtml = '';
    
    if (data.dokumen_laporan) {
        badgesHtml += `<a href="${baseUrlUploads}${data.dokumen_laporan}" target="_blank"
                          class="doc-badge doc-badge-primary">
                          <i class="mdi mdi-file-document"></i>
                          <span>Dokumen Laporan</span>
                       </a>`;
    }
    if (data.dokumen_foto) {
        badgesHtml += `<a href="${baseUrlUploads}${data.dokumen_foto}" target="_blank"
                          class="doc-badge doc-badge-success">
                          <i class="mdi mdi-camera"></i>
                          <span>Foto Kegiatan</span>
                       </a>`;
    }
    if (data.dokumen_absensi) {
        badgesHtml += `<a href="${baseUrlUploads}${data.dokumen_absensi}" target="_blank"
                          class="doc-badge doc-badge-warning">
                          <i class="mdi mdi-clipboard-text"></i>
                          <span>Absensi</span>
                       </a>`;
    }
    
    if (badgesHtml) {
        dokumenBadgesEl.innerHTML = badgesHtml;
        dokumenAttachmentsEl.style.display = 'block';
    } else {
        dokumenAttachmentsEl.style.display = 'none';
    }
    
    // Render content utama
    const content = `
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card border">
                    <div class="card-body">
                        <h6 class="card-title text-primary mb-3">
                            <i class="mdi mdi-information-outline me-2"></i>Informasi Umum
                        </h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted" style="width: 140px;">Jenis Laporan</td>
                                <td><strong>${data.jenis_laporan || '-'}</strong></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Versi</td>
                                <td><span class="badge bg-secondary">v${data.versi_laporan || '1'}</span></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Status</td>
                                <td><span class="badge bg-success">${data.status_laporan || 'Draft'}</span></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Pembuat</td>
                                <td>${data.pembuat_laporan || '-'}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tanggal Dibuat</td>
                                <td>${new Date(data.created_at).toLocaleDateString('id-ID', {day: 'numeric', month: 'long', year: 'numeric'})}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card border">
                    <div class="card-body">
                        <h6 class="card-title text-success mb-3">
                            <i class="mdi mdi-chart-box-outline me-2"></i>Statistik & Evaluasi
                        </h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td class="text-muted" style="width: 140px;">Target Peserta</td>
                                <td><strong>${data.jumlah_peserta_target || '0'}</strong> orang</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Peserta Hadir</td>
                                <td><strong>${data.jumlah_peserta_hadir || '0'}</strong> orang</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Rating Kepuasan</td>
                                <td>
                                    ${data.rating_kepuasan_peserta ? 
                                        `<span class="text-warning">${'★'.repeat(Math.round(data.rating_kepuasan_peserta))}${'☆'.repeat(5 - Math.round(data.rating_kepuasan_peserta))}</span> 
                                         <strong>${parseFloat(data.rating_kepuasan_peserta).toFixed(1)}</strong>/5.0` 
                                        : '-'}
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Anggaran Rencana</td>
                                <td>${data.anggaran_rencana ? 'Rp ' + parseFloat(data.anggaran_rencana).toLocaleString('id-ID') : '-'}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Anggaran Realisasi</td>
                                <td>${data.anggaran_realisasi ? 'Rp ' + parseFloat(data.anggaran_realisasi).toLocaleString('id-ID') : '-'}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Sumber Dana</td>
                                <td>${data.sumber_dana || '-'}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        ${data.keterangan_keuangan ? `
        <div class="card border mt-3">
            <div class="card-body">
                <h6 class="card-title text-success mb-3">
                    <i class="mdi mdi-cash me-2"></i>Keterangan Keuangan
                </h6>
                <p class="text-justify">${data.keterangan_keuangan}</p>
            </div>
        </div>
        ` : ''}

        <div class="card border mt-3">
            <div class="card-body">
                <h6 class="card-title text-info mb-3">
                    <i class="mdi mdi-text-box-outline me-2"></i>Ringkasan Kegiatan
                </h6>
                <p class="text-justify">${data.ringkasan_kegiatan || '<em class="text-muted">Tidak ada ringkasan.</em>'}</p>
            </div>
        </div>

        <div class="card border mt-3">
            <div class="card-body">
                <h6 class="card-title text-success mb-3">
                    <i class="mdi mdi-target me-2"></i>Pencapaian Target
                </h6>
                <p class="text-justify">${data.pencapaian_target || '<em class="text-muted">Tidak ada data pencapaian.</em>'}</p>
            </div>
        </div>

        ${data.kendala_hambatan ? `
        <div class="card border mt-3">
            <div class="card-body">
                <h6 class="card-title text-danger mb-3">
                    <i class="mdi mdi-alert-circle-outline me-2"></i>Kendala & Hambatan
                </h6>
                <p class="text-justify">${data.kendala_hambatan}</p>
            </div>
        </div>
        ` : ''}

        ${data.pembelajaran ? `
        <div class="card border mt-3">
            <div class="card-body">
                <h6 class="card-title text-warning mb-3">
                    <i class="mdi mdi-lightbulb-outline me-2"></i>Pembelajaran
                </h6>
                <p class="text-justify">${data.pembelajaran}</p>
            </div>
        </div>
        ` : ''}

        ${data.rekomendasi ? `
        <div class="card border mt-3">
            <div class="card-body">
                <h6 class="card-title text-primary mb-3">
                    <i class="mdi mdi-comment-text-outline me-2"></i>Rekomendasi
                </h6>
                <p class="text-justify">${data.rekomendasi}</p>
            </div>
        </div>
        ` : ''}

        ${data.catatan_pemeriksa ? `
        <div class="alert alert-info mt-3">
            <h6 class="alert-heading"><i class="mdi mdi-message-text-outline me-2"></i>Catatan Pemeriksa</h6>
            <p class="mb-0">${data.catatan_pemeriksa}</p>
        </div>
        ` : ''}
    `;
    
    document.getElementById('detailLaporanContent').innerHTML = content;
}

// Handler tombol ceklis (update status)
$(document).on('click', '.js-update-status', function() {
  const id = $(this).data('id');
  const current = $(this).data('current-status') || 'Draft';
  const form = document.getElementById('formStatusLaporan');
  form.action = `<?= site_url('master/kegiatan/update_status_laporan/') ?>${id}`;
  document.getElementById('sl_status').value = current;
  document.getElementById('sl_catatan').value = '';
  new bootstrap.Modal('#statusLaporanModal').show();
});
</script>
<?= $this->endSection(); ?>