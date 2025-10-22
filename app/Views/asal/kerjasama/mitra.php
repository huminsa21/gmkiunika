<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
  
    <div class="col-md-12">
        <div class="card mb-2">
            <h1 class="card-header">Daftar Mitra</h1>
            <div class="card-body">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#backDropModal">
                    Tambah Mitra
                </button>
            </div>
            <div class="col-md-12">
            <div class="class-datatable text-nowrap">
                <table id="mitraTable" class="table table-striped table-responsive">
                    <thead>
                        <tr style="text-align: center;">
                            <th>No</th>
                            <th>Nama Institusi</th>
                            <th>Negara</th>
                            <th>Klasifikasi</th>
                            <th>Alamat</th>                            
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody> <!-- Kosong, akan diisi dengan AJAX -->
                </table>
            </div>
            </div>
        </div>
    </div>


        <!-- Modal Tambah Mitra -->
        <div class="modal fade" id="backDropModal" data-bs-backdrop="static" tabindex="-1">
            <div class="modal-dialog">
                <form id="mitraForm" class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Tambah Data Mitra</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="form-floating mb-3 form-floating-outline">
                            <select class="form-select" id="klasifikasiSelect" required></select>
                            <label for="klasifikasiSelect">Klasifikasi Mitra</label>
                        </div>
                        <div class="form-floating mb-3 form-floating-outline">
                            <select class="form-select" id="negaraSelect" required></select>
                            <label for="negaraSelect">Negara</label>
                        </div>
                        <div class="input-group input-group-merge">
                        <span class="input-group-text">🏢</span>
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control" id="institusi" placeholder="Nama Institusi" required />
                            <label for="institusi">Nama Institusi</label>
                        </div>
                        </div>
                        <br />
                        <div class="input-group input-group-merge">
                        <span class="input-group-text">🗺️📌</span>
                        <div class="form-floating form-floating-outline">
                            <textarea type="text" class="form-control" id="alamat" placeholder="Alamat" required></textarea>
                            <label for="alamat">Alamat</label>
                        </div>
                        </div>
                        <br>
                        <div class="input-group input-group-merge">
                        <span class="input-group-text">📞</span>
                        <div class="form-floating form-floating-outline">
                            <input type="text" class="form-control" id="telp" placeholder="Nomor Telepon" />
                            <label for="telp">Nomor Telepon</label>
                        </div>
                        </div>
                        <br>
                        <div class="input-group input-group-merge">
                        <span class="input-group-text">📃</span>
                        <div class="form-floating form-floating-outline">
                            <input type="url" class="form-control" id="website" placeholder="Website" />
                            <label for="website">Website</label>
                        </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>


<!-- Modal Edit Mitra -->
<div class="modal fade" id="editModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <form id="editForm" class="modal-content">
            <?= csrf_field(); ?> <!-- Token CSRF -->
            <div class="modal-header">
                <h4 class="modal-title">Edit Data Mitra</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit-id" />
                <div class="form-floating mb-3 form-floating-outline">
                    <select class="form-select" id="edit-klasifikasiSelect" required>
                        <option value="">Pilih Klasifikasi</option> <!-- Placeholder -->
                    </select>
                    <label for="edit-klasifikasiSelect">Klasifikasi Mitra</label>
                </div>
                <div class="form-floating mb-3 form-floating-outline">
                    <select class="form-select" id="edit-negaraSelect" required>
                        <option value="">Pilih Negara</option> <!-- Placeholder -->
                    </select>
                    <label for="edit-negaraSelect">Negara</label>
                </div>
                <div class="input-group input-group-merge">
                        <span class="input-group-text">🏢</span>
                        <div class="form-floating form-floating-outline">
                    <input type="text" class="form-control" id="edit-institusi" placeholder="Nama Institusi" required />
                    <label for="edit-institusi">Nama Institusi</label>
                </div>
                </div>
                <br />
                <div class="input-group input-group-merge">
                        <span class="input-group-text">🗺️📌</span>
                        <div class="form-floating form-floating-outline">
                    <input type="text" class="form-control" id="edit-alamat" placeholder="Alamat" required />
                    <label for="edit-alamat">Alamat</label>
                </div>
                </div>
                <br>
                <div class="input-group input-group-merge">
                        <span class="input-group-text">📞</span>
                        <div class="form-floating form-floating-outline">
                    <input type="text" class="form-control" id="edit-telp" placeholder="Nomor Telepon"/>
                    <label for="edit-telp">Nomor Telepon</label>
                </div>
            </div>
            <br>
            <div class="input-group input-group-merge">
                        <span class="input-group-text">📃</span>
                        <div class="form-floating form-floating-outline">
                    <input type="url" class="form-control" id="edit-website" placeholder="Website" />
                    <label for="edit-website">Website</label>
                </div>
</div>
<br>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus data mitra ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteButton">Hapus</button>
            </div>
        </div>
    </div>
</div>
 <!-- Modal Alert -->
        <div class="modal fade" id="alertModal" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="alertModalTitle">Informasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="alertModalBody">
                        <!-- Pesan akan ditampilkan di sini -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" id="alertModalOkButton">OK</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- JavaScript Section -->
<script>
    $(document).ready(function () {
        const table = $('#mitraTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: {
                url: '<?= site_url('mitra-data'); ?>',
                type: 'GET'
            },
            columns: [
                { data: null, render: (data, type, row, meta) => meta.row + 1 },
                { data: 'nm_institusi' },
                { data: 'country_name' },
                { data: 'nm_klasifikasi' },
                { data: 'alamat' },
                { data: 'status' },
                { data: null, render: (data) => `
    <button class="btn btn-xs btn-warning edit-btn" data-id="${data.id}"><span class="tf-icons mdi mdi-pencil-outline mdi-14px"></span></button>
    <button class="btn btn-xs btn-danger delete-btn" data-id="${data.id}"><span class="tf-icons mdi mdi-trash-can-outline mdi-14px"></span></button>
` }
            ]
        });
        $(document).on('click', '.edit-btn', function () {
    const id = $(this).data('id');

    // Ambil data mitra berdasarkan ID
    $.ajax({
        url: "<?= site_url('menu/getMitraDataById/'); ?>" + id,
        method: "GET",
        dataType: "json",
        success: function (data) {
            $('#edit-id').val(data.id);
            $('#edit-institusi').val(data.nm_institusi);
            $('#edit-telp').val(data.telp);
            $('#edit-website').val(data.website);
            $('#edit-alamat').val(data.alamat);

            
            // Set dropdown dengan data yang ada
            loadKlasifikasiMitra(data.kode_klasifikasi);
            loadNegara(data.id_country);

            // Show modal
            const editModal = new bootstrap.Modal(document.getElementById('editModal'));
            editModal.show();
        }
    });
});

// Fungsi untuk memuat klasifikasi mitra
function loadKlasifikasiMitra(selectedValue) {
    $.ajax({
        url: "<?= site_url('menu/getKlasifikasiMitra'); ?>",
        method: "GET",
        dataType: "json",
        success: function (data) {
            populateSelect($('#edit-klasifikasiSelect'), data, 'kode_klasifikasi', 'nm_klasifikasi', 'Pilih Klasifikasi');
            $('#edit-klasifikasiSelect').val(selectedValue); // Set nilai terpilih
        }
    });
}

// Fungsi untuk memuat negara
function loadNegara(selectedValue) {
    $.ajax({
        url: "<?= site_url('menu/getNegara'); ?>",
        method: "GET",
        dataType: "json",
        success: function (data) {
            populateSelect($('#edit-negaraSelect'), data, 'id_country', 'country_name', 'Pilih Negara');
            $('#edit-negaraSelect').val(selectedValue); // Set nilai terpilih
        }
    });
}


let deleteId; // Variabel global untuk menyimpan ID yang akan dihapus

$(document).on('click', '.delete-btn', function () {
    deleteId = $(this).data('id'); // Simpan ID yang akan dihapus

    // Tampilkan modal konfirmasi
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
});

// Event listener untuk tombol konfirmasi hapus
$('#confirmDeleteButton').on('click', function () {
    if (deleteId) {
        $.ajax({
            url: "<?= site_url('menu/deleteMitra/'); ?>" + deleteId,
            method: "DELETE",
            dataType: "json",
            success: function (response) {
                if (response.status === 200) {
                    showAlert('Data Mitra Berhasil Dihapus!');
                    table.ajax.reload(); // Reload DataTable
                } else {
                    showAlert(response.message);
                }
            },
            error: function () {
                showAlert('Gagal menghapus data.');
            }
        });

        // Tutup modal setelah mengirim permintaan hapus
        const deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
        deleteModal.hide();
    }
});

$('#editForm').on('submit', function (e) {
    e.preventDefault();

    const data = {
        id: $('#edit-id').val(),
        kode_klasifikasi: $('#edit-klasifikasiSelect').val(),
        nm_institusi: $('#edit-institusi').val(),
        id_country: $('#edit-negaraSelect').val(),
         alamat: $('#edit-alamat').val(),
        telp: $('#edit-telp').val(),
        website: $('#edit-website').val()
    };

    $.ajax({
        url: "<?= site_url('menu/updateMitra'); ?>",
        method: "POST",
        data: data,
        dataType: "json",
        success: function (response) {
            if (response.status === 200) {
                $('#editModal').modal('hide'); // Tutup modal edit
                showAlert('Data Mitra Berhasil Diperbarui!');
                table.ajax.reload(); // Reload DataTable
            } else {
                showAlert(response.message);
            }
        },
        error: function (xhr) {
            let response = xhr.responseJSON || {};
            let errors = response.errors || {};
            let errorMessages = Object.values(errors).join('\n');
            showAlert('Gagal mengupdate data:\n' + errorMessages);
        }
    });
});


        function populateSelect(element, data, valueField, textField, placeholder) {
            element.empty();
            element.append(`<option value="">${placeholder}</option>`);
            data.forEach(item => {
                element.append(`<option value="${item[valueField]}">${item[textField]}</option>`);
            });
        }

        $.ajax({
            url: "<?= site_url('menu/getKlasifikasiMitra'); ?>",
            method: "GET",
            dataType: "json",
            success: function (data) {
                populateSelect($('#klasifikasiSelect'), data, 'kode_klasifikasi', 'nm_klasifikasi', 'Pilih Klasifikasi');
            }
        });

        $.ajax({
            url: "<?= site_url('menu/getNegara'); ?>",
            method: "GET",
            dataType: "json",
            success: function (data) {
                populateSelect($('#negaraSelect'), data, 'id_country', 'country_name', 'Pilih Negara');
            }
        });

        
        const modalElement = new bootstrap.Modal(document.getElementById('backDropModal'));
        const alertModalElement = new bootstrap.Modal(document.getElementById('alertModal'));


        $('#alertModalOkButton').on('click', function () {
            alertModalElement.hide(); // Tutup modal alert
            location.reload(); // Refresh halaman
        });

        $('#mitraForm').on('submit', function (e) {
            e.preventDefault();

            const data = {
                kode_klasifikasi: $('#klasifikasiSelect').val(),
                nm_institusi: $('#institusi').val(),
                id_country: $('#negaraSelect').val(),
               alamat: $('#alamat').val(),
                telp: $('#telp').val(),
                website: $('#website').val()
            };

            if (!data.kode_klasifikasi || !data.nm_institusi || !data.id_country) {
                showAlert('Semua kolom wajib diisi!');
                return;
            }

            $.ajax({
                url: "<?= site_url('menu/saveMitra'); ?>",
                method: "POST",
                data: data,
                dataType: "json",
                success: function (response) {
                    if (response.status === 200) {
                        modalElement.hide(); // Tutup modal form
                        showAlert('Data Mitra Berhasil Ditambahkan!');
                    } else {
                        showAlert(response.message);
                    }
                },
                error: function (xhr) {
                    let response = xhr.responseJSON || {};
                    let errors = response.errors || {};
                    let errorMessages = Object.values(errors).join('\n');
                    showAlert('Gagal menyimpan data:\n' + errorMessages);
                }
            });
        });

        function showAlert(message) {
            $('#alertModalBody').text(message);
            alertModalElement.show();
        }
    });
</script>
<?= $this->endSection(); ?>

