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
                    <h4 class="card-title mb-1">Manajemen Jabatan</h4>
                    <p class="text-muted mb-0">Daftar semua jabatan yang terdaftar dalam sistem.</p>
                </div>
                <button type="button"
                        id="btnOpenAdd"
                        class="btn btn-primary">
                    <i class="mdi mdi-plus me-1"></i>Tambah Jabatan
                </button>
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
                    <table class="table table-bordered" id="jabatanTable">
                        <thead>
                            <tr>
                                <th>Nama Jabatan</th>
                                <th>Tingkatan</th>
                                <th>Kategori</th>
                                <th>Level</th>
                                <th>Parent</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($jabatan) && is_array($jabatan)): ?>
                                <?php foreach ($jabatan as $item): ?>
                                    <tr>
                                        <td>
                                            <div>
                                                <h6 class="mb-0"><?= esc($item['nama_jabatan']) ?></h6>
                                                <?php if (!empty($item['keterangan'])): ?>
                                                    <small class="text-muted"><?= esc(substr($item['keterangan'], 0, 50)) ?><?= strlen($item['keterangan']) > 50 ? '...' : '' ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php
                                            $badgeClass = 'secondary';
                                            if ($item['tingkatan'] == 'Pusat') $badgeClass = 'primary';
                                            elseif ($item['tingkatan'] == 'Cabang') $badgeClass = 'info';
                                            elseif ($item['tingkatan'] == 'Komisariat') $badgeClass = 'warning';
                                            ?>
                                            <span class="badge bg-<?= $badgeClass ?>"><?= esc($item['tingkatan']) ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $badgeClass = 'secondary';
                                            if ($item['kategori'] == 'Struktural') $badgeClass = 'success';
                                            elseif ($item['kategori'] == 'Panitia') $badgeClass = 'info';
                                            elseif ($item['kategori'] == 'Lainnya') $badgeClass = 'dark';
                                            ?>
                                            <span class="badge bg-<?= $badgeClass ?>"><?= esc($item['kategori']) ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark"><?= esc($item['level']) ?></span>
                                        </td>
                                        <td><?= esc($item['parent_jabatan'] ?? '-') ?></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-info js-show-detail"
                                                        data-jabatan='<?= htmlspecialchars(json_encode($item), ENT_QUOTES, "UTF-8") ?>'>
                                                    <i class="mdi mdi-eye"></i>
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-primary js-open-edit"
                                                        data-jabatan='<?= htmlspecialchars(json_encode($item), ENT_QUOTES, "UTF-8") ?>'>
                                                    <i class="mdi mdi-pencil"></i>
                                                </button>
                                                <form action="<?= site_url('master/jabatan/' . $item['id_jabatan']) ?>" 
                                                      method="post" class="js-confirm-delete d-inline"
                                                      data-title="Konfirmasi Hapus"
                                                      data-text="Data jabatan akan dihapus secara permanen!"
                                                      data-confirm-text="Ya, Hapus!"
                                                      data-cancel-text="Cancel">
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="mdi mdi-delete"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-account-tie mdi-48px d-block mb-2"></i>
                                            <p>Belum ada data jabatan.</p>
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

<!-- Modal Detail Jabatan -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">
                    <i class="mdi mdi-account-tie me-2"></i>Detail Jabatan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <tbody>
                            <tr>
                                <td class="fw-bold" style="width: 200px;">Nama Jabatan</td>
                                <td class="fs-6" id="detailNamaJabatan">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tingkatan</td>
                                <td class="fs-6" id="detailTingkatan">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Kategori</td>
                                <td class="fs-6" id="detailKategori">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Level</td>
                                <td class="fs-6" id="detailLevel">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Parent Jabatan</td>
                                <td class="fs-6" id="detailParentJabatan">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Keterangan</td>
                                <td class="fs-6" id="detailKeterangan">-</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tanggal Dibuat</td>
                                <td class="fs-6" id="detailTanggalDibuat">-</td>
                            </tr>
                        </tbody>
                    </table>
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

<!-- Modal Tambah Jabatan -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formAddJabatan" action="<?= site_url('master/jabatan') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title" id="addModalLabel"><i class="mdi mdi-account-tie-plus me-2"></i>Tambah Jabatan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label">Nama Jabatan <span class="text-danger">*</span></label>
              <input type="text" name="nama_jabatan" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Tingkatan <span class="text-danger">*</span></label>
              <select name="tingkatan" class="form-select" required>
                <option value="">Pilih Tingkatan</option>
                <option value="Pusat">Pusat</option>
                <option value="Cabang">Cabang</option>
                <option value="Komisariat">Komisariat</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Kategori <span class="text-danger">*</span></label>
              <select name="kategori" class="form-select" required>
                <option value="">Pilih Kategori</option>
                <option value="Struktural">Struktural</option>
                <option value="Panitia">Panitia</option>
                <option value="Lainnya">Lainnya</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Level <span class="text-danger">*</span></label>
              <input type="number" name="level" class="form-control" min="1" required>
            </div>
            <div class="col-md-12">
              <label class="form-label">Parent Jabatan</label>
              <select name="parent_id" class="form-select">
                <option value="">Tidak Ada Parent</option>
                <?php foreach (($parent_options ?? []) as $option): ?>
                  <option value="<?= (int)$option['id_jabatan'] ?>">
                    <?= esc($option['nama_jabatan']) ?> (<?= esc($option['tingkatan']) ?> - Level <?= esc($option['level']) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-12">
              <label class="form-label">Keterangan</label>
              <textarea name="keterangan" class="form-control" rows="3"></textarea>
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

<!-- Modal Edit Jabatan -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formEditJabatan" action="#" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel"><i class="mdi mdi-account-tie-edit me-2"></i>Edit Jabatan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label">Nama Jabatan <span class="text-danger">*</span></label>
              <input type="text" name="nama_jabatan" id="edit_nama_jabatan" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Tingkatan <span class="text-danger">*</span></label>
              <select name="tingkatan" id="edit_tingkatan" class="form-select" required>
                <option value="">Pilih Tingkatan</option>
                <option value="Pusat">Pusat</option>
                <option value="Cabang">Cabang</option>
                <option value="Komisariat">Komisariat</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Kategori <span class="text-danger">*</span></label>
              <select name="kategori" id="edit_kategori" class="form-select" required>
                <option value="">Pilih Kategori</option>
                <option value="Struktural">Struktural</option>
                <option value="Panitia">Panitia</option>
                <option value="Lainnya">Lainnya</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Level <span class="text-danger">*</span></label>
              <input type="number" name="level" id="edit_level" class="form-control" min="1" required>
            </div>
            <div class="col-md-12">
              <label class="form-label">Parent Jabatan</label>
              <select name="parent_id" id="edit_parent_id" class="form-select">
                <option value="">Tidak Ada Parent</option>
                <!-- Options will be populated by JavaScript -->
              </select>
            </div>
            <div class="col-md-12">
              <label class="form-label">Keterangan</label>
              <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="3"></textarea>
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
    $('#jabatanTable').DataTable({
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

// Parent options for edit modal
const parentOptions = <?= json_encode($parent_options ?? [], JSON_UNESCAPED_UNICODE) ?>;

// Konfirmasi sebelum membuka modal tambah
document.getElementById('btnOpenAdd')?.addEventListener('click', function() {
    Swal.fire({
        icon: 'question',
        title: 'Konfirmasi',
        text: 'Apakah Anda yakin ingin menambah data jabatan baru?',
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
    const raw = $(this).attr('data-jabatan');
    try {
        const data = JSON.parse(raw);
        showDetailModal(data);
    } catch (err) {
        console.error('Gagal parse data jabatan:', err);
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Data jabatan tidak valid.',
            confirmButtonText: 'OK'
        });
    }
});

// Function to show detail modal
function showDetailModal(data) {
    document.getElementById('detailNamaJabatan').textContent = data.nama_jabatan || '-';
    document.getElementById('detailTingkatan').textContent = data.tingkatan || '-';
    document.getElementById('detailKategori').textContent = data.kategori || '-';
    document.getElementById('detailLevel').textContent = data.level || '-';
    document.getElementById('detailParentJabatan').textContent = data.parent_jabatan || '-';
    document.getElementById('detailKeterangan').textContent = data.keterangan || '-';
    
    // Format tanggal dibuat
    let tanggalDibuat = '-';
    if (data.created_at) {
        tanggalDibuat = new Date(data.created_at).toLocaleDateString('id-ID');
    }
    document.getElementById('detailTanggalDibuat').textContent = tanggalDibuat;
    
    // Set edit button
    document.getElementById('btnEditFromModal').onclick = function() {
        const detailModalInstance = bootstrap.Modal.getInstance(document.getElementById('detailModal'));
        detailModalInstance.hide();
        openEditModal(data);
    };

    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    modal.show();
}

// Helper function untuk membuka modal edit
function openEditModal(data) {
    const form = document.getElementById('formEditJabatan');
    form.action = siteUrl + '/master/jabatan/' + data.id_jabatan;

    // Isi field dasar
    document.getElementById('edit_nama_jabatan').value = data.nama_jabatan || '';
    document.getElementById('edit_tingkatan').value = data.tingkatan || '';
    document.getElementById('edit_kategori').value = data.kategori || '';
    document.getElementById('edit_level').value = data.level || '';
    document.getElementById('edit_keterangan').value = data.keterangan || '';

    // Populate parent options (exclude current jabatan)
    const parentSelect = document.getElementById('edit_parent_id');
    parentSelect.innerHTML = '<option value="">Tidak Ada Parent</option>';
    
    parentOptions.forEach(option => {
        if (option.id_jabatan != data.id_jabatan) { // Exclude current jabatan
            const opt = document.createElement('option');
            opt.value = option.id_jabatan;
            opt.textContent = option.nama_jabatan + ' (' + option.tingkatan + ' - Level ' + option.level + ')';
            if (String(option.id_jabatan) === String(data.parent_id || '')) {
                opt.selected = true;
            }
            parentSelect.appendChild(opt);
        }
    });

    const modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}

// Edit: buka modal edit
$(document).on('click', '.js-open-edit', function(e) {
    e.preventDefault();
    const raw = $(this).attr('data-jabatan');
    try {
        const data = JSON.parse(raw);
        openEditModal(data);
    } catch (err) {
        console.error('Gagal parse data jabatan:', err);
        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Data jabatan tidak valid.' });
    }
});
</script>
<?= $this->endSection(); ?>
