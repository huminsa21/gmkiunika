<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Kerjasama</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
   function tambahPenggiat() {
    var container = document.getElementById('penggiat-container');
    var formId = new Date().getTime(); // Buat ID unik

    var newForm = document.createElement('div');
    newForm.setAttribute('id', 'penggiat-' + formId);
    newForm.classList.add('row', 'mb-2');

    newForm.innerHTML = `
        <div class="col-md-6">
            <label for="nama_instansi_${formId}">Nama Instansi:</label>
            <select id="nama_instansi_${formId}" name="penggiat[nama_instansi][]" 
                class="form-control mitra-select" required></select>
        </div>
        <div class="col-md-6">
            <label for="alamat_${formId}">Alamat:</label>
            <input type="text" id="alamat_${formId}" name="penggiat[alamat][]" 
                class="form-control" placeholder="Alamat" readonly required>
        </div>
        <div class="row mb-2">
            <div class="col-md-6">
                <label for="nama_${formId}">Nama:</label>
                <input type="text" id="nama_${formId}" name="penggiat[nama][]" 
                    class="form-control" placeholder="Nama" required>
            </div>
            <div class="col-md-6">
                <label for="jabatan_${formId}">Jabatan:</label>
                <input type="text" id="jabatan_${formId}" name="penggiat[jabatan][]" 
                    class="form-control" placeholder="Jabatan" required>
            </div>
        </div>
         <div class="row mb-2">
        <div class="col-md-6">
            <label for="nama_penanggung_jawab_${formId}">Nama Penanggung Jawab:</label>
            <input type="text" id="nama_penanggung_jawab_${formId}" name="penggiat[nama_penanggung_jawab][]" 
                class="form-control" placeholder="Nama Penanggung Jawab">
        </div>
        <div class="col-md-6">
            <label for="jabatan_penanggung_jawab_${formId}">Jabatan Penanggung Jawab:</label>
            <input type="text" id="jabatan_penanggung_jawab_${formId}" name="penggiat[jabatan_penanggung_jawab][]" 
                class="form-control" placeholder="Jabatan Penanggung Jawab">
        </div>
    </div>
        <button type="button" class="btn btn-danger" onclick="hapusPenggiat(${formId})">Hapus Penggiat</button>
        <hr>
    `;
    container.appendChild(newForm);

    // Inisialisasi Select2 untuk pencarian mitra
    $(`#nama_instansi_${formId}`).select2({
    placeholder: 'Cari Mitra',
    ajax: {
        url: '<?= base_url('kegiatan/getMitra') ?>',
        dataType: 'json',
        delay: 250,
        data: function (params) {
            return { search: params.term };
        },
        processResults: function (data) {
            return {
                results: data.map(function (item) {
                    return { id: item.nm_institusi, text: item.nm_institusi };
                })
            };
        },
        cache: true
    }
}).on('select2:select', function (e) {
    var namaInstansi = e.params.data.text;

    // Lakukan AJAX request untuk mendapatkan detail alamat
    $.ajax({
        url: '<?= base_url('kegiatan/getMitraDetailByName') ?>',
        type: 'GET',
        data: { nama_instansi: namaInstansi },
        dataType: 'json',
        success: function (data) {
            console.log('Alamat ditemukan:', data); // Debugging
            $(`#alamat_${formId}`).val(data.alamat); // Isi alamat otomatis
        },
        error: function (xhr, status, error) {
            console.error('Gagal mendapatkan alamat:', xhr.responseText); // Debugging error
            $(`#alamat_${formId}`).val('Alamat tidak ditemukan');
        }
    });
});

}




        // Fungsi untuk menghapus form penggiat dengan konfirmasi
        function hapusPenggiat(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data ini akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    var formToRemove = document.getElementById('penggiat-' + id);
                    formToRemove.remove();
                }
            });
        }

        // Fungsi untuk menambah form kegiatan secara dinamis
        function tambahKegiatan() {
            var container = document.getElementById('kegiatan-container');
            var kegiatanId = new Date().getTime();  // Membuat ID unik berdasarkan waktu

            var newKegiatan = document.createElement('div');
            newKegiatan.setAttribute('id', 'kegiatan-' + kegiatanId);  // Set ID unik untuk form kegiatan ini
            newKegiatan.classList.add('mb-3');

            newKegiatan.innerHTML = `
                <div class="row mb-2">
                  <div class="col-md-6">
            <label for="bentuk_kegiatan_${kegiatanId}">Bentuk Kegiatan:</label>
            <select id="bentuk_kegiatan_${kegiatanId}" name="kegiatan[bentuk_kegiatan][]" 
                class="form-control kegiatan-select" required></select>
        </div>
        <div class="col-md-6">
            <label for="nilai_kontrak_${kegiatanId}">Nilai Kontrak:</label>
            <input type="number" id="nilai_kontrak_${kegiatanId}" 
                name="kegiatan[nilai_kontrak][]" class="form-control" 
                placeholder="Nilai Kontrak">
        </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label for="sasaran_${kegiatanId}">Sasaran:</label>
                        <input type="text" id="sasaran_${kegiatanId}" name="kegiatan[sasaran][]" class="form-control" placeholder="Sasaran" >
                    </div>
                    <div class="col-md-6">
                        <label for="indikator_kinerja_${kegiatanId}">Indikator Kinerja:</label>
                        <input type="text" id="indikator_kinerja_${kegiatanId}" name="kegiatan[indikator_kinerja][]" class="form-control" placeholder="Indikator Kinerja">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="keterangan_${kegiatanId}">Keterangan:</label>
                    <textarea id="keterangan_${kegiatanId}" name="kegiatan[keterangan][]" class="form-control" placeholder="Keterangan" ></textarea>
                </div>
                <button type="button" class="btn btn-danger" onclick="hapusKegiatan(${kegiatanId})">Hapus Kegiatan</button>
                <hr>
            `;
            container.appendChild(newKegiatan);
             // Inisialisasi Select2 untuk bentuk kegiatan
    $(`#bentuk_kegiatan_${kegiatanId}`).select2({
        placeholder: 'Pilih Bentuk Kegiatan',
        ajax: {
            url: '<?= base_url('kegiatan/getBentukKegiatan') ?>',
            dataType: 'json',
            delay: 250,
            processResults: function (data) {
                return {
                    results: data.map(function (item) {
                        return { id: item.nm_bentukkegiatan, text: item.nm_bentukkegiatan };
                    })
                };
            },
            cache: true
        }
    });
        }
        

        // Fungsi untuk menghapus form kegiatan dengan konfirmasi
        function hapusKegiatan(id) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data ini akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    var kegiatanToRemove = document.getElementById('kegiatan-' + id);
                    kegiatanToRemove.remove();
                }
            });
        }

        // Fungsi untuk menampilkan nama file yang dipilih dan validasi ekstensi
        function tampilkanNamaFile(input) {
            var file = input.files[0];
            var allowedExtensions = /(\.pdf|\.doc|\.docx)$/i;
            
            if (!allowedExtensions.exec(file.name)) {
                Swal.fire('Error', 'File harus berformat PDF, DOC, atau DOCX.', 'error');
                input.value = ''; // Reset file input
                document.getElementById('file-name').textContent = '';
                return;
            }
            
            document.getElementById('file-name').textContent = 'File terpilih: ' + file.name;
        }
    </script>

<script>
    // Fungsi untuk menampilkan atau menyembunyikan form tambahan
    function toggleAlokasiPendapatan() {
        var jenisKerjasama = document.querySelector('select[name="dokumen[nm_kerjasama]"]').value;

        // Cek jika ID adalah 2 (MoA) atau 3 (IA)
        if (jenisKerjasama == 'Memorandum of Aggreement (MoA)' || jenisKerjasama == 'Implementation Arrangement (IA)') {
            document.getElementById('form-alokasi-pendapatan').style.display = 'block'; // Tampilkan form
        } else {
            document.getElementById('form-alokasi-pendapatan').style.display = 'none'; // Sembunyikan form
        }
    }

    // Jalankan fungsi ketika halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        toggleAlokasiPendapatan();

        // Tambahkan event listener pada select jenis kerjasama
        document.querySelector('select[name="dokumen[nm_kerjasama]"]').addEventListener('change', toggleAlokasiPendapatan);
    });
</script>
<script>
    $(document).ready(function () {
        // Tangkap submit form dan kirim dengan AJAX
        $('form').on('submit', function (e) {
            e.preventDefault();  // Cegah form dari pengiriman biasa

            // Kirim data form menggunakan AJAX
            var formData = new FormData(this);  // Ambil data form

            $.ajax({
                url: $(this).attr('action'),  // URL action dari form
                type: 'POST',
                data: formData,
                processData: false,  // Jangan proses data secara otomatis
                contentType: false,  // Jangan set konten tipe secara otomatis
                success: function (response) {
                    if (response.status === 'success') {
                        // Tampilkan SweetAlert jika sukses
                        Swal.fire({
                            title: 'Berhasil!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Redirect ke halaman kegiatan_list setelah klik OK
                                window.location.href = '<?= base_url('/kegiatan') ?>';
                            }
                        });
                    } else {
                        // Tampilkan SweetAlert jika gagal
                        Swal.fire({
                            title: 'Gagal!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function (xhr, status, error) {
                    // Tampilkan alert jika terjadi kesalahan pada server
                    Swal.fire({
                        title: 'Error!',
                        text: 'Terjadi kesalahan pada server.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });
    });
</script>

    <style>
        /* Styling tambahan untuk form */
        #penggiat-container .row, #kegiatan-container .row {
            padding: 10px;
            border: 1px solid #ddd;
            margin-bottom: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <div class="container mt-5">
        <h2>Form Kerjasama</h2>

       <!-- Tampilkan alert jika ada flashdata sukses -->
<?php if (session()->getFlashdata('success')): ?>
    <script>
        Swal.fire({
            title: 'Berhasil!',
            text: '<?= session()->getFlashdata('success') ?>',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('/kegiatan') ?>';  // Redirect ke halaman kegiatan_list
            }
        });
    </script>
<?php endif; ?>

<!-- Tampilkan alert jika ada flashdata error -->
<?php if (session()->getFlashdata('error')): ?>
    <script>
        Swal.fire({
            title: 'Gagal!',
            text: '<?= session()->getFlashdata('error') ?>',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    </script>
<?php endif; ?>

        <!-- Form Pertama: Dokumen -->
        <h3 class="mb-3">Form Dokumen</h3>
        <form action="<?= base_url('kegiatan/save') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="mb-3">
    <label for="jenis_kerjasama">Jenis Dokumen Kerjasama:</label>
    <select name="dokumen[nm_kerjasama]" class="form-control" required>
        <option value="">Pilih Jenis Kerjasama</option>
        <?php foreach ($jenis_kerjasama_options as $jenis): ?>
            <option value="<?= $jenis['nm_kerjasama'] ?>">
                <?= $jenis['nm_kerjasama'] ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
            <div class="mb-3">
                <label for="nomor_dokumen">Nomor Dokumen:</label>
                <input type="text" name="dokumen[nomor_dokumen]" class="form-control" placeholder="Nomor Dokumen" required>
            </div>
            <div class="mb-3">
                <label for="judul_kerjasama">Judul Kerjasama:</label>
                <input type="text" name="dokumen[judul_kerjasama]" class="form-control" placeholder="Judul Kerjasama" required>
            </div>
            <div class="mb-3">
                <label for="deskripsi">Deskripsi:</label>
                <textarea name="dokumen[deskripsi]" class="form-control" placeholder="Deskripsi" ></textarea>
            </div>
            <div class="mb-3">
    <label for="status">Status Kerjasama:</label>
    <select name="dokumen[status]" class="form-control" required>
        <option value="">Pilih Status Kerjasama</option>
        <?php foreach ($status_options as $status): ?>
            <option value="<?= $status['nm_status'] ?>"><?= $status['nm_status'] ?></option>
        <?php endforeach; ?>
    </select>
</div>
            <div class="mb-3">
                <label for="tanggal_awal">Tanggal Awal:</label>
                <input type="date" name="dokumen[tanggal_awal]" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="tanggal_akhir">Tanggal Akhir:</label>
                <input type="date" name="dokumen[tanggal_akhir]" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="dokumen">Upload Dokumen:</label>
                <input type="file" name="dokumen" class="form-control" accept=".pdf,.doc,.docx" onchange="tampilkanNamaFile(this)" required>
                <small id="file-name"></small>
            </div>

            <!-- Form Kedua: Penggiat Kerjasama -->
            <h3 class="mb-3">Form Penggiat Kerjasama</h3>
            <div id="penggiat-container">
                <div class="row mb-2">
                <div class="col-md-6">
                            <label for="nama_instansi_1">Nama Instansi:</label>
                            <input type="text" id="nama_instansi_1" name="penggiat[nama_instansi][]" 
                                class="form-control" value="Universitas Katolik Santo Thomas Medan" readonly required>
                        </div>
                        <div class="col-md-6">
                            <label for="alamat_1">Alamat:</label>
                            <input type="text" id="alamat_1" name="penggiat[alamat][]" 
                                class="form-control" value="Jl. Setia Budi No.479, Tj. Sari, Kec. Medan Selayang, Kota Medan, Sumatera Utara 20133" readonly required>
                        </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label for="nama_1">Nama:</label>
                        <input type="text" id="nama_1" name="penggiat[nama][]" class="form-control" placeholder="Nama" required>
                    </div>
                    <div class="col-md-6">
                        <label for="jabatan_1">Jabatan:</label>
                        <input type="text" id="jabatan_1" name="penggiat[jabatan][]" class="form-control" placeholder="Jabatan" required>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label for="nama_penanggung_jawab">Nama Penanggung Jawab:</label>
                        <input type="text" id="nama_penanggung_jawab" name="penggiat[nama_penanggung_jawab][]" 
                            class="form-control" placeholder="Nama Penanggung Jawab">
                    </div>
                    <div class="col-md-6">
                        <label for="jabatan_penanggung_jawab">Jabatan Penanggung Jawab:</label>
                        <input type="text" id="jabatan_penanggung_jawab" name="penggiat[jabatan_penanggung_jawab][]" 
                            class="form-control" placeholder="Jabatan Penanggung Jawab">
                    </div>
                </div>
                <div id="form-alokasi-pendapatan" style="display: none;">
                    <div class="mb-3">
                        <label for="alokasi_anggaran">Alokasi Anggaran:</label>
                        <input type="number" name="dokumen[alokasi_anggaran]" class="form-control" placeholder="Alokasi Anggaran">
                    </div>
                    <div class="mb-3">
                        <label for="nilai_pendapatan">Nilai Pendapatan/Income Generate:</label>
                        <input type="number" name="dokumen[nilai_pendapatan]" class="form-control" placeholder="Nilai Pendapatan">
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-success mb-3" onclick="tambahPenggiat()">Tambah Penggiat</button>

            <!-- Form Ketiga: Bentuk Kegiatan -->
            <h3 class="mb-3">Form Bentuk Kegiatan</h3>
            <div id="kegiatan-container">
                <div class="row mb-2">
                <div class="col-md-6">
            <label for="bentuk_kegiatan_1">Bentuk Kegiatan:</label>
            <select id="bentuk_kegiatan_1" name="kegiatan[bentuk_kegiatan][]" 
            class="form-control" required>
            <option value="">Pilih Bentuk Kegiatan</option>
            <?php foreach ($bentuk_kegiatan_options as $kegiatan): ?>
                <option value="<?= $kegiatan['nm_bentukkegiatan'] ?>">
                    <?= $kegiatan['nm_bentukkegiatan'] ?>
                </option>
            <?php endforeach; ?>
        </select>
        </div>
        <div class="col-md-6">
            <label for="nilai_kontrak_1">Nilai Kontrak:</label>
            <input type="number" id="nilai_kontrak_1" 
                name="kegiatan[nilai_kontrak][]" class="form-control" 
                placeholder="Nilai Kontrak" >
        </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label for="sasaran_1">Sasaran:</label>
                        <input type="text" id="sasaran_1" name="kegiatan[sasaran][]" class="form-control" placeholder="Sasaran" >
                    </div>
                    <div class="col-md-6">
                        <label for="indikator_kinerja_1">Indikator Kinerja:</label>
                        <input type="text" id="indikator_kinerja_1" name="kegiatan[indikator_kinerja][]" class="form-control" placeholder="Indikator Kinerja" >
                    </div>
                </div>
                <div class="mb-3">
                    <label for="keterangan_1">Keterangan:</label>
                    <textarea id="keterangan_1" name="kegiatan[keterangan][]" class="form-control" placeholder="Keterangan" ></textarea>
                </div>
            </div>
            <button type="button" class="btn btn-success mb-3" onclick="tambahKegiatan()">Tambah Kegiatan</button>

            <!-- Tombol Submit -->
            <button type="submit" class="btn btn-primary">Simpan Semua</button>
        </form>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>




</body>
</html>
