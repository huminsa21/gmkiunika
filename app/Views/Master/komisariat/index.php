<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">Data Komisariat</h4>
                    <p class="text-muted mb-0">Daftar semua komisariat yang terdaftar dalam sistem.</p>
                </div>
                <button type="button" 
                        class="btn btn-primary" 
                        data-bs-toggle="modal" 
                        data-bs-target="#modalKomisariat" 
                        onclick="resetForm()">
                    <i class="mdi mdi-plus me-1"></i>Tambah Komisariat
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
                                <th>Nama Komisariat</th>
                                <th>Singkatan</th>
                                <th>Universitas</th>
                                <th>Cabang</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($komisariat) && is_array($komisariat)): ?>
                                <?php foreach ($komisariat as $index => $row): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <div>
                                            <h6 class="mb-0"><?= esc($row['nama_komisariat']) ?></h6>
                                            <small class="text-muted">ID: <?= esc($row['id_komisariat']) ?></small>
                                        </div>
                                    </td>
                                    <td><?= esc($row['singkatan']) ?: '-' ?></td>
                                    <td>
                                        <div>
                                            <span class="fw-bold"><?= esc($row['nama_universitas']) ?></span>
                                            <?php if (!empty($row['singkatan_univ'])): ?>
                                                <br><small class="text-muted">(<?= esc($row['singkatan_univ']) ?>)</small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-secondary"><?= esc($row['nama_cabang']) ?></span></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-info" 
                                                    onclick="viewDetail(<?= $row['id_komisariat'] ?>)" 
                                                    title="Detail">
                                                <i class="mdi mdi-eye"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-primary" 
                                                    onclick="editData(<?= $row['id_komisariat'] ?>)" 
                                                    title="Edit">
                                                <i class="mdi mdi-pencil"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    onclick="deleteData(<?= $row['id_komisariat'] ?>, '<?= esc($row['nama_komisariat']) ?>')" 
                                                    title="Hapus">
                                                <i class="mdi mdi-trash-can-outline"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-office-building mdi-48px d-block mb-2"></i>
                                            <p>Belum ada data komisariat.</p>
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
<div class="modal fade" id="modalKomisariat" tabindex="-1" aria-labelledby="modalKomisariatLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalKomisariatLabel">
                    <i class="mdi mdi-plus-circle-outline me-2"></i>Tambah Komisariat
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formKomisariat" method="POST" class="js-confirm-submit">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <input type="hidden" name="id_komisariat" id="id_komisariat">
                
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Universitas <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_universitas" name="id_universitas" required>
                                <option value="">-- Pilih Universitas --</option>
                                <?php foreach ($universitas as $univ): ?>
                                    <option value="<?= $univ['id_universitas'] ?>">
                                        <?= esc($univ['nama_universitas']) ?> 
                                        (<?= esc($univ['nama_cabang']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Nama Komisariat <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_komisariat" name="nama_komisariat" maxlength="150" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Singkatan</label>
                            <input type="text" class="form-control" id="singkatan" name="singkatan" maxlength="50" placeholder="mis. KOM">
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
                    <i class="mdi mdi-office-building me-2"></i>Detail Komisariat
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
    $('#formKomisariat')[0].reset();
    $('#formMethod').val('POST');
    $('#id_komisariat').val('');
    $('#formKomisariat').attr('action', '<?= base_url('master/komisariat/store') ?>');
    $('#modalKomisariatLabel').html('<i class="mdi mdi-plus-circle-outline me-2"></i>Tambah Komisariat');
    $('#btnSubmit').html('<i class="mdi mdi-content-save me-1"></i>Simpan');
}

function editData(id) {
    $.ajax({
        url: '<?= base_url('master/komisariat/edit') ?>/' + id,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#id_komisariat').val(response.data.id_komisariat);
                $('#id_universitas').val(response.data.id_universitas);
                $('#nama_komisariat').val(response.data.nama_komisariat);
                $('#singkatan').val(response.data.singkatan);
                
                $('#formMethod').val('POST');
                $('#formKomisariat').attr('action', '<?= base_url('master/komisariat/update') ?>/' + id);
                $('#modalKomisariatLabel').html('<i class="mdi mdi-pencil-outline me-2"></i>Edit Komisariat');
                $('#btnSubmit').html('<i class="mdi mdi-content-save me-1"></i>Update');
                
                new bootstrap.Modal(document.getElementById('modalKomisariat')).show();
            }
        },
        error: function() {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal mengambil data komisariat' });
        }
    });
}

function viewDetail(id) {
    $.ajax({
        url: '<?= base_url('master/komisariat/show') ?>/' + id,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                let data = response.data;
                let html = `
                    <tr><th width="30%">Nama Komisariat</th><td>${data.nama_komisariat}</td></tr>
                    <tr><th>Singkatan</th><td>${data.singkatan || '-'}</td></tr>
                    <tr><th>Universitas</th><td>${data.nama_universitas} ${data.singkatan_univ ? '(' + data.singkatan_univ + ')' : ''}</td></tr>
                    <tr><th>Cabang</th><td><span class="badge bg-secondary">${data.nama_cabang}</span></td></tr>
                    <tr><th>Dibuat Pada</th><td>${data.created_at}</td></tr>
                `;
                $('#detailContent').html(html);
                new bootstrap.Modal(document.getElementById('modalDetail')).show();
            }
        },
        error: function() {
            Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal mengambil detail komisariat' });
        }
    });
}

function deleteData(id, nama) {
    Swal.fire({
        icon: 'warning',
        title: 'Konfirmasi Hapus',
        html: `Apakah Anda yakin ingin menghapus komisariat:<br><strong>${nama}</strong>?<br><small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>`,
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
                url: '<?= base_url('master/komisariat/delete') ?>/' + id,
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