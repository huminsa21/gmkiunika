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
                    <h4 class="card-title mb-1">Manajemen Pengurus</h4>
                    <p class="text-muted mb-0">Daftar semua pengurus yang terdaftar dalam sistem.</p>
                </div>
                <!-- Ubah ke tombol modal -->
                <button type="button"
                        id="btnOpenAdd"
                        class="btn btn-primary js-confirm-navigate"
                        data-confirm="Tambah data pengurus baru?">
                    <i class="mdi mdi-plus me-1"></i>Tambah Pengurus
                </button>
            </div>

            <div class="card-body">
                <!-- Tampilkan pesan sukses/error/info jika ada -->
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
                <?php if (session()->getFlashdata('info')): ?>
                    <div class="alert alert-info alert-dismissible" role="alert">
                        <h4 class="alert-heading d-flex align-items-center">
                            <i class="mdi mdi-information-outline mdi-24px me-2"></i>Informasi
                        </h4>
                        <p class="mb-0"><?= session()->getFlashdata('info') ?></p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-bordered" id="pengurusTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pengurus</th>
                                <!-- ganti 'Nomor Anggota' -> 'NIK' -->
                                <th>NIK</th>
                                <th>Nama Jabatan</th>
                                <th>Tingkatan</th>
                                <th>Periode</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pengurus) && is_array($pengurus)): ?>
                                <?php foreach ($pengurus as $index => $item): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td>
                                            <div>
                                                <h6 class="mb-0"><?= esc($item['nama_lengkap'] ?? 'Nama tidak ditemukan') ?></h6>
                                            </div>
                                        </td>
                                        <!-- tampilkan NIK -->
                                        <td><?= esc($item['nik'] ?? '-') ?></td>
                                        <td>
                                            <div>
                                                <span class="fw-bold"><?= esc($item['nama_jabatan'] ?? '-') ?></span>
                                                <?php if (!empty($item['nama_departemen'])): ?>
                                                    <br><small class="text-muted"><?= esc($item['nama_departemen']) ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary"><?= esc($item['tingkatan'] ?? '-') ?></span>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="fw-bold"><?= esc($item['periode'] ?? '-') ?></span>
                                                <br><small class="text-muted">
                                                    <?php if (!empty($item['tanggal_mulai'])): ?>
                                                        <?= date('d/m/Y', strtotime($item['tanggal_mulai'])) ?>
                                                        <?php if (!empty($item['tanggal_selesai'])): ?>
                                                            - <?= date('d/m/Y', strtotime($item['tanggal_selesai'])) ?>
                                                        <?php else: ?>
                                                            - Aktif
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        Tanggal tidak tersedia
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                            $status = $item['status_jabatan'] ?? 'Tidak Diketahui';
                                            $badgeClass = 'secondary';
                                            if ($status === 'Aktif') $badgeClass = 'success';
                                            elseif ($status === 'Demisioner') $badgeClass = 'info';
                                            elseif ($status === 'Mengundurkan Diri') $badgeClass = 'warning';
                                            elseif ($status === 'PAW') $badgeClass = 'dark';
                                            ?>
                                            <span class="badge text-bg-<?= $badgeClass ?>"><?= esc($status) ?></span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <!-- Tombol Lihat Detail -->
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-info js-show-detail"
                                                        data-pengurus="<?= htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8') ?>"
                                                        title="Lihat Detail">
                                                    <i class="mdi mdi-eye"></i>
                                                </button>
                                                
                                                <!-- Tombol Edit -->
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-primary js-edit"
                                                        data-pengurus="<?= htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8') ?>"
                                                        title="Edit Data">
                                                    <i class="mdi mdi-pencil"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-account-tie-outline mdi-48px d-block mb-2"></i>
                                            <p>Belum ada data pengurus.</p>
                                            <small>Pastikan tabel pengurus dan anggota sudah ada dan berisi data.</small>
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

<!-- Modal Detail Pengurus -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">
                    <i class="mdi mdi-account-tie-outline me-2"></i>Detail Pengurus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Info Utama -->
                    <div class="col-md-3 text-center">
                        <div class="mb-3">
                            <!-- tampilkan foto jika ada, fallback ikon -->
                            <div id="detailFotoWrapper" style="width: 150px; height: 150px; margin: 0 auto;">
                                <img id="detailFoto" src="" alt="Foto Anggota" 
                                     class="rounded-circle mb-3 d-none" 
                                     style="width: 150px; height: 150px; object-fit: cover;">
                                <div id="detailFotoIcon" 
                                     class="rounded-circle mb-3 align-items-center justify-content-center d-none"
                                     style="width: 150px; height: 150px; background-color: #E2E8F0;">
                                  <i class="mdi mdi-account-tie-outline" style="font-size: 90px; color: #A0AEC0;"></i>
                                </div>
                            </div>
                        </div>
                        <h5 id="detailNama" class="mb-1"></h5>
                        <p id="detailNik" class="text-muted mb-2 fs-6"></p>
                        <span id="detailStatus" class="badge fs-6"></span>
                    </div>
                    
                    <!-- Detail Informasi dalam bentuk Tabel -->
                    <div class="col-md-9">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <tbody>
                                    <!-- Hapus baris ID Pengurus dan ID Anggota -->
                                    <!--
                                    <tr>
                                        <td class="fw-bold" style="width: 200px;">ID Pengurus</td>
                                        <td class="fs-6" id="detailIdPengurus">-</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">ID Anggota</td>
                                        <td class="fs-6" id="detailIdAnggota">-</td>
                                    </tr>
                                    -->
                                    <tr>
                                        <td class="fw-bold">Nama Jabatan</td>
                                        <td class="fs-6" id="detailJabatan">-</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Tingkatan</td>
                                        <td class="fs-6" id="detailTingkatan">-</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Periode</td>
                                        <td class="fs-6" id="detailPeriode">-</td>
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
                                        <td class="fw-bold">Dokumen SK</td>
                                        <td class="fs-6">
                                            <a id="detailDokumenLink" href="#" target="_blank" class="btn btn-sm btn-outline-secondary d-none">
                                                <i class="mdi mdi-eye me-1"></i>Preview
                                            </a>
                                            <span id="detailDokumenNone" class="text-muted">-</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Keterangan</td>
                                        <td class="fs-6" id="detailKeterangan">-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="mdi mdi-close me-1"></i>Tutup
                </button>
                <button type="button" class="btn btn-primary" id="btnEditFromModal">
                    <i class="mdi mdi-pencil me-1"></i>Edit Data
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Pengurus -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="<?= site_url('pengurus/create') ?>" method="post" class="js-confirm-submit" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title" id="addModalLabel"><i class="mdi mdi-plus-circle-outline me-2"></i>Tambah Pengurus</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Pilih Anggota</label>
                <select name="id_anggota" id="add_id_anggota" class="form-select" required>
                <option value="" disabled selected>-- Pilih Anggota --</option>
                <?php if (!empty($anggotaList)): ?>
                  <?php foreach (array_unique(array_column($anggotaList, 'id_anggota')) as $id_anggota): ?>
                    <?php $anggota = current(array_filter($anggotaList, fn($a) => $a['id_anggota'] === $id_anggota)); ?>
                    <option value="<?= esc($anggota['id_anggota']) ?>"
                            data-nama="<?= esc($anggota['nama_lengkap']) ?>"
                            data-nik="<?= esc($anggota['nik'] ?? '-') ?>">
                      <?= esc($anggota['nama_lengkap']) ?> (<?= esc($anggota['nik'] ?? '-') ?>)
                    </option>
                  <?php endforeach; ?>
                <?php endif; ?>
                </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Nama Anggota</label>
              <input type="text" id="add_nama" class="form-control" value="-" readonly>
            </div>
            <div class="col-md-6">
              <!-- ganti NIM -> NIK dan id -->
              <label class="form-label">NIK</label>
              <input type="text" id="add_nik" class="form-control" value="-" readonly>
            </div>

            <div class="col-md-6">
              <label class="form-label">Nama Jabatan</label>
              <select name="id_jabatan" id="add_id_jabatan" class="form-select" required>
                <option value="" disabled selected>-- Pilih Jabatan --</option>
                <?php foreach (($jabatanList ?? []) as $j): ?>
                  <option value="<?= (int)$j['id_jabatan'] ?>"><?= esc($j['nama_jabatan']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Tingkatan</label>
              <select name="tingkatan" id="add_tingkatan" class="form-select" required>
                <option value="" disabled selected>-- Pilih Tingkatan --</option>
                <option>Komisariat</option>
                <option>Cabang</option>
                <option>Pusat</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Periode</label>
              <input type="text" name="periode" id="add_periode" class="form-control" placeholder="mis. 2024-2026" maxlength="20" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Tanggal Mulai</label>
              <input type="date" name="tanggal_mulai" id="add_mulai" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Tanggal Selesai (opsional)</label>
              <input type="date" name="tanggal_selesai" id="add_selesai" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Status Jabatan</label>
              <select name="status_jabatan" id="add_status" class="form-select" required>
                <option value="" disabled selected>-- Pilih Status --</option>
                <option>Aktif</option>
                <option>Demisioner</option>
                <option>Mengundurkan Diri</option>
                <option>PAW</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Dokumen SK (PDF, opsional)</label>
              <input type="file" name="dokumen_sk" id="add_dokumen" class="form-control" accept="application/pdf">
              <small class="text-muted">Unggah file PDF maks. 4 MB.</small>
            </div>
            <div class="col-12">
              <label class="form-label">Keterangan (opsional)</label>
              <textarea name="keterangan" id="add_keterangan" class="form-control" rows="2" placeholder="Catatan tambahan"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="mdi mdi-close me-1"></i>Tutup</button>
          <button type="submit" class="btn btn-primary"><i class="mdi mdi-content-save me-1"></i>Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Pengurus -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <!-- perbaiki: modal-content harus berada di dalam modal-dialog -->
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="editForm" method="post" class="js-confirm-submit" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel"><i class="mdi mdi-pencil-outline me-2"></i>Edit Pengurus</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="edit_id_pengurus" name="id_pengurus" value="">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Pilih Anggota <span class="text-danger">*</span></label>
              <select name="id_anggota" id="edit_id_anggota" class="form-select" required>
                <option value="" disabled>-- Pilih Anggota --</option>
                <?php if (!empty($anggotaList)): ?>
                    <?php foreach ($anggotaList as $a): ?>
                      <option value="<?= esc($a['id_anggota']) ?>"
                              data-nama="<?= esc($a['nama_lengkap']) ?>"
                              data-nik="<?= esc($a['nik'] ?? '-') ?>">
                          <?= esc($a['nama_lengkap']) ?> (<?= esc($a['nik'] ?? '-') ?>)
                      </option>
                    <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Nama Anggota</label>
              <input type="text" id="edit_nama" class="form-control" value="-" readonly>
            </div>
            <div class="col-md-6">
              <!-- ganti NIM -> NIK dan id -->
              <label class="form-label">NIK</label>
              <input type="text" id="edit_nik" class="form-control" value="-" readonly>
            </div>

            <div class="col-md-6">
              <label class="form-label">Nama Jabatan <span class="text-danger">*</span></label>
              <select name="id_jabatan" id="edit_id_jabatan" class="form-select" required>
                <option value="">-- Pilih Jabatan --</option>
                <?php foreach (($jabatanList ?? []) as $j): ?>
                  <option value="<?= (int)$j['id_jabatan'] ?>"><?= esc($j['nama_jabatan']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Tingkatan <span class="text-danger">*</span></label>
              <select name="tingkatan" id="edit_tingkatan" class="form-select" required>
                <option value="">-- Pilih Tingkatan --</option>
                <option>Komisariat</option>
                <option>Cabang</option>
                <option>Pusat</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Periode <span class="text-danger">*</span></label>
              <input type="text" name="periode" id="edit_periode" class="form-control" placeholder="mis. 2024-2026" maxlength="20" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
              <input type="date" name="tanggal_mulai" id="edit_mulai" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Tanggal Selesai</label>
              <input type="date" name="tanggal_selesai" id="edit_selesai" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Status Jabatan <span class="text-danger">*</span></label>
              <select name="status_jabatan" id="edit_status" class="form-select" required>
                <option value="">-- Pilih Status --</option>
                <option>Aktif</option>
                <option>Demisioner</option>
                <option>Mengundurkan Diri</option>
                <option>PAW</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Dokumen SK (PDF)</label>
              <input type="file" name="dokumen_sk" id="edit_dokumen" class="form-control" accept="application/pdf,.pdf">
              <small class="text-muted d-block">Unggah file PDF baru untuk mengganti yang lama (maks. 4 MB).</small>
              <div class="mt-2" id="edit_dokumen_info">
                <small class="text-info d-none" id="edit_dokumen_current">
                  <i class="mdi mdi-file-document-outline me-1"></i>
                  <span id="edit_dokumen_name"></span>
                </small>
                <a id="edit_dokumen_link" href="#" target="_blank" class="btn btn-sm btn-outline-secondary d-none mt-1">
                  <i class="mdi mdi-eye me-1"></i>Lihat Dokumen
                </a>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label">Keterangan</label>
              <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="2" placeholder="Catatan tambahan (opsional)"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="mdi mdi-close me-1"></i>Tutup</button>
          <button type="submit" class="btn btn-primary"><i class="mdi mdi-content-save me-1"></i>Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- SweetAlert2 (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
/* Pastikan SweetAlert2 selalu di atas modal Bootstrap */
.swal2-container { z-index: 20000 !important; }

/* Custom styling untuk tombol SweetAlert2 - Ukuran lebih kecil dan jarak lebih renggang */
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
// Script JavaScript untuk Pengurus Management

$(document).ready(function() {
    $('#pengurusTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        responsive: true,
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
        },
        columnDefs: [
            {
                targets: 0,
                orderable: false,
                searchable: false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            }
        ]
    });
});

// Base URL
const baseUrl = '<?= rtrim(base_url(), '/') ?>';
const siteUrl = '<?= rtrim(site_url(), '/') ?>';

// Tambah: helper aman set nilai elemen agar tidak error saat field tidak ada
function setVal(id, v) {
  const el = document.getElementById(id);
  if (el) el.value = (v ?? '');
}

// Helper function untuk auto-fill info anggota (tanpa data-noangg)
const anggotaSelectToInfo = (selectEl, namaEl, nikEl) => {
    const opt = selectEl.options[selectEl.selectedIndex];
    const reset = () => {
        if (namaEl) namaEl.value = '-';
        if (nikEl)  nikEl.value  = '-';
    };
    if (!opt || opt.value === '') {
        reset();
        return;
    }
    if (namaEl) namaEl.value = opt.getAttribute('data-nama') || '-';
    if (nikEl)  nikEl.value  = opt.getAttribute('data-nik') || '-';
};

// Konfirmasi sebelum membuka modal Tambah
document.getElementById('btnOpenAdd')?.addEventListener('click', function() {
    new bootstrap.Modal(document.getElementById('addModal')).show();
});

// Auto-fill info anggota saat pilih di modal Tambah
document.getElementById('add_id_anggota')?.addEventListener('change', function() {
    anggotaSelectToInfo(
        this,
        document.getElementById('add_nama'),
        document.getElementById('add_nik')
    );
});

// Auto-fill info anggota saat pilih di modal Edit
document.getElementById('edit_id_anggota')?.addEventListener('change', function() {
    anggotaSelectToInfo(
        this,
        document.getElementById('edit_nama'),
        document.getElementById('edit_nik')
    );
});

// Konfirmasi submit form (Simpan/Update)
$(document).on('submit', 'form.js-confirm-submit', function(e) {
    e.preventDefault();
    const form = this;
    
    Swal.fire({
        icon: 'question',
        title: 'Konfirmasi',
        text: 'Apakah Anda yakin ingin menyimpan perubahan?',
        showCancelButton: true,
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        buttonsStyling: false,
        customClass: { 
            confirmButton: 'btn btn-primary me-2', 
            cancelButton: 'btn btn-secondary' 
        },
        zIndex: 20000
    }).then((res) => {
        if (res.isConfirmed) {
            Swal.fire({
                title: 'Menyimpan...',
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

// Helper: decode HTML entities in attribute value then parse JSON
function parseDataAttr(raw) {
  if (!raw) return null;
  const decoded = raw.replace(/&quot;/g, '"').replace(/&#039;/g, "'").replace(/&amp;/g, '&');
  return JSON.parse(decoded);
}

// Show detail via delegated click (robust parsing)
$(document).on('click', '.js-show-detail', function() {
  const raw = $(this).attr('data-pengurus') || '';
  try {
    const data = parseDataAttr(raw);
    if (!data) throw new Error('Empty data');
    showDetailModal(data);
  } catch (err) {
    console.error('Gagal parse data pengurus:', err, raw);
    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Data pengurus tidak valid.', confirmButtonText: 'OK' });
  }
});

// Edit: isi modal edit dari data baris (robust parsing)
$(document).on('click', '.js-edit', function() {
  const raw = $(this).attr('data-pengurus') || '';
  try {
    const d = parseDataAttr(raw);
    if (!d) throw new Error('Empty data');
    const form = document.getElementById('editForm');
    form.action = siteUrl + '/pengurus/update/' + d.id_pengurus;
    setVal('edit_id_pengurus', d.id_pengurus || '');

    const selAng = document.getElementById('edit_id_anggota');
    if (selAng && d.id_anggota) {
      selAng.value = d.id_anggota;
      $(selAng).trigger('change');
    }

    const selJab = document.getElementById('edit_id_jabatan');
    if (selJab) selJab.value = d.id_jabatan || '';

    // gunakan helper agar aman bila elemen tidak ada
    setVal('edit_departemen', d.nama_departemen || ''); // aman meski field sudah dihapus
    setVal('edit_tingkatan', d.tingkatan || '');
    setVal('edit_periode', d.periode || '');
    setVal('edit_mulai', d.tanggal_mulai || '');
    setVal('edit_selesai', d.tanggal_selesai || '');
    setVal('edit_status', d.status_jabatan || '');
    setVal('edit_keterangan', d.keterangan || '');

    const dokumenCurrent = document.getElementById('edit_dokumen_current');
    const dokumenName = document.getElementById('edit_dokumen_name');
    const dokumenLink = document.getElementById('edit_dokumen_link');
    
    if (d.dokumen_sk && d.dokumen_sk !== '') {
      if (dokumenName) dokumenName.textContent = d.dokumen_sk;
      dokumenCurrent?.classList.remove('d-none');
      if (dokumenLink) {
        dokumenLink.href = baseUrl + '/uploads/dokumen_pengurus/' + d.dokumen_sk;
        dokumenLink.classList.remove('d-none');
      }
    } else {
      dokumenCurrent?.classList.add('d-none');
      dokumenLink?.classList.add('d-none');
      if (dokumenLink) dokumenLink.href = '#';
    }

    const editDok = document.getElementById('edit_dokumen');
    if (editDok) editDok.value = '';

    new bootstrap.Modal(document.getElementById('editModal')).show();
  } catch (err) {
    console.error('Gagal parse data pengurus:', err, raw);
    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Data pengurus tidak valid: ' + err.message, confirmButtonText: 'OK' });
  }
});

// Function untuk menampilkan detail modal
function showDetailModal(data) {
    // Foto: preload dan fallback
    const fotoImg = document.getElementById('detailFoto');
    const fotoIcon = document.getElementById('detailFotoIcon');
    fotoImg.classList.add('d-none');
    fotoIcon.classList.add('d-none');
    fotoIcon.classList.remove('d-flex');
    fotoImg.removeAttribute('src');

    if (data.foto) {
        const src = baseUrl + '/uploads/foto_anggota/' + data.foto;
        const testImg = new Image();
        testImg.onload = () => {
            fotoImg.src = src;
            fotoImg.classList.remove('d-none');
            fotoIcon.classList.add('d-none');
            fotoIcon.classList.remove('d-flex');
        };
        testImg.onerror = () => {
            fotoImg.classList.add('d-none');
            fotoIcon.classList.remove('d-none');
            fotoIcon.classList.add('d-flex');
        };
        testImg.src = src;
    } else {
        fotoImg.classList.add('d-none');
        fotoIcon.classList.remove('d-none');
        fotoIcon.classList.add('d-flex');
    }

    // Info dasar
    document.getElementById('detailNama').textContent = data.nama_lengkap || '-';
    document.getElementById('detailNik').textContent = data.nik || '-';

    // Status
    const statusBadge = document.getElementById('detailStatus');
    statusBadge.textContent = data.status_jabatan || '-';
    statusBadge.className = 'badge fs-6';
    const statusColors = {
        'Aktif': 'text-bg-success',
        'Demisioner': 'text-bg-info',
        'Mengundurkan Diri': 'text-bg-warning',
        'PAW': 'text-bg-dark'
    };
    statusBadge.classList.add(statusColors[data.status_jabatan] || 'text-bg-secondary');

    // Hapus pengisian elemen ID karena tidak ditampilkan lagi
    // document.getElementById('detailIdPengurus').textContent = data.id_pengurus || '-';
    // document.getElementById('detailIdAnggota').textContent = data.id_anggota || '-';

    document.getElementById('detailJabatan').textContent = data.nama_jabatan || '-';
    document.getElementById('detailTingkatan').textContent = data.tingkatan || '-';
    document.getElementById('detailPeriode').textContent = data.periode || '-';

    const formatTanggal = (tgl) => {
        if (!tgl) return '-';
        try {
            return new Date(tgl).toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' });
        } catch (e) { return tgl; }
    };
    document.getElementById('detailTanggalMulai').textContent = formatTanggal(data.tanggal_mulai);
    document.getElementById('detailTanggalSelesai').textContent = formatTanggal(data.tanggal_selesai);
    document.getElementById('detailKeterangan').textContent = data.keterangan || '-';

    // Dokumen SK preview
    const link = document.getElementById('detailDokumenLink');
    const none = document.getElementById('detailDokumenNone');
    if (data.dokumen_sk) {
        link.href = baseUrl + '/uploads/dokumen_pengurus/' + data.dokumen_sk;
        link.classList.remove('d-none');
        none.classList.add('d-none');
    } else {
        link.classList.add('d-none');
        none.classList.remove('d-none');
    }

    // Tombol edit
    document.getElementById('btnEditFromModal').onclick = function() {
        bootstrap.Modal.getInstance(document.getElementById('detailModal')).hide();
        setTimeout(() => {
            $(`.js-edit[data-pengurus]`).each(function() {
                try {
                    const itemData = JSON.parse($(this).attr('data-pengurus'));
                    if (String(itemData.id_pengurus) === String(data.id_pengurus)) {
                        $(this).trigger('click');
                        return false;
                    }
                } catch(e) {}
            });
        }, 300);
    };

    new bootstrap.Modal(document.getElementById('detailModal')).show();
}

// PERBAIKAN: Handler untuk delete dengan konfirmasi SweetAlert2 + CSRF (POST-only)
$(document).on('click', '.js-delete', function(e) {
  e.preventDefault();
  const raw = $(this).attr('data-pengurus');
  try {
    const data = JSON.parse(raw);
    // arahkan ke endpoint POST delete
    const deleteUrl = siteUrl + '/pengurus/delete/' + data.id_pengurus;

    Swal.fire({
      icon: 'warning',
      title: 'Konfirmasi Hapus',
      html: `Apakah Anda yakin ingin menghapus pengurus:<br><strong>${data.nama_lengkap || 'Unknown'}</strong>?`,
      showCancelButton: true,
      confirmButtonText: 'Ya, Hapus',
      cancelButtonText: 'Batal',
      reverseButtons: true,
      buttonsStyling: false,
      customClass: { confirmButton: 'btn btn-danger me-2', cancelButton: 'btn btn-secondary' },
      zIndex: 20000
    }).then((result) => {
      if (result.isConfirmed) {
        Swal.fire({ title: 'Menghapus...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = deleteUrl;

        // CSRF token langsung dari server
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '<?= csrf_token() ?>';
        csrfInput.value = '<?= csrf_hash() ?>';
        form.appendChild(csrfInput);

        document.body.appendChild(form);
        form.submit();
      }
    });
  } catch (err) {
    console.error('Gagal parse data pengurus:', err);
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: 'Data pengurus tidak valid.',
        confirmButtonText: 'OK'
    });
  }
});
</script>
<?= $this->endSection(); ?>
