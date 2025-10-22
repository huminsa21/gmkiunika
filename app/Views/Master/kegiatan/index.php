<?= $this->extend('templates/doctype'); ?>

<!-- Tempat Edit Content -->
<?= $this->section('content'); ?>
<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">Manajemen Kegiatan</h4>
                    <p class="text-muted mb-0">Daftar semua kegiatan yang terdaftar dalam sistem.</p>
                </div>
                <?php if(in_array(session('level'), ['superadmin', 'admin', 'pengurus'])): ?>
                <button type="button"
                        id="btnOpenAdd"
                        class="btn btn-primary">
                    <i class="mdi mdi-plus me-1"></i>Tambah Kegiatan
                </button>
                <?php endif; ?>
            </div>

            <div class="card-body">
                <!-- Tampilkan pesan sukses/error jika ada -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <h4 class="alert-heading d-flex align-items-center">
                            <i class="mdi mdi-check-circle-outline mdi-24px me-2"></i>Berhasil!
                        </h4>
                        <p class="mb-0"><?= session()->getFlashdata('success') ?></p>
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

                <div class="table-responsive">
                    <table class="table table-bordered" id="kegiatanTable">
                        <thead>
                            <tr>
                                <th>Nama Kegiatan</th>
                                <th>Lokasi</th>
                                <th>Tanggal</th>
                                <th>Jenis Kegiatan</th>
                                <th>Taksasi Anggaran</th>
                                <th>Anggaran Digunakan</th>
                                <th>Penanggung Jawab</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($kegiatan) && is_array($kegiatan)): ?>
                                <?php foreach ($kegiatan as $item): ?>
                                    <tr>
                                        <td>
                                            <div>
                                                <h6 class="mb-0"><?= esc($item['nama_kegiatan']) ?></h6>
                                                <?php if (!empty($item['deskripsi'])): ?>
                                                    <small class="text-muted"><?= esc(substr($item['deskripsi'], 0, 50)) ?><?= strlen($item['deskripsi']) > 50 ? '...' : '' ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td><?= esc($item['lokasi'] ?? '-') ?></td>
                                        <td>
                                            <?php if ($item['tanggal_mulai']): ?>
                                                <small class="fw-semibold"><?= date('d/m/Y', strtotime($item['tanggal_mulai'])) ?></small>
                                                <?php if ($item['tanggal_selesai'] && $item['tanggal_selesai'] != $item['tanggal_mulai']): ?>
                                                    <br><small class="text-muted">s/d <?= date('d/m/Y', strtotime($item['tanggal_selesai'])) ?></small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td><?= esc($item['jenis_kegiatan'] ?? '-') ?></td>
                                        <td><?= isset($item['anggaran_diajukan']) && $item['anggaran_diajukan'] !== null ? 'Rp ' . number_format((float)$item['anggaran_diajukan'], 0, ',', '.') : '-' ?></td>
                                        <td><?= isset($item['anggaran_disahkan']) && $item['anggaran_disahkan'] !== null ? 'Rp ' . number_format((float)$item['anggaran_disahkan'], 0, ',', '.') : '-' ?></td>
                                        <td>
                                            <div>
                                                <span class="fw-semibold"><?= esc($item['penanggung_jawab_nama'] ?? '-') ?></span>
                                                <?php if (!empty($item['penanggung_jawab_jabatan'])): ?>
                                                    <br><small class="text-muted"><?= esc($item['penanggung_jawab_jabatan']) ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                            $badgeClass = 'secondary';
                                            if ($item['status'] == 'Perencanaan') $badgeClass = 'warning';
                                            elseif ($item['status'] == 'Berjalan') $badgeClass = 'primary';
                                            elseif ($item['status'] == 'Selesai') $badgeClass = 'success';
                                            ?>
                                            <span class="badge bg-<?= $badgeClass ?>"><?= esc($item['status']) ?></span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-info js-show-detail"
                                                        data-kegiatan='<?= htmlspecialchars(json_encode($item), ENT_QUOTES, "UTF-8") ?>'>
                                                    <i class="mdi mdi-eye"></i>
                                                </button>

                                                <!-- Tombol Kelola Panitia - Hanya Admin & Pengurus -->
                                                <?php if(in_array(session('level'), ['superadmin', 'admin', 'pengurus'])): ?>
                                                <a href="<?= site_url('master/kegiatan/panitia/' . $item['id_kegiatan']) ?>" 
                                                   class="btn btn-sm btn-outline-success" title="Kelola Panitia">
                                                    <i class="mdi mdi-account-group"></i>
                                                </a>
                                                <?php endif; ?>

                                                <!-- Tombol Laporan - Semua yang punya akses -->
                                                <a href="<?= site_url('master/kegiatan/laporan/' . $item['id_kegiatan']) ?>" 
                                                   class="btn btn-sm btn-outline-warning" title="Laporan">
                                                    <i class="mdi mdi-file-document"></i>
                                                </a>

                                                <!-- Tombol Edit - Hanya Admin & Pengurus -->
                                                <?php if(in_array(session('level'), ['superadmin', 'admin', 'pengurus'])): ?>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-primary js-open-edit"
                                                        data-kegiatan='<?= htmlspecialchars(json_encode($item), ENT_QUOTES, "UTF-8") ?>'>
                                                    <i class="mdi mdi-pencil"></i>
                                                </button>
                                                <form action="<?= site_url('master/kegiatan/' . $item['id_kegiatan']) ?>" 
                                                      method="post" class="js-confirm-delete d-inline"
                                                      data-title="Konfirmasi Hapus"
                                                      data-text="Data kegiatan akan dihapus secara permanen!"
                                                      data-confirm-text="Ya, Hapus!"
                                                      data-cancel-text="Cancel">
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="mdi mdi-delete"></i>
                                                    </button>
                                                </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-calendar-outline mdi-48px d-block mb-2"></i>
                                            <p>Belum ada data kegiatan.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Kegiatan -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">
                    <i class="mdi mdi-calendar-outline me-2"></i>Detail Kegiatan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <tbody>
                            <tr>
                                <td class="fw-bold" style="width: 200px;">Nama Kegiatan</td>
                                <td class="fs-6" id="detailNamaKegiatan">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Deskripsi</td>
                                <td class="fs-6" id="detailDeskripsi">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Lokasi</td>
                                <td class="fs-6" id="detailLokasi">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tanggal Mulai</td>
                                <td class="fs-6" id="detailTanggalMulai">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tanggal Selesai</td>
                                <td class="fs-6" id="detailTanggalSelesai">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Status</td>
                                <td class="fs-6" id="detailStatus">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tanggal Dibuat</td>
                                <td class="fs-6" id="detailTanggalDibuat">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Jenis Kegiatan</td>
                                <td class="fs-6" id="detailJenisKegiatan">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Anggaran Diajukan</td>
                                <td class="fs-6" id="detailAnggaranDiajukan">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Anggaran Disahkan</td>
                                <td class="fs-6" id="detailAnggaranDisahkan">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Penanggung Jawab</td>
                                <td class="fs-6" id="detailPenanggungJawab">-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Panitia Kegiatan -->
                <hr class="my-3">
                <div id="panitiaSection">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0"><i class="mdi mdi-account-group-outline me-1"></i>Panitia Kegiatan</h6>
                        <small id="panitiaCount" class="text-muted"></small>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 35%;">Nama</th>
                                    <th style="width: 25%;">Jabatan Panitia</th>
                                    <th style="width: 25%;">Peran</th>
                                    <th style="width: 15%;">Status</th>
                                </tr>
                            </thead>
                            <tbody id="panitiaTableBody">
                                <tr><td colspan="4" class="text-center text-muted py-3">Memuat data panitia...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- End Panitia Kegiatan -->

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="mdi mdi-close me-1"></i>Tutup
                </button>
                <?php if(in_array(session('level'), ['superadmin', 'admin', 'pengurus'])): ?>
                <button type="button" class="btn btn-primary" id="btnEditFromModal">
                    <i class="mdi mdi-pencil me-1"></i>Edit Data
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Kegiatan -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formAddKegiatan" action="<?= site_url('master/kegiatan') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title" id="addModalLabel"><i class="mdi mdi-calendar-plus me-2"></i>Tambah Kegiatan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label">Nama Kegiatan <span class="text-danger">*</span></label>
              <input type="text" name="nama_kegiatan" class="form-control" required>
            </div>
            <div class="col-md-12">
              <label class="form-label">Deskripsi</label>
              <textarea name="deskripsi" class="form-control" rows="3"></textarea>
            </div>
            <div class="col-md-12">
              <label class="form-label">Lokasi</label>
              <input type="text" name="lokasi" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Tanggal Mulai</label>
              <input type="date" name="tanggal_mulai" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Tanggal Selesai</label>
              <input type="date" name="tanggal_selesai" class="form-control">
            </div>
            <div class="col-md-12">
              <label class="form-label">Status <span class="text-danger">*</span></label>
              <select name="status" class="form-select" required>
                <option value="">Pilih Status</option>
                <option value="Perencanaan">Perencanaan</option>
                <option value="Berjalan">Berjalan</option>
                <option value="Selesai">Selesai</option>
              </select>
            </div>
            <div class="col-md-12">
              <label class="form-label">Jenis Kegiatan</label>
              <select name="jenis_kegiatan" class="form-select">
                <option value="">Pilih Jenis</option>
                <option value="MAPER">MAPER</option>
                <option value="LKK">LKK</option>
                <option value="Seminar">Seminar</option>
                <option value="Ibadah">Ibadah</option>
                <option value="Aksi Sosial">Aksi Sosial</option>
                <option value="Pelatihan">Pelatihan</option>
                <option value="Rapat">Rapat</option>
                <option value="Lomba">Lomba</option>
                <option value="Bakti Sosial">Bakti Sosial</option>
                <option value="Internal">Internal</option>
                <option value="Eksternal">Eksternal</option>
                <option value="Lainnya">Lainnya</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Anggaran Diajukan (Rp)</label>
              <input type="number" name="anggaran_diajukan" class="form-control" min="0" step="1000" placeholder="mis. 1000000">
            </div>
            <div class="col-md-6">
              <label class="form-label">Anggaran Disahkan (Rp)</label>
              <input type="number" name="anggaran_disahkan" class="form-control" min="0" step="1000" placeholder="mis. 800000">
            </div>
            <div class="col-md-12">
              <label class="form-label">Penanggung Jawab</label>
              <select name="id_penanggung_jawab" class="form-select">
                <option value="">Pilih Pengurus</option>
                <?php foreach (($pengurusList ?? []) as $p): ?>
                  <option value="<?= (int)$p['id_pengurus'] ?>">
                    <?= esc($p['nama_lengkap']) ?><?= !empty($p['nama_jabatan']) ? ' (' . esc($p['nama_jabatan']) . ')' : '' ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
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

<!-- Modal Edit Kegiatan -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formEditKegiatan" action="#" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel"><i class="mdi mdi-calendar-edit me-2"></i>Edit Kegiatan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label">Nama Kegiatan <span class="text-danger">*</span></label>
              <input type="text" name="nama_kegiatan" id="edit_nama_kegiatan" class="form-control" required>
            </div>
            <div class="col-md-12">
              <label class="form-label">Deskripsi</label>
              <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3"></textarea>
            </div>
            <div class="col-md-12">
              <label class="form-label">Lokasi</label>
              <input type="text" name="lokasi" id="edit_lokasi" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Tanggal Mulai</label>
              <input type="date" name="tanggal_mulai" id="edit_tanggal_mulai" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Tanggal Selesai</label>
              <input type="date" name="tanggal_selesai" id="edit_tanggal_selesai" class="form-control">
            </div>
            <div class="col-md-12">
              <label class="form-label">Status <span class="text-danger">*</span></label>
              <select name="status" id="edit_status" class="form-select" required>
                <option value="">Pilih Status</option>
                <option value="Perencanaan">Perencanaan</option>
                <option value="Berjalan">Berjalan</option>
                <option value="Selesai">Selesai</option>
              </select>
            </div>
            <div class="col-md-12">
              <label class="form-label">Jenis Kegiatan</label>
              <select name="jenis_kegiatan" id="edit_jenis_kegiatan" class="form-select">
                <option value="">Pilih Jenis</option>
                <option value="MAPER">MAPER</option>
                <option value="LKK">LKK</option>
                <option value="Seminar">Seminar</option>
                <option value="Ibadah">Ibadah</option>
                <option value="Aksi Sosial">Aksi Sosial</option>
                <option value="Pelatihan">Pelatihan</option>
                <option value="Rapat">Rapat</option>
                <option value="Lomba">Lomba</option>
                <option value="Bakti Sosial">Bakti Sosial</option>
                <option value="Internal">Internal</option>
                <option value="Eksternal">Eksternal</option>
                <option value="Lainnya">Lainnya</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Anggaran Diajukan (Rp)</label>
              <input type="number" name="anggaran_diajukan" id="edit_anggaran_diajukan" class="form-control" min="0" step="1000">
            </div>
            <div class="col-md-6">
              <label class="form-label">Anggaran Disahkan (Rp)</label>
              <input type="number" name="anggaran_disahkan" id="edit_anggaran_disahkan" class="form-control" min="0" step="1000">
            </div>
            <div class="col-md-12">
              <label class="form-label">Penanggung Jawab</label>
              <select name="id_penanggung_jawab" id="edit_id_penanggung_jawab" class="form-select">
                <option value="">Pilih Pengurus</option>
                <?php foreach (($pengurusList ?? []) as $p): ?>
                  <option value="<?= (int)$p['id_pengurus'] ?>">
                    <?= esc($p['nama_lengkap']) ?><?= !empty($p['nama_jabatan']) ? ' (' . esc($p['nama_jabatan']) . ')' : '' ?>
                  </option>
                <?php endforeach; ?> 
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="mdi mdi-close me-1"></i>Batal</button>
          <button type="submit" class="btn btn-primary"><i class="mdi mdi-content-save me-1"></i>Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- SweetAlert2 (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
/* Custom styling untuk tombol SweetAlert2 - Ukuran lebih kecil dan jarak lebih renggang */
.swal2-container { z-index: 20000 !important; }

.swal2-actions {
    gap: 0.75rem !important; /* Jarak antar tombol */
}

.swal2-styled {
    font-size: 0.875rem !important; /* Ukuran font lebih kecil */
    padding: 0.5rem 1.25rem !important; /* Padding lebih kecil */
    min-width: 100px !important; /* Lebar minimum tombol */
    font-weight: 500 !important;
}

.swal2-popup {
    font-size: 0.95rem !important; /* Ukuran font popup */
}

.swal2-title {
    font-size: 1.25rem !important; /* Ukuran judul */
}

.swal2-html-container {
    font-size: 0.9rem !important; /* Ukuran teks konten */
}
</style>

<script>
$(document).ready(function() {
    $('#kegiatanTable').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "responsive": true
    });
});

// Base URL for building links in JS
const baseUrl = '<?= rtrim(base_url(), '/') ?>';
const siteUrl = '<?= rtrim(site_url(), '/') ?>';

// Helper format rupiah untuk detail modal
function fmtRp(val) {
  if (val === null || val === undefined || val === '') return '-';
  const n = Number(val);
  if (isNaN(n)) return '-';
  return 'Rp ' + n.toLocaleString('id-ID', { maximumFractionDigits: 0 });
}

// Konfirmasi sebelum membuka modal tambah
document.getElementById('btnOpenAdd')?.addEventListener('click', function() {
    Swal.fire({
        icon: 'question',
        title: 'Konfirmasi',
        text: 'Apakah Anda yakin ingin menambah data kegiatan baru?',
        showCancelButton: true,
        confirmButtonText: 'Ya, Tambah',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        buttonsStyling: false,
        customClass: { 
            confirmButton: 'btn btn-primary me-2', 
            cancelButton: 'btn btn-secondary' 
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const modal = new bootstrap.Modal(document.getElementById('addModal'));
            modal.show();
        }
    });
});

// Konfirmasi hapus dengan SweetAlert2
$(document).on('submit', 'form.js-confirm-delete', function(e) {
    e.preventDefault();
    const form = this;
    const title = $(form).data('title') || 'Konfirmasi Hapus';
    const text = $(form).data('text') || 'Data ini akan dihapus secara permanen!';
    const confirmText = $(form).data('confirm-text') || 'Ya, Hapus!';
    const cancelText = $(form).data('cancel-text') || 'Batal';

    Swal.fire({
        icon: 'warning',
        title: title,
        text: text,
        showCancelButton: true,
        confirmButtonText: confirmText,
        cancelButtonText: cancelText,
        reverseButtons: true,
        buttonsStyling: false,
        customClass: {
            confirmButton: 'btn btn-danger me-2',
            cancelButton: 'btn btn-secondary'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Menghapus...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            form.submit();
        }
    });
});

// Show detail modal
$(document).on('click', '.js-show-detail', function() {
    const raw = $(this).attr('data-kegiatan');
    try {
        const data = JSON.parse(raw);
        showDetailModal(data);
    } catch (err) {
        console.error('Gagal parse data kegiatan:', err);
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Data kegiatan tidak valid.',
            confirmButtonText: 'OK'
        });
    }
});

function badgeForStatusPanitia(status) {
  const s = String(status || '').toLowerCase();
  if (s === 'aktif') return 'bg-success';
  if (s === 'nonaktif' || s === 'non-aktif' || s === 'tidak aktif') return 'bg-secondary';
  return 'bg-secondary';
}

async function loadPanitia(idKegiatan) {
  const tbody = document.getElementById('panitiaTableBody');
  const countEl = document.getElementById('panitiaCount');
  if (tbody) {
    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-3">Memuat data panitia...</td></tr>';
  }
  if (countEl) countEl.textContent = '';

  try {
    // Ganti endpoint dashed -> camelCase agar sesuai method controller
    const res = await fetch(siteUrl + '/master/kegiatan/panitiaList/' + encodeURIComponent(idKegiatan), { headers: { 'Accept': 'application/json' } });
    if (!res.ok) throw new Error('HTTP ' + res.status);
    const json = await res.json();
    const list = Array.isArray(json.data) ? json.data : [];

    if (!tbody) return;
    if (list.length === 0) {
      tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-3">Belum ada panitia untuk kegiatan ini.</td></tr>';
      if (countEl) countEl.textContent = '0 orang';
      return;
    }

    const rowsHtml = list.map(p => {
      const nama = (p.nama_lengkap || '-') + (p.nama_prodi ? `<br><small class="text-muted">${p.nama_prodi}</small>` : '');
      const jab = p.jabatan_panitia || '-';
      const per = p.peran || '-';
      const st  = `<span class="badge ${badgeForStatusPanitia(p.status)}">${p.status || '-'}</span>`;
      return `<tr>
        <td>${nama}</td>
        <td>${jab}</td>
        <td>${per}</td>
        <td>${st}</td>
      </tr>`;
    }).join('');

    tbody.innerHTML = rowsHtml;
    if (countEl) countEl.textContent = `${list.length} orang`;
  } catch (e) {
    if (tbody) tbody.innerHTML = '<tr><td colspan="4" class="text-center text-danger py-3">Gagal memuat panitia.</td></tr>';
    console.error('loadPanitia error:', e);
  }
}

// Function to show detail modal
function showDetailModal(data) {
    document.getElementById('detailNamaKegiatan').textContent = data.nama_kegiatan || '-';
    document.getElementById('detailDeskripsi').textContent = data.deskripsi || '-';
    document.getElementById('detailLokasi').textContent = data.lokasi || '-';
    
    // Format tanggal
    document.getElementById('detailTanggalMulai').textContent = data.tanggal_mulai ? 
        new Date(data.tanggal_mulai).toLocaleDateString('id-ID') : '-';
    document.getElementById('detailTanggalSelesai').textContent = data.tanggal_selesai ? 
        new Date(data.tanggal_selesai).toLocaleDateString('id-ID') : '-';
    
    document.getElementById('detailStatus').textContent = data.status || '-';

    // Tambahan detail
    document.getElementById('detailJenisKegiatan').textContent = data.jenis_kegiatan || '-';
    document.getElementById('detailAnggaranDiajukan').textContent = fmtRp(data.anggaran_diajukan);
    document.getElementById('detailAnggaranDisahkan').textContent = fmtRp(data.anggaran_disahkan);
    
    const pjNama = data.penanggung_jawab_nama || '';
    const pjJabatan = data.penanggung_jawab_jabatan || '';
    document.getElementById('detailPenanggungJawab').textContent =
        pjNama ? (pjJabatan ? `${pjNama} • ${pjJabatan}` : pjNama) : '-';

    // Format tanggal dibuat
    let tanggalDibuat = '-';
    if (data.created_at) {
        tanggalDibuat = new Date(data.created_at).toLocaleDateString('id-ID');
    }
    document.getElementById('detailTanggalDibuat').textContent = tanggalDibuat;
    
    // Set edit button - Hanya untuk admin & pengurus
    const btnEditFromModal = document.getElementById('btnEditFromModal');
    if (btnEditFromModal) {
        btnEditFromModal.onclick = function() {
            const detailModalInstance = bootstrap.Modal.getInstance(document.getElementById('detailModal'));
            detailModalInstance.hide();
            openEditModal(data);
        };
    }

    // Muat daftar panitia berdasarkan id_kegiatan
    if (data.id_kegiatan) {
      loadPanitia(data.id_kegiatan);
    } else {
      const tbody = document.getElementById('panitiaTableBody');
      const countEl = document.getElementById('panitiaCount');
      if (tbody) tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-3">ID Kegiatan tidak valid.</td></tr>';
      if (countEl) countEl.textContent = '';
    }

    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    modal.show();
}

// Helper function untuk membuka modal edit
function openEditModal(data) {
    console.log('===== OPEN EDIT MODAL DEBUG =====');
    console.log('Full data object:', data);
    console.log('jenis_kegiatan value:', data.jenis_kegiatan);
    console.log('jenis_kegiatan type:', typeof data.jenis_kegiatan);
    
    const form = document.getElementById('formEditKegiatan');
    form.action = siteUrl + '/master/kegiatan/' + data.id_kegiatan;

    // Isi field dasar
    document.getElementById('edit_nama_kegiatan').value = data.nama_kegiatan || '';
    document.getElementById('edit_deskripsi').value = data.deskripsi || '';
    document.getElementById('edit_lokasi').value = data.lokasi || '';
    document.getElementById('edit_tanggal_mulai').value = data.tanggal_mulai || '';
    document.getElementById('edit_tanggal_selesai').value = data.tanggal_selesai || '';
    document.getElementById('edit_status').value = data.status || '';

    // Isi field jenis_kegiatan dengan extra debugging
    const jenisSelect = document.getElementById('edit_jenis_kegiatan');
    if (jenisSelect) {
        console.log('Select element found');
        console.log('Available options:', Array.from(jenisSelect.options).map(o => o.value));
        
        const jenisValue = data.jenis_kegiatan || '';
        console.log('Setting jenis_kegiatan to:', jenisValue);
        
        jenisSelect.value = jenisValue;
        
        console.log('After set - jenisSelect.value:', jenisSelect.value);
        console.log('Match found:', jenisSelect.value === jenisValue);
        
        // Fallback jika nilai tidak cocok
        if (jenisSelect.value !== jenisValue && jenisValue !== '') {
            console.warn('Value mismatch! Setting to empty');
            jenisSelect.value = '';
        }
    } else {
        console.error('Select element edit_jenis_kegiatan not found!');
    }
    
    document.getElementById('edit_anggaran_diajukan').value = data.anggaran_diajukan || '';
    document.getElementById('edit_anggaran_disahkan').value = data.anggaran_disahkan || '';
    document.getElementById('edit_id_penanggung_jawab').value = data.id_penanggung_jawab || '';

    console.log('===== END DEBUG =====');

    const modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}

// Edit: buka modal edit
$(document).on('click', '.js-open-edit', function(e) {
    e.preventDefault();
    const raw = $(this).attr('data-kegiatan');
    try {
        const data = JSON.parse(raw);
        console.log('Data kegiatan untuk edit:', data); // Debug log
        console.log('Jenis kegiatan:', data.jenis_kegiatan); // Debug log
        openEditModal(data);
    } catch (err) {
        console.error('Gagal parse data kegiatan:', err);
        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Data kegiatan tidak valid.' });
    }
});
</script>
<?= $this->endSection(); ?>
