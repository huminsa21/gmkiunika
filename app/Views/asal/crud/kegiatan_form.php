<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<script>
   function tambahPenggiat() {
    var container = document.getElementById('penggiat-container');
    var formId = new Date().getTime(); // Buat ID unik

    var newForm = document.createElement('div');
    newForm.setAttribute('id', 'penggiat-' + formId);
    newForm.classList.add('row', 'mb-2');

    newForm.innerHTML = `

     
           <div class="col-xl">  

            <!-- Form Kedua: Penggiat Kerjasama -->
            <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">Mitra Kerjasama</h5>
                      <small class="text-body float-end"> Penggiat Kerjasama</small>
                    </div>
                    <div class="row mb-2">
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
        </div>
             <br>
                <h6>Penandatangan   <small>(Pejabat yang Menandatangani Dokumen)</small> </h6>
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
          <br>
                <h6>Penanggung Jawab   <small>(Jika Ada!)</small> </h6>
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
    <br>
        <button type="button" class="btn btn-danger" onclick="hapusPenggiat(${formId})">Hapus Penggiat</button>
        <hr>
        </div>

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
            
      
        <div class="col-xl">  
           <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">Bentuk Kegiatan</h5>
                   
                    </div>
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
                </div>
           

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
<script>
    function previewDokumen(input) {
    var file = input.files[0];
    var previewContainer = document.getElementById('preview-container');
    var previewFrame = document.getElementById('preview-dokumen');

    // Cek apakah file di-upload dan formatnya sesuai
    if (file) {
        var fileExtension = file.name.split('.').pop().toLowerCase();
        var fileURL = URL.createObjectURL(file);

        if (fileExtension === 'pdf') {
            previewContainer.style.display = 'block';
            previewFrame.src = fileURL; // Menampilkan pratinjau PDF di dalam iframe
        } else if (['jpg', 'jpeg', 'png'].includes(fileExtension)) {
            previewContainer.style.display = 'block';
            previewFrame.src = fileURL; // Menampilkan gambar di iframe, bisa juga pakai <img>
        } else {
            previewContainer.style.display = 'none';
            alert('File harus berupa PDF atau gambar (jpg/jpeg/png).');
        }
    }
}

    </script>

  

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
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
    <div class="col-md-12">
    <div class="card mb-4">
    <div class="container mt-5">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Forms/</span> Tambah Data Kerjasama</h4>

    <form action="<?= base_url('kegiatan/save') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

        <div class="row">
        <div class="col-xl">
        <div class="card">  
              <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">                    
                    <select name="dokumen[nm_kerjasama]" class="form-control" required>
                        <option value="">Pilih Jenis Kerjasama</option>
                        <?php foreach ($jenis_kerjasama_options as $jenis): ?>
                            <option value="<?= $jenis['nm_kerjasama'] ?>">
                                <?= $jenis['nm_kerjasama'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label for="jenis_kerjasama">Jenis Dokumen Kerjasama:</label>
            </div></div>


              <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">                
                <input type="text" name="dokumen[nomor_dokumen]" class="form-control" placeholder="Nomor Dokumen" required>
                <label for="nomor_dokumen">Nomor Dokumen:</label>
            </div></div>
              <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">               
                <input type="text" name="dokumen[judul_kerjasama]" class="form-control" placeholder="Judul Kerjasama" required>
                <label for="judul_kerjasama">Judul Kerjasama:</label>
            </div></div>
              <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">
                <label for="deskripsi">Deskripsi:</label>
                <textarea name="dokumen[deskripsi]" class="form-control" placeholder="Deskripsi" ></textarea>
                </div></div>
                </div>
                </div>
            


                <div class="col-xl">
                <div class="card">                      


           <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">           
    <select name="dokumen[status]" class="form-control" required>
        <option value="">Pilih Status Kerjasama</option>
        <?php foreach ($status_options as $status): ?>
            <option value="<?= $status['nm_status'] ?>"><?= $status['nm_status'] ?></option>
        <?php endforeach; ?>
    </select>
    <label for="judul_kerjasama">Judul Kerjasama:</label>
</div></div>
           <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">             
                <input type="date" name="dokumen[tanggal_awal]" class="form-control" required>
                <label for="tanggal_awal">Tanggal Awal:</label>
            </div></div>
           <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">             
                <input type="date" name="dokumen[tanggal_akhir]" class="form-control" required>
                <label for="tanggal_akhir">Tanggal Akhir:</label>
            </div></div>
           <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">
             
                <input type="file" name="dokumen" class="form-control" accept=".pdf,.doc,.docx" onchange="previewDokumen(this)" required>
                <label for="dokumen">Upload Dokumen:</label>
                <small id="file-name"></small>
            </div></div>
         

                <!-- Area pratinjau dokumen -->
                <div class="mb-3" id="preview-container" style="display: none;">
                    <h5>Pratinjau Dokumen:</h5>
                    <iframe id="preview-dokumen" style="width: 100%; height: 500px;" frameborder="0"></iframe>
                </div>
                </div>
                </div>
                </div>
  





            <br>        <div class="card mb-4">
           <div class="col-xl">  
            <!-- Form Kedua: Penggiat Kerjasama -->
            <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">Penggiat Kerjasama</h5>
                      <small class="text-body float-end">Pihak 1 </small>
                    </div>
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
                <br>
                <h6>Penandatangan   <small>(Pejabat yang Menandatangani Dokumen)</small> </h6>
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
                <br>
                <h6>Penanggung Jawab   <small>(Jika Ada!)</small> </h6>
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
            <br>
            <button type="button" class="btn btn-success mb-3" onclick="tambahPenggiat()">Tambah Penggiat</button>

           </div>
           </div>

           <br>




        <div class="card mb-4">
        <div class="col-xl">  
            <!-- Form Ketiga: Bentuk Kegiatan -->
            <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">Bentuk Kegiatan</h5>
                   
                    </div>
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
        </div></div>

            <!-- Tombol Submit -->
            <div class="row mt-3">
            <div class="d-grid gap-2 col-lg-6 mx-auto">
            <button type="submit" class="btn btn-primary">Simpan Semua</button>
            <a href="<?= base_url('kegiatan') ?>" class="btn btn-secondary">Kembali</a>
            </div>
            </div>
        </form>
    </div>
    </div>
    </div>

<?= $this->endSection(); ?>