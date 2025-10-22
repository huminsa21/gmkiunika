<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">Data Program Studi</h4>
                    <p class="text-muted mb-0">Daftar semua program studi yang terdaftar dalam sistem.</p>
                </div>
                <button type="button" 
                        class="btn btn-primary" 
                        data-bs-toggle="modal" 
                        data-bs-target="#modalProdi" 
                        onclick="resetForm()">
                    <i class="mdi mdi-plus me-1"></i>Tambah Program Studi
                </button>
            </div>

            <div class="card-body">
                <!-- Flash Messages -->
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
                    <table class="table table-bordered" id="dataTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Program Studi</th>
                                <th>Jenjang</th>
                                <th>Fakultas</th>
                                <th>Universitas</th>
                                <th>Cabang</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($program_studi) && is_array($program_studi)): ?>
                                <?php foreach ($program_studi as $index => $row): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <div>
                                            <h6 class="mb-0"><?= esc($row['nama_prodi']) ?></h6>
                                            <small class="text-muted">ID: <?= esc($row['id_prodi']) ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary"><?= esc($row['jenjang']) ?></span>
                                    </td>
                                    <td>
                                        <div>
                                            <span class="fw-bold"><?= esc($row['nama_fakultas']) ?></span>
                                            <?php if (!empty($row['singkatan_fakultas'])): ?>
                                                <br><small class="text-muted">(<?= esc($row['singkatan_fakultas']) ?>)</small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?= esc($row['nama_universitas']) ?>
                                        <?php if (!empty($row['singkatan_univ'])): ?>
                                            <br><small class="text-muted">(<?= esc($row['singkatan_univ']) ?>)</small>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="badge bg-secondary"><?= esc($row['nama_cabang']) ?></span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-info" 
                                                    onclick="viewDetail(<?= $row['id_prodi'] ?>)" 
                                                    title="Detail">
                                                <i class="mdi mdi-eye"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-primary" 
                                                    onclick="editData(<?= $row['id_prodi'] ?>)" 
                                                    title="Edit">
                                                <i class="mdi mdi-pencil"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    onclick="deleteData(<?= $row['id_prodi'] ?>, '<?= esc($row['nama_prodi']) ?>')" 
                                                    title="Hapus">
                                                <i class="mdi mdi-trash-can-outline"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-book-education-outline mdi-48px d-block mb-2"></i>
                                            <p>Belum ada data program studi.</p>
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

<!-- Modal Form -->
<div class="modal fade" id="modalProdi" tabindex="-1" aria-labelledby="modalProdiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalProdiLabel">
                    <i class="mdi mdi-plus-circle-outline me-2"></i>Tambah Program Studi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formProdi" method="POST" class="js-confirm-submit">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="id_prodi" id="id_prodi">
                
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Fakultas <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_fakultas" name="id_fakultas" required>
                                <option value="">-- Pilih Fakultas --</option>
                                <?php foreach ($fakultas as $fak): ?>
                                    <option value="<?= $fak['id_fakultas'] ?>">
                                        <?= esc($fak['nama_fakultas']) ?> 
                                        - <?= esc($fak['nama_universitas']) ?>
                                        (<?= esc($fak['nama_cabang']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Nama Program Studi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_prodi" name="nama_prodi" maxlength="150" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Jenjang <span class="text-danger">*</span></label>
                            <select class="form-select" id="jenjang" name="jenjang" required>
                                <option value="">-- Pilih --</option>
                                <option value="D3">D3</option>
                                <option value="D4">D4</option>
                                <option value="S1">S1</option>
                                <option value="S2">S2</option>
                                <option value="S3">S3</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="mdi mdi-close me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnSubmit">
                        <i class="mdi mdi-content-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDetailLabel">
                    <i class="mdi mdi-book-education-outline me-2"></i>Detail Program Studi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <tbody id="detailContent">
                            <!-- Detail content will be loaded here -->
                        </tbody>
                    </table>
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

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
.swal2-container { z-index: 20000 !important; }
.swal2-actions { gap: 0.75rem !important; }
.swal2-styled { font-size: 0.875rem !important; padding: 0.5rem 1.25rem !important; min-width: 100px !important; }
</style>

<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        responsive: true,
        language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json' },
        columnDefs: [{ targets: 0, orderable: false, searchable: false }]
    });
});

function resetForm() {
    $('#formProdi')[0].reset();
    $('#formMethod').val('POST');
    $('#id_prodi').val('');
    $('#formProdi').attr('action', '<?= base_url('master/program-studi/store') ?>');
    $('#modalProdiLabel').html('<i class="mdi mdi-plus-circle-outline me-2"></i>Tambah Program Studi');
    $('#btnSubmit').html('<i class="mdi mdi-content-save me-1"></i>Simpan');
}

function editData(id) {
    $.ajax({
        url: '<?= base_url('master/program-studi/edit') ?>/' + id,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#id_prodi').val(response.data.id_prodi);
                $('#id_fakultas').val(response.data.id_fakultas);
                $('#nama_prodi').val(response.data.nama_prodi);
                $('#jenjang').val(response.data.jenjang);
                
                $('#formMethod').val('POST');
                $('#formProdi').attr('action', '<?= base_url('master/program-studi/update') ?>/' + id);
                $('#modalProdiLabel').html('<i class="mdi mdi-pencil-outline me-2"></i>Edit Program Studi');
                $('#btnSubmit').html('<i class="mdi mdi-content-save me-1"></i>Update');
                
                new bootstrap.Modal(document.getElementById('modalProdi')).show();
            }
        },
        error: function() {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal mengambil data program studi' });
        }
    });
}

function viewDetail(id) {
    $.ajax({
        url: '<?= base_url('master/program-studi/show') ?>/' + id,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                let data = response.data;
                let html = `
                    <tr><th width="30%">Nama Program Studi</th><td>${data.nama_prodi}</td></tr>
                    <tr><th>Jenjang</th><td><span class="badge bg-primary">${data.jenjang}</span></td></tr>
                    <tr><th>Fakultas</th><td>${data.nama_fakultas} ${data.singkatan_fakultas ? '(' + data.singkatan_fakultas + ')' : ''}</td></tr>
                    <tr><th>Universitas</th><td>${data.nama_universitas} ${data.singkatan_univ ? '(' + data.singkatan_univ + ')' : ''}</td></tr>
                    <tr><th>Cabang</th><td><span class="badge bg-secondary">${data.nama_cabang}</span></td></tr>
                    <tr><th>Dibuat Pada</th><td>${data.created_at}</td></tr>
                `;
                $('#detailContent').html(html);
                new bootstrap.Modal(document.getElementById('modalDetail')).show();
            }
        },
        error: function() {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal mengambil detail program studi' });
        }
    });
}

function deleteData(id, nama) {
    Swal.fire({
        icon: 'warning',
        title: 'Konfirmasi Hapus',
        html: `Apakah Anda yakin ingin menghapus program studi:<br><strong>${nama}</strong>?<br><small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>`,
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        buttonsStyling: false,
        customClass: { confirmButton: 'btn btn-danger me-2', cancelButton: 'btn btn-secondary' }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({ title: 'Menghapus...', text: 'Mohon tunggu', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
            
            $.ajax({
                url: '<?= base_url('master/program-studi/delete') ?>/' + id,
                type: 'POST',
                data: { _method: 'DELETE', <?= csrf_token() ?>: '<?= csrf_hash() ?>' },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({ icon: 'success', title: 'Berhasil', text: response.message }).then(() => location.reload());
                    } else {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: response.message });
                    }
                },
                error: function() {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan saat menghapus data' });
                }
            });
        }
    });
}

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
        customClass: { confirmButton: 'btn btn-primary me-2', cancelButton: 'btn btn-secondary' }
    }).then((res) => {
        if (res.isConfirmed) {
            Swal.fire({ title: 'Menyimpan...', text: 'Mohon tunggu', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
            form.submit();
        }
    });
});
</script>
<?= $this->endSection(); ?>
