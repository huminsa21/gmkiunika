<?= $this->extend('templates/doctype'); ?>

<!-- Tempat Edit Content -->
<?= $this->section('content'); ?>
<?php $level = session()->get('level') ?? ''; ?>
<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                 <div>
                    <h4 class="card-title mb-1">Manajemen Anggota</h4>
                    <p class="text-muted mb-0">Daftar semua anggota yang terdaftar dalam sistem.</p>
                </div>
                <div class="btn-group" role="group">
                    <button type="button"
                            data-bs-toggle="modal"
                            data-bs-target="#importModal"
                            class="btn btn-outline-success">
                        <i class="mdi mdi-file-excel-outline me-1"></i>Import
                    </button>
                    <button type="button"
                            id="btnOpenAdd"
                            class="btn btn-primary">
                        <i class="mdi mdi-plus me-1"></i>Tambah Anggota
                    </button>
                    <?php if (in_array($level, ['admin', 'pengurus'])): ?>
                    <button type="button" id="btnSyncUsers" class="btn btn-outline-secondary">
                        <i class="mdi mdi-sync me-1"></i>Sinkronkan User
                    </button>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-body">
                <!-- Tampilkan pesan sukses/error jika ada -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <h4 class="alert-heading d-flex align-items-center">
                            <i class="mdi mdi-check-circle-outline mdi-24px me-2"></i>Berhasil!
                        </h4>
                        <p class="mb-0"><?= session()->getFlashdata('success') ?></p>
                        <?php if (session()->getFlashdata('import_details')): ?>
                        <hr>
                        <p class="mb-0"><?= session()->getFlashdata('import_details') ?></p>
                        <?php endif; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <h4 class="alert-heading d-flex align-items-center">
                            <i class="mdi mdi-alert-circle-outline mdi-24px me-2"></i>Error!
                        </h4>
                        <p class="mb-0"><?= session()->getFlashdata('error') ?></p>
                        <?php if (session()->getFlashdata('import_errors')): ?>
                        <hr>
                        <p class="mb-1">Detail kesalahan:</p>
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('import_errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-bordered" id="anggotaTable">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama Lengkap</th>
                                <!-- ganti NIM -> NIK -->
                                <th>NIK</th>
                                <th>Program Studi</th>
                                <th>Komisariat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($anggota) && is_array($anggota)): ?>
                                <?php foreach ($anggota as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="avatar avatar-sm">
                                                <img src="<?= $item['foto'] ? base_url('uploads/foto_anggota/' . $item['foto']) : 'https://placehold.co/40x40/E2E8F0/A0AEC0?text=??' ?>" alt="<?= esc($item['nama_lengkap']) ?>" class="rounded-circle">
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <h6 class="mb-0"><?= esc($item['nama_lengkap']) ?></h6>
                                                <small class="text-muted"><?= esc($item['email'] ?? '-') ?></small>
                                            </div>
                                        </td>
                                        <td><?= esc($item['nik'] ?? '-') ?></td>
                                        <td>
                                            <div>
                                                <small class="fw-semibold"><?= esc($item['program_studi'] ?? '-') ?></small>
                                                <br><small class="text-muted"><?= esc($item['fakultas'] ?? '-') ?></small>
                                            </div>
                                        </td>
                                        <td><?= esc($item['komisariat']) ?></td>
                                        <td>
                                            <?php
                                            $badgeClass = 'secondary';
                                            if ($item['status_keanggotaan'] == 'Anggota-Biasa') $badgeClass = 'success';
                                            elseif ($item['status_keanggotaan'] == 'Anggota Luar Biasa') $badgeClass = 'primary';
                                            elseif ($item['status_keanggotaan'] == 'Masa Perkenalan') $badgeClass = 'warning';
                                            ?>
                                            <span class="badge bg-<?= $badgeClass ?>"><?= esc($item['status_keanggotaan']) ?></span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-info js-show-detail"
                                                        data-anggota='<?= htmlspecialchars(json_encode($item), ENT_QUOTES, "UTF-8") ?>'>
                                                    <i class="mdi mdi-eye"></i>
                                                </button>
                                                <a href="<?= site_url('anggota/edit/' . $item['id_anggota']) ?>" 
                                                   class="btn btn-sm btn-outline-primary js-open-edit"
                                                   data-anggota='<?= htmlspecialchars(json_encode($item), ENT_QUOTES, "UTF-8") ?>'>
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                                <form action="<?= site_url('anggota/delete/' . $item['id_anggota']) ?>" 
                                                      method="post" class="js-confirm-delete d-inline"
                                                      data-title="Konfirmasi Hapus"
                                                      data-text="Data anggota akan dihapus secara permanen!"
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
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-account-off mdi-48px d-block mb-2"></i>
                                            <p>Belum ada data anggota.</p>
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

<!-- Modal Detail Anggota -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailModalLabel">
          <i class="mdi mdi-account-details me-2"></i>Detail Anggota
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <!-- Foto dan Info Utama -->
          <div class="col-md-3 text-center">
            <div class="mb-3">
              <div id="detailFotoWrapper" style="width: 150px; height: 150px; margin: 0 auto;">
                <img id="detailFoto" src="" alt="Foto Anggota" 
                     class="rounded-circle mb-3 d-none" 
                     style="width: 150px; height: 150px; object-fit: cover;">
                <div id="detailFotoIcon" 
                     class="rounded-circle mb-3 align-items-center justify-content-center d-none"
                     style="width: 150px; height: 150px; background-color: #E2E8F0;">
                  <i class="mdi mdi-account" style="font-size: 90px; color: #A0AEC0;"></i>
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
                  <tr>
                    <td class="fw-bold" style="width: 200px;">Nama Panggilan</td>
                    <td class="fs-6" id="detailNamaPanggilan">-</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">Fakultas</td>
                    <td class="fs-6" id="detailFakultas">-</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">Program Studi</td>
                    <td class="fs-6" id="detailProgramStudi">-</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">Email</td>
                    <td class="fs-6" id="detailEmail">-</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">Jenis Kelamin</td>
                    <td class="fs-6" id="detailJenisKelamin">-</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">Tempat, Tanggal Lahir</td>
                    <td class="fs-6" id="detailTtl">-</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">No. HP</td>
                    <td class="fs-6" id="detailNoHp">-</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">Angkatan</td>
                    <td class="fs-6" id="detailAngkatan">-</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">Universitas</td>
                    <td class="fs-6" id="detailUniversitas">-</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">Komisariat</td>
                    <td class="fs-6" id="detailKomisariat">-</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">Cabang</td>
                    <td class="fs-6" id="detailCabang">-</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">Tanggal Daftar</td>
                    <td class="fs-6" id="detailTanggalDaftar">-</td>
                  </tr>
                  <tr>
                    <td class="fw-bold">Alamat</td>
                    <td class="fs-6" id="detailAlamat">-</td>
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

<!-- Modal Tambah Anggota -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formAddAnggota" action="<?= site_url('anggota/create') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title" id="addModalLabel"><i class="mdi mdi-account-plus me-2"></i>Tambah Anggota</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" name="nama_lengkap" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Nama Panggilan</label>
              <input type="text" name="nama_panggilan" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="form-select">
                <option value="">-</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Tempat Lahir</label>
              <input type="text" name="tempat_lahir" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label">Tanggal Lahir</label>
              <input type="date" name="tanggal_lahir" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label">Angkatan</label>
              <input type="number" name="angkatan" class="form-control" min="1950" max="2099" step="1">
            </div>
            <div class="col-md-6">
              <label class="form-label">Alamat</label>
              <textarea name="alamat" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Keterangan</label>
              <textarea name="keterangan" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-md-3">
              <label class="form-label">No. HP</label>
              <input type="tel" name="no_hp" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Cabang</label>
              <select id="add_id_cabang" name="id_cabang" class="form-select">
                <option value="">Pilih Cabang</option>
                <?php foreach (($cabang ?? []) as $c): ?>
                  <option value="<?= (int)$c['id_cabang'] ?>"><?= esc($c['nama_cabang']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Universitas</label>
              <select id="add_id_universitas" name="id_universitas" class="form-select">
                <option value="">Pilih Universitas</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Fakultas</label>
              <select id="add_id_fakultas" name="id_fakultas" class="form-select">
                <option value="">Pilih Fakultas</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Program Studi</label>
              <select id="add_id_program_studi" name="id_program_studi" class="form-select">
                <option value="">Pilih Program Studi</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Komisariat</label>
              <select id="add_id_komisariat" name="id_komisariat" class="form-select">
                <option value="">Pilih Komisariat</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">NIK</label>
              <input
                type="text"
                name="nik"
                class="form-control js-nik-input"
                inputmode="numeric"
                pattern="\d*"
                maxlength="16"
                placeholder="Contoh: 3201234567890123">
              <small class="text-muted">Hanya angka, maksimal 16 digit.</small>
            </div>
            <div class="col-md-4">
              <label class="form-label">Status Keanggotaan</label>
              <select name="status_keanggotaan" class="form-select">
                <option value="Anggota-Biasa">Anggota-Biasa</option>
                <option value="Anggota Luar Biasa">Anggota Luar Biasa</option>
                <option value="Masa Perkenalan">Masa Perkenalan</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Foto</label>
              <input type="file" name="foto" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
              <label class="form-label">Tanggal Daftar</label>
              <input type="date" name="tanggal_daftar" class="form-control" value="<?= date('Y-m-d') ?>">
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

<!-- Modal Edit Anggota -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formEditAnggota" action="#" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <input type="hidden" name="foto_lama" id="edit_foto_lama">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel"><i class="mdi mdi-account-edit me-2"></i>Edit Anggota</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" name="nama_lengkap" id="edit_nama_lengkap" class="form-control" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Nama Panggilan</label>
              <input type="text" name="nama_panggilan" id="edit_nama_panggilan" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Jenis Kelamin</label>
              <select name="jenis_kelamin" id="edit_jenis_kelamin" class="form-select">
                <option value="">-</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Tempat Lahir</label>
              <input type="text" name="tempat_lahir" id="edit_tempat_lahir" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label">Tanggal Lahir</label>
              <input type="date" name="tanggal_lahir" id="edit_tanggal_lahir" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label">Angkatan</label>
              <input type="number" name="angkatan" id="edit_angkatan" class="form-control" min="1950" max="2099" step="1">
            </div>
            <div class="col-md-6">
              <label class="form-label">Alamat</label>
              <textarea name="alamat" id="edit_alamat" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Keterangan</label>
              <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-md-3">
              <label class="form-label">No. HP</label>
              <input type="tel" name="no_hp" id="edit_no_hp" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" id="edit_email" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Cabang</label>
              <select id="edit_id_cabang" name="id_cabang" class="form-select">
                <option value="">Pilih Cabang</option>
                <?php foreach (($cabang ?? []) as $c): ?>
                  <option value="<?= (int)$c['id_cabang'] ?>"><?= esc($c['nama_cabang']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Universitas</label>
              <select id="edit_id_universitas" name="id_universitas" class="form-select">
                <option value="">Pilih Universitas</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Fakultas</label>
              <select id="edit_id_fakultas" name="id_fakultas" class="form-select">
                <option value="">Pilih Fakultas</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Program Studi</label>
              <select id="edit_id_program_studi" name="id_program_studi" class="form-select">
                <option value="">Pilih Program Studi</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Komisariat</label>
              <select id="edit_id_komisariat" name="id_komisariat" class="form-select">
                <option value="">Pilih Komisariat</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">NIK</label>
              <input
                type="text"
                name="nik"
                id="edit_nik"
                class="form-control js-nik-input"
                inputmode="numeric"
                pattern="\d*"
                maxlength="16"
                placeholder="Contoh: 3201234567890123">
              <small class="text-muted">Hanya angka, maksimal 16 digit.</small>
            </div>
            <div class="col-md-4">
              <label class="form-label">Status Keanggotaan</label>
              <select name="status_keanggotaan" id="edit_status_keanggotaan" class="form-select">
                <option value="Anggota-Biasa">Anggota-Biasa</option>
                <option value="Anggota-Luar-Biasa">Anggota-Luar-Biasa</option>
                <option value="Masa-Perkenalan">Masa-Perkenalan</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Ganti Foto (Opsional)</label>
              <input type="file" name="foto" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
              <label class="form-label">Tanggal Daftar</label>
              <input type="date" name="tanggal_daftar" id="edit_tanggal_daftar" class="form-control">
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

<!-- Modal Import Anggota -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="<?= site_url('anggota/import') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title" id="importModalLabel"><i class="mdi mdi-file-excel-outline me-2"></i>Import Anggota dari Excel</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="alert alert-info">
            <p class="mb-2">Silakan unggah file Excel (.xlsx) dengan format yang sesuai. Unduh template di bawah ini sebagai acuan.</p>
            <a href="<?= site_url('anggota/download-template') ?>" class="btn btn-sm btn-success">
              <i class="mdi mdi-download me-1"></i>Unduh Template
            </a>
          </div>
          <div>
            <label for="excel_file" class="form-label">Pilih File Excel</label>
            <input class="form-control" type="file" name="excel_file" id="excel_file" accept=".xlsx" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="mdi mdi-close me-1"></i>Batal</button>
          <button type="submit" class="btn btn-primary"><i class="mdi mdi-upload me-1"></i>Unggah dan Proses</button>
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
// Safe shim to avoid ReferenceError if FormValidation library isn't loaded by global assets
if (typeof window.FormValidation === 'undefined') {
  window.FormValidation = {
    formValidation: function(){ return { on: function(){}, validate: async function(){} }; },
    plugins: { Trigger: function(){}, SubmitButton: function(){}, Bootstrap5: function(){} }
  };
}

$(document).ready(function() {
    // Initialize DataTables only if plugin is available and table exists
    if ($.fn && $.fn.DataTable && $('#anggotaTable').length) {
        try {
            $('#anggotaTable').DataTable({
                "paging": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "responsive": true
            });
        } catch (e) {
            console.warn('DataTable init failed:', e);
        }
    }
});

// Base URL for building links in JS
const baseUrl = '<?= rtrim(base_url(), '/') ?>';
const siteUrl = '<?= rtrim(site_url(), '/') ?>';

// Helper: decode HTML entities in attribute value then parse JSON
function parseDataAttr(raw) {
  if (!raw) return null;
  // normalize common encodings
  const decoded = raw.replace(/&quot;/g, '"').replace(/&#039;/g, "'").replace(/&amp;/g, '&');
  return JSON.parse(decoded);
}

// Konfirmasi sebelum membuka halaman tambah anggota dengan SweetAlert2
document.getElementById('btnOpenAdd')?.addEventListener('click', function() {
    Swal.fire({
        icon: 'question',
        title: 'Konfirmasi',
        text: 'Apakah Anda yakin ingin menambah data anggota baru?',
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

// Konfirmasi sebelum berpindah halaman (Edit)
$(document).on('click', 'a.js-confirm-navigate', function(e) {
    e.preventDefault();
    const url = $(this).attr('href');
    const msg = $(this).data('confirm') || 'Apakah Anda yakin?';
    
    Swal.fire({
        icon: 'question',
        title: 'Konfirmasi',
        text: msg,
        showCancelButton: true,
        confirmButtonText: 'Ya, Lanjutkan',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        buttonsStyling: false,
        customClass: { 
            confirmButton: 'btn btn-primary me-2', 
            cancelButton: 'btn btn-secondary' 
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
});

// Konfirmasi submit form (Simpan/Update)
$(document).on('submit', 'form.js-confirm-submit', function(e) {
    e.preventDefault();
    const form = this;
    const msg = $(form).data('confirm') || 'Apakah Anda yakin ingin menyimpan perubahan?';
    
    Swal.fire({
        icon: 'question',
        title: 'Konfirmasi',
        text: msg,
        showCancelButton: true,
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        buttonsStyling: false,
        customClass: { 
            confirmButton: 'btn btn-primary me-2', 
            cancelButton: 'btn btn-secondary' 
        }
    }).then((result) => {
        if (result.isConfirmed) {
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

// Show detail via delegated click TANPA fetch/API (robust parsing)
$(document).on('click', '.js-show-detail', function() {
  const raw = $(this).attr('data-anggota') || '';
  try {
    const data = parseDataAttr(raw);
    if (!data) throw new Error('Empty data');
    showDetailModal(data);
  } catch (err) {
    console.error('Gagal parse data anggota:', err, raw);
    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Data anggota tidak valid.', confirmButtonText: 'OK' });
  }
});

// Function to show detail modal
function showDetailModal(data) {
    // Set foto dengan preload + fallback yang konsisten
    const fotoImg = document.getElementById('detailFoto');
    const fotoIcon = document.getElementById('detailFotoIcon');

    // Reset state awal menggunakan class
    fotoImg.classList.add('d-none');
    fotoIcon.classList.add('d-none');
    fotoIcon.classList.remove('d-flex');
    fotoImg.removeAttribute('src');

    if (data.foto) {
        const src = baseUrl + '/uploads/foto_anggota/' + data.foto;

        // Preload off-DOM untuk memastikan hasil (load/error)
        const testImg = new Image();
        testImg.onload = () => {
            fotoImg.src = src;
            fotoImg.classList.remove('d-none'); // Tampilkan foto
            fotoIcon.classList.add('d-none');   // Sembunyikan ikon
            fotoIcon.classList.remove('d-flex');
        };
        testImg.onerror = () => {
            // Foto ada di data tapi file tidak tersedia -> tampilkan ikon
            fotoImg.classList.add('d-none');
            fotoIcon.classList.remove('d-none');
            fotoIcon.classList.add('d-flex');
        };
        testImg.src = src;
    } else {
        // Tidak ada foto -> tampilkan ikon
        fotoImg.classList.add('d-none');
        fotoIcon.classList.remove('d-none');
        fotoIcon.classList.add('d-flex');
    }

    // Set basic info
    document.getElementById('detailNama').textContent = data.nama_lengkap || '-';
    // ganti nim -> nik dan id-nya
    document.getElementById('detailNik').textContent = data.nik || '-';

    // Set status badge
    const statusBadge = document.getElementById('detailStatus');
    statusBadge.textContent = data.status_keanggotaan || '-';
    statusBadge.className = 'badge fs-6';
    
    if (data.status_keanggotaan === 'Anggota Biasa') {
        statusBadge.classList.add('bg-success');
    } else if (data.status_keanggotaan === 'Anggota Luar Biasa') {
        statusBadge.classList.add('bg-primary');
    } else if (data.status_keanggotaan === 'Masa Perkenalan') {
        statusBadge.classList.add('bg-warning');
    } else {
        statusBadge.classList.add('bg-secondary');
    }
    
    // Set detail information
    document.getElementById('detailNamaPanggilan').textContent = data.nama_panggilan || '-';
    
    // Data dari JOIN (sudah otomatis dari database)
    document.getElementById('detailFakultas').textContent = data.fakultas || '-';
    document.getElementById('detailProgramStudi').textContent = data.program_studi || '-';
    document.getElementById('detailUniversitas').textContent = data.universitas || '-';
    document.getElementById('detailKomisariat').textContent = data.komisariat || '-';
    document.getElementById('detailCabang').textContent = data.cabang || '-';
    
    // Format jenis kelamin
    const jenisKelamin = data.jenis_kelamin === 'L' ? 'Laki-laki' : (data.jenis_kelamin === 'P' ? 'Perempuan' : '-');
    document.getElementById('detailJenisKelamin').textContent = jenisKelamin;
    
    // Format tempat tanggal lahir
    let ttl = '-';
    if (data.tempat_lahir && data.tanggal_lahir) {
        const tanggalLahir = new Date(data.tanggal_lahir).toLocaleDateString('id-ID');
        ttl = data.tempat_lahir + ', ' + tanggalLahir;
    } else if (data.tempat_lahir) {
        ttl = data.tempat_lahir;
    } else if (data.tanggal_lahir) {
        ttl = new Date(data.tanggal_lahir).toLocaleDateString('id-ID');
    }
    document.getElementById('detailTtl').textContent = ttl;
    
    document.getElementById('detailNoHp').textContent = data.no_telepon || data.no_hp || '-';
    document.getElementById('detailEmail').textContent = data.email || '-';
    document.getElementById('detailAngkatan').textContent = data.angkatan || '-';
    document.getElementById('detailAlamat').textContent = data.alamat || '-';
    document.getElementById('detailKeterangan').textContent = data.keterangan || '-';
    
    // Format tanggal daftar
    let tanggalDaftar = '-';
    if (data.created_at) {
        tanggalDaftar = new Date(data.created_at).toLocaleDateString('id-ID');
    }
    document.getElementById('detailTanggalDaftar').textContent = tanggalDaftar;
    
    // Set edit button untuk membuka modal edit, bukan redirect
    document.getElementById('btnEditFromModal').onclick = function() {
        // Tutup modal detail saat ini
        const detailModalInstance = bootstrap.Modal.getInstance(document.getElementById('detailModal'));
        detailModalInstance.hide();

        // Buka modal edit dengan data yang sama
        openEditModal(data);
    };

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    modal.show();
}

// Inject maps dari PHP untuk dependent dropdown di modal Tambah/Edit
const maps = <?= json_encode($maps ?? [], JSON_UNESCAPED_UNICODE) ?>;

// Helper: isi select opsi
function fillSelect(sel, items, selectedId = '') {
  sel.innerHTML = '<option value="">Pilih</option>';
  if (!items) return;
  items.forEach(it => {
    const opt = document.createElement('option');
    opt.value = it.id;
    opt.textContent = it.nama;
    if (String(it.id) === String(selectedId)) opt.selected = true;
    sel.appendChild(opt);
  });
}

// Cascade handler untuk Tambah
const addCabang = document.getElementById('add_id_cabang');
const addUniv = document.getElementById('add_id_universitas');
const addFak = document.getElementById('add_id_fakultas');
const addProdi = document.getElementById('add_id_program_studi');
const addKom = document.getElementById('add_id_komisariat');

addCabang?.addEventListener('change', () => {
  const cid = addCabang.value;
  fillSelect(addUniv, maps.universitasByCabang?.[cid] || []);
  fillSelect(addFak, []);
  fillSelect(addProdi, []);
  // komisariat bisa berdasarkan cabang atau universitas, default by cabang
  fillSelect(addKom, maps.komisariatByCabang?.[cid] || []);
});

addUniv?.addEventListener('change', () => {
  const uid = addUniv.value;
  fillSelect(addFak, maps.fakultasByUniversitas?.[uid] || []);
  fillSelect(addProdi, []);
  // perketat komisariat by universitas jika tersedia
  if (uid && maps.komisariatByUniversitas?.[uid]) {
    fillSelect(addKom, maps.komisariatByUniversitas[uid]);
  }
});

addFak?.addEventListener('change', () => {
  const fid = addFak.value;
  fillSelect(addProdi, maps.prodiByFakultas?.[fid] || []);
});

// Helper function untuk membuka dan mengisi modal edit
function openEditModal(data) {
  // Set action update
  const form = document.getElementById('formEditAnggota');
  form.action = siteUrl + '/anggota/update/' + data.id_anggota;

  // Isi field dasar
  document.getElementById('edit_nama_lengkap').value = data.nama_lengkap || '';
  document.getElementById('edit_nama_panggilan').value = data.nama_panggilan || '';
  document.getElementById('edit_jenis_kelamin').value = data.jenis_kelamin || '';
  document.getElementById('edit_tempat_lahir').value = data.tempat_lahir || '';
  document.getElementById('edit_tanggal_lahir').value = data.tanggal_lahir || '';
  document.getElementById('edit_angkatan').value = data.angkatan || '';
  document.getElementById('edit_alamat').value = data.alamat || '';
  document.getElementById('edit_keterangan').value = data.keterangan || '';
  document.getElementById('edit_no_hp').value = data.no_telepon || data.no_hp || '';
  document.getElementById('edit_email').value = data.email || '';
  document.getElementById('edit_nik').value = data.nik || '';
  document.getElementById('edit_status_keanggotaan').value = data.status_keanggotaan || 'Anggota Biasa';
  document.getElementById('edit_tanggal_daftar').value = (data.created_at || '').substring(0,10);
  document.getElementById('edit_foto_lama').value = data.foto || '';

  // Cascade dropdowns
  const selCab = document.getElementById('edit_id_cabang');
  const selUnv = document.getElementById('edit_id_universitas');
  const selFak = document.getElementById('edit_id_fakultas');
  const selPro = document.getElementById('edit_id_program_studi');
  const selKom = document.getElementById('edit_id_komisariat');

  // Set cabang, lalu turunan
  selCab.value = data.id_cabang || '';
  fillSelect(selUnv, maps.universitasByCabang?.[selCab.value] || [], data.id_universitas || '');
  fillSelect(selFak, maps.fakultasByUniversitas?.[data.id_universitas] || [], data.id_fakultas || '');
  fillSelect(selPro, maps.prodiByFakultas?.[data.id_fakultas] || [], data.id_program_studi || '');

  // Komisariat bisa by universitas atau cabang
  if (data.id_universitas && maps.komisariatByUniversitas?.[data.id_universitas]) {
    fillSelect(selKom, maps.komisariatByUniversitas[data.id_universitas], data.id_komisariat || '');
  } else {
    fillSelect(selKom, maps.komisariatByCabang?.[selCab.value] || [], data.id_komisariat || '');
  }

  // Change handlers untuk edit (agar tetap reaktif saat user ubah)
  selCab.onchange = () => {
    const cid = selCab.value;
    fillSelect(selUnv, maps.universitasByCabang?.[cid] || []);
    fillSelect(selFak, []);
    fillSelect(selPro, []);
    fillSelect(selKom, maps.komisariatByCabang?.[cid] || []);
  };
  selUnv.onchange = () => {
    const uid = selUnv.value;
    fillSelect(selFak, maps.fakultasByUniversitas?.[uid] || []);
    fillSelect(selPro, []);
    if (uid && maps.komisariatByUniversitas?.[uid]) {
      fillSelect(selKom, maps.komisariatByUniversitas[uid]);
    }
  };
  selFak.onchange = () => {
    const fid = selFak.value;
    fillSelect(selPro, maps.prodiByFakultas?.[fid] || []);
  };

  // Tampilkan modal
  const modal = new bootstrap.Modal(document.getElementById('editModal'));
  modal.show();
}

// Edit: buka modal dan isi data + cascade (robust parsing)
$(document).on('click', 'a.js-open-edit', function(e) {
  e.preventDefault();
  const raw = $(this).attr('data-anggota') || '';
  try {
    const data = parseDataAttr(raw);
    if (!data) throw new Error('Empty data');
    openEditModal(data);
  } catch (err) {
    console.error('Gagal parse data anggota:', err, raw);
    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Data anggota tidak valid.' });
  }
});

// Tambah helper untuk membatasi input NIK: hanya angka & maks 16 digit
function enforceNikInput(el) {
  const digits = el.value.replace(/\D+/g, '').slice(0, 16);
  if (el.value !== digits) el.value = digits;
}
document.querySelectorAll('.js-nik-input').forEach((el) => {
  // pada input
  el.addEventListener('input', () => enforceNikInput(el));
  // pada paste
  el.addEventListener('paste', (e) => {
    e.preventDefault();
    const text = (e.clipboardData || window.clipboardData).getData('text') || '';
    el.value = text.replace(/\D+/g, '').slice(0, 16);
    el.dispatchEvent(new Event('input'));
  });
});

// Sinkronisasi massal anggota -> tb_user (konfirmasi lalu redirect)
document.getElementById('btnSyncUsers')?.addEventListener('click', function () {
  Swal.fire({
    icon: 'question',
    title: 'Sinkronkan User?',
    text: 'Semua anggota dengan NIK akan dibuat/diupdate di tb_user (level: anggota). Lanjutkan?',
    showCancelButton: true,
    confirmButtonText: 'Ya, Sinkronkan',
    cancelButtonText: 'Batal',
    reverseButtons: true,
    buttonsStyling: false,
    customClass: {
      confirmButton: 'btn btn-primary me-2',
      cancelButton: 'btn btn-secondary'
    }
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.fire({
        title: 'Memproses...',
        text: 'Mohon tunggu, sedang melakukan sinkronisasi',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
      });
      window.location.href = siteUrl + '/anggota/sync-users';
    }
  });
});
</script>
<?= $this->endSection(); ?>