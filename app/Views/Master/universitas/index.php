<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">Data Universitas</h4>
                    <p class="text-muted mb-0">Daftar semua universitas yang terdaftar dalam sistem.</p>
                </div>
                <button type="button" 
                        class="btn btn-primary" 
                        data-bs-toggle="modal" 
                        data-bs-target="#modalUniversitas" 
                        onclick="resetForm()">
                    <i class="mdi mdi-plus me-1"></i>Tambah Universitas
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
                                <th>Nama Universitas</th>
                                <th>Singkatan</th>
                                <th>Cabang</th>
                                <th>Jml Fakultas</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($universitas) && is_array($universitas)): ?>
                                <?php foreach ($universitas as $index => $row): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <div>
                                            <h6 class="mb-0"><?= esc($row['nama_universitas']) ?></h6>
                                            <small class="text-muted">ID: <?= esc($row['id_universitas']) ?></small>
                                        </div>
                                    </td>
                                    <td><?= esc($row['singkatan']) ?: '-' ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($row['nama_cabang']) ?></span></td>
                                    <td class="text-center">
                                        <span class="badge bg-info"><?= $row['jumlah_fakultas'] ?? 0 ?></span>
                                    </td>
                                    <td><?= esc($row['alamat']) ?: '-' ?></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-info" 
                                                    onclick="viewDetail(<?= $row['id_universitas'] ?>)" 
                                                    title="Detail">
                                                <i class="mdi mdi-eye"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-primary" 
                                                    onclick="editData(<?= $row['id_universitas'] ?>)" 
                                                    title="Edit">
                                                <i class="mdi mdi-pencil"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    onclick="deleteData(<?= $row['id_universitas'] ?>, '<?= esc($row['nama_universitas']) ?>')" 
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
                                            <i class="mdi mdi-school-outline mdi-48px d-block mb-2"></i>
                                            <p>Belum ada data universitas.</p>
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
<div class="modal fade" id="modalUniversitas" tabindex="-1" aria-labelledby="modalUniversitasLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalUniversitasLabel">
                    <i class="mdi mdi-plus-circle-outline me-2"></i>Tambah Universitas
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formUniversitas" method="POST" class="js-confirm-submit">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="id_universitas" id="id_universitas">
                
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Cabang <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_cabang" name="id_cabang" required>
                                <option value="">-- Pilih Cabang --</option>
                                <?php foreach ($cabang as $cb): ?>
                                    <option value="<?= $cb['id_cabang'] ?>"><?= esc($cb['nama_cabang']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Singkatan</label>
                            <input type="text" class="form-control" id="singkatan" name="singkatan" maxlength="50">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Nama Universitas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_universitas" name="nama_universitas" maxlength="150" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3"></textarea>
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
                    <i class="mdi mdi-school-outline me-2"></i>Detail Universitas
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
    $('#formUniversitas')[0].reset();
    $('#formMethod').val('POST');
    $('#id_universitas').val('');
    $('#formUniversitas').attr('action', '<?= base_url('master/universitas/store') ?>');
    $('#modalUniversitasLabel').html('<i class="mdi mdi-plus-circle-outline me-2"></i>Tambah Universitas');
    $('#btnSubmit').html('<i class="mdi mdi-content-save me-1"></i>Simpan');
}

function editData(id) {
    $.ajax({
        url: '<?= base_url('master/universitas/edit') ?>/' + id,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#id_universitas').val(response.data.id_universitas);
                $('#id_cabang').val(response.data.id_cabang);
                $('#nama_universitas').val(response.data.nama_universitas);
                $('#singkatan').val(response.data.singkatan);
                $('#alamat').val(response.data.alamat);
                
                $('#formMethod').val('POST');
                $('#formUniversitas').attr('action', '<?= base_url('master/universitas/update') ?>/' + id);
                $('#modalUniversitasLabel').html('<i class="mdi mdi-pencil-outline me-2"></i>Edit Universitas');
                $('#btnSubmit').html('<i class="mdi mdi-content-save me-1"></i>Update');
                
                new bootstrap.Modal(document.getElementById('modalUniversitas')).show();
            }
        },
        error: function() {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal mengambil data universitas' });
        }
    });
}

function viewDetail(id) {
    $.ajax({
        url: '<?= base_url('master/universitas/show') ?>/' + id,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                let data = response.data;
                let html = `
                    <tr><th width="30%">Nama Universitas</th><td>${data.nama_universitas}</td></tr>
                    <tr><th>Singkatan</th><td>${data.singkatan || '-'}</td></tr>
                    <tr><th>Cabang</th><td><span class="badge bg-secondary">${data.nama_cabang}</span></td></tr>
                    <tr><th>Jumlah Fakultas</th><td><span class="badge bg-info">${data.jumlah_fakultas || 0}</span></td></tr>
                    <tr><th>Alamat</th><td>${data.alamat || '-'}</td></tr>
                    <tr><th>Dibuat Pada</th><td>${data.created_at}</td></tr>
                `;
                $('#detailContent').html(html);
                new bootstrap.Modal(document.getElementById('modalDetail')).show();
            }
        },
        error: function() {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal mengambil detail universitas' });
        }
    });
}

function deleteData(id, nama) {
    Swal.fire({
        icon: 'warning',
        title: 'Konfirmasi Hapus',
        html: `Apakah Anda yakin ingin menghapus universitas:<br><strong>${nama}</strong>?<br><small class="text-muted">Universitas yang memiliki fakultas tidak dapat dihapus.</small>`,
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
                url: '<?= base_url('master/universitas/delete') ?>/' + id,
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
