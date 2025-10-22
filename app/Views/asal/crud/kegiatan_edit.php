<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>


<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
    <div class="col-md-12">
    <div class="card mb-4">
    <div class="container mt-5">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Forms/</span> EDIT Data Kerjasama</h4>

    <form action="<?= base_url('dokumen/update/' . $dokumen['id']) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="row">
        <div class="col-xl">
        <div class="card">  
    
          <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">
   
    <select name="dokumen[nm_kerjasama]" class="form-control" required>
        <option value="">Pilih Jenis Kerjasama</option>
        <?php foreach ($jenis_kerjasama_options as $jenis): ?>
            <option value="<?= $jenis['nm_kerjasama'] ?>" <?= ($dokumen['nm_kerjasama'] == $jenis['nm_kerjasama']) ? 'selected' : '' ?>>
                <?= $jenis['nm_kerjasama'] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <label for="jenis_kerjasama">Jenis Dokumen Kerjasama:</label>
</div>
          </div>
           <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">
         
            <input type="text" name="dokumen[nomor_dokumen]" class="form-control" value="<?= $dokumen['nomor_dokumen'] ?>" required>
            <label for="nomor_dokumen">Nomor Dokumen:</label>
            </div>
            </div>
        
           <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">
          
            <input type="text" name="dokumen[judul_kerjasama]" class="form-control" value="<?= $dokumen['judul_kerjasama'] ?>" required>
            <label for="judul_kerjasama">Judul Kerjasama:</label>
            </div>
            </div>

           <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">
           
            <input type="text" name="dokumen[deskripsi]" class="form-control" value="<?= $dokumen['deskripsi'] ?>">
            <label for="deskripsi">Deskripsi</label>
        </div>
        </div>
        </div>
        </div>
        <div class="col-xl">
        <div class="card">  

        
           <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">
   
    <select name="dokumen[status]" class="form-control" required>
        <option value="">Pilih Status Kerjasama</option>
        <?php foreach ($status_options as $status): ?>
            <option value="<?= $status['nm_status'] ?>" <?= ($dokumen['status'] == $status['nm_status']) ? 'selected' : '' ?>>
                <?= $status['nm_status'] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <label for="status">Status Kerjasama:</label>
    </div>
    </div>
           <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">
         
            <input type="date" name="dokumen[tanggal_awal]" class="form-control" value="<?= $dokumen['tanggal_awal'] ?>" required>
            <label for="tanggal_awal">Tanggal Awal:</label>
            </div>
            </div>

           <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">
           
            <input type="date" name="dokumen[tanggal_akhir]" class="form-control" value="<?= $dokumen['tanggal_akhir'] ?>" required>
            <label for="tanggal_akhir">Tanggal Akhir:</label>
            </div>
            </div>

            <div class="col-md-12 col-12 mb-6">
            <div class="form-floating form-floating-outline mb-4">
                
                <input type="file" name="dokumen" class="form-control" accept=".pdf,.doc,.docx" onchange="previewDokumen(this)">
                <label for="dokumen">Upload Dokumen:</label>
                <small>File saat ini: 
                <a href="<?= base_url('public/dokumen/' . basename($dokumen['dokumen'])) ?>" target="_blank">
            <?= basename($dokumen['dokumen']) ?>
        </a>

    <br>


            </div>

            <!-- Area pratinjau dokumen -->
            <div class="mb-3" id="preview-container" style="display: none;">
                <h5>Pratinjau Dokumen:</h5>
                <iframe id="preview-dokumen" style="width: 100%; height: 500px;" frameborder="0"></iframe>
            </div>
            </div>
            </div>
        </div>
    



      
       
        <div class="card mb-4">
           <div class="col-xl">  
           <?php 
           $i = 1;
           foreach ($penggiat as $index => $p): ?>
        <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">Penggiat Kerjasama</h5>
                      <small class="text-body float-end">Pihak <?= $i++ ?> </small>
                    </div>
        <div id="penggiat-container">
           
                
              <div class="form-floating form-floating-outline mb-4">
                        
                        <input type="text" id="nama_instansi_<?= $index ?>" name="penggiat[nama_instansi][]" class="form-control" value="<?= $p['nama_instansi'] ?>" required>
                        <label for="nama_instansi_<?= $index ?>">Nama Instansi:</label>
                    </div>
                    <div class="form-floating form-floating-outline mb-4">
                       
                        <input type="text" id="alamat_<?= $index ?>" name="penggiat[alamat][]" class="form-control" value="<?= $p['alamat'] ?>" required>
                        <label for="alamat_<?= $index ?>">Alamat:</label>
                    </div>
                    <h6>Penandatangan   <small>(Pejabat yang Menandatangani Dokumen)</small> </h6>
                    <div class="row mb-2">
                      <div class="col-md-6">
                 <div class="form-floating form-floating-outline mb-4">
                       
                        <input type="text" id="nama_<?= $index ?>" name="penggiat[nama][]" class="form-control" value="<?= $p['nama'] ?>" >
                        <label for="nama_<?= $index ?>">Nama:</label>
                    </div>
                      </div>
                      <div class="col-md-6">
                      <div class="form-floating form-floating-outline mb-4">
                       
                        <input type="text" id="jabatan_<?= $index ?>" name="penggiat[jabatan][]" class="form-control" value="<?= $p['jabatan'] ?>" >
                        <label for="jabatan_<?= $index ?>">Jabatan:</label>
                    </div>
                      </div>
                    </div>
              
                      <h6>Penanggung Jawab   <small>(Jika Ada!)</small> </h6>
                      <div class="row mb-2">
                        <div class="col-md-6">
                   <div class="form-floating form-floating-outline mb-4">
                        <label for="nama_<?= $index ?>">Nama:</label>
                        <input type="text" id="nama_penanggung_jawab<?= $index ?>" name="penggiat[nama_penanggung_jawab][]" class="form-control" value="<?= $p['nama_penanggung_jawab'] ?>">
                    </div>
                        </div>
                        <div class="col-md-6">
                        <div class="form-floating form-floating-outline mb-4">
                        <label for="jabatan_<?= $index ?>">Jabatan:</label>
                        <input type="text" id="jabatan__penanggung_jawab<?= $index ?>" name="penggiat[jabatan_penanggung_jawab][]" class="form-control" value="<?= $p['jabatan_penanggung_jawab'] ?>">
                    </div>
                        </div>
                      </div>
                
                <div id="form-alokasi-pendapatan" style="display: none;">
                <div class="row mb-2">
                <div class="col-md-6">
                <div class="form-floating form-floating-outline mb-4">
       
        <input type="number" name="dokumen[alokasi_anggaran]" class="form-control" placeholder="Alokasi Anggaran" value="<?= isset($dokumen['alokasi_anggaran']) ? $dokumen['alokasi_anggaran'] : ''; ?>">
        <label for="alokasi_anggaran">Alokasi Anggaran:</label>
    </div>
                </div>
    <div class="col-md-6">
    <div class="form-floating form-floating-outline mb-4">
        
        <input type="number" name="dokumen[nilai_pendapatan]" class="form-control" placeholder="Nilai Pendapatan" value="<?= isset($dokumen['nilai_pendapatan']) ? $dokumen['nilai_pendapatan'] : ''; ?>">
        <label for="nilai_pendapatan">Nilai Pendapatan/Income Generate:</label>
    </div>
    </div>
                </div>
</div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="btn btn-success mb-3" onclick="tambahPenggiat()">Tambah Penggiat</button>
        </div>
        </div>
        <br>
        <div class="card mb-4">
        <div class="col-xl"> 
        <div class="row g-4">  
        <?php 
         $i = 1;
        foreach ($kegiatan as $index => $k): ?>
        <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">Bentuk Kegiatan  <?= $i++ ?> </h5>
                   
                    </div>
        <div id="kegiatan-container">
           
                <div class="row mb-2">
                <div class="col-md-6">
                                <label for="bentuk_kegiatan_<?= $index ?>">Bentuk Kegiatan:</label>
                                <select name="kegiatan[bentuk_kegiatan][]" id="bentuk_kegiatan_<?= $index ?>" class="form-control" required>
                                    <option value="">Pilih Bentuk Kegiatan</option>
                                    <?php foreach ($bentuk_kegiatan_options as $bentuk): ?>
                                        <option value="<?= $bentuk['nm_bentukkegiatan'] ?>" <?= ($k['bentuk_kegiatan'] == $bentuk['nm_bentukkegiatan']) ? 'selected' : '' ?>>
                                            <?= $bentuk['nm_bentukkegiatan'] ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                    <div class="col-md-6">
                        <label for="nilai_kontrak_<?= $index ?>">Nilai Kontrak:</label>
                        <input type="number" id="nilai_kontrak_<?= $index ?>" name="kegiatan[nilai_kontrak][]" class="form-control" value="<?= $k['nilai_kontrak'] ?>" >
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label for="sasaran_<?= $index ?>">Sasaran:</label>
                        <input type="text" id="sasaran_<?= $index ?>" name="kegiatan[sasaran][]" class="form-control" value="<?= $k['sasaran'] ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="indikator_kinerja_<?= $index ?>">Indikator Kinerja:</label>
                        <input type="text" id="indikator_kinerja_<?= $index ?>" name="kegiatan[indikator_kinerja][]" class="form-control" value="<?= $k['indikator_kinerja'] ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="keterangan_<?= $index ?>">Keterangan:</label>
                    <textarea id="keterangan_<?= $index ?>" name="kegiatan[keterangan][]" class="form-control"><?= $k['keterangan'] ?></textarea>
                </div>
            <?php endforeach; ?>
        </div>
       
        </div>
        <button type="button" class="btn btn-success mb-3" onclick="tambahKegiatan()">Tambah Kegiatan</button>
        </div>
        </div>
        <!-- Tombol Submit -->
        <div class="row mt-3">
        <div class="d-grid gap-2 col-lg-6 mx-auto">
        <button type="submit" class="btn btn-primary btn-lg">Update</button>
        <a href="<?= base_url('kegiatan') ?>" class="btn btn-secondary btn-lg">Kembali</a>
        </div>
        </div>
    </form>

   <!-- Menampilkan alert jika ada -->
   <?php if (session()->getFlashdata('success')): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Data berhasil diupdate.',
                showConfirmButton: true
            });
        </script>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: 'Gagal mengupdate data.',
                showConfirmButton: true
            });
        </script>
    <?php endif; ?>

</div>
</div>
    </div>
</div>

































<script>
 
    // Fungsi untuk menambah form penggiat kerja sama secara dinamis
    function tambahPenggiat() {
    var container = document.getElementById('penggiat-container');
    var formId = new Date().getTime(); // Buat ID unik

    var newForm = document.createElement('div');
    newForm.setAttribute('id', 'penggiat-' + formId);
    newForm.classList.add('row', 'mb-2');

    newForm.innerHTML = `
         
         <div class="card mb-4">
         <div class="col-xl"> 
        <div class="row g-4">  
        <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">Pihak Mitra Kerjasama</h5>
                  
                    </div>
        <div class="form-floating form-floating-outline mb-2">
            
            <select id="nama_instansi_${formId}" name="penggiat[nama_instansi][]" 
                class="form-control mitra-select" required></select>
                <label for="nama_instansi_${formId}">Nama Instansi:</label>
        </div>
       <div class="form-floating form-floating-outline mb-2">
            
            <input type="text" id="alamat_${formId}" name="penggiat[alamat][]" 
                class="form-control" placeholder="Alamat"  required>
                <label for="alamat_${formId}">Alamat:</label>
        </div>
        <h6>Penandatangan   <small>(Pejabat yang Menandatangani Dokumen)</small> </h6>
        <div class="row mb-1">
             <div class="col-md-6">
                   <div class="form-floating form-floating-outline mb-2">
                
                <input type="text" id="nama_${formId}" name="penggiat[nama][]" 
                    class="form-control" placeholder="Nama" >
                    <label for="nama_${formId}">Nama:</label>
            </div>
            </div>
             <div class="col-md-6">
                   <div class="form-floating form-floating-outline mb-2">
               
                <input type="text" id="jabatan_${formId}" name="penggiat[jabatan][]" 
                    class="form-control" placeholder="Jabatan" >
                     <label for="jabatan_${formId}">Jabatan:</label>
            </div>
            </div>
        </div>
          <h6>Penanggung Jawab   <small>(Jika Ada!)</small> </h6>
         <div class="row mb-2">
             <div class="col-md-6">
                   <div class="form-floating form-floating-outline mb-4">
               
                <input type="text" id="nama_penanggung_jawab_${formId}" name="penggiat[nama_penanggung_jawab][]" 
                    class="form-control" placeholder="Nama" >
                     <label for="nama_penanggung_jawab_${formId}">Nama:</label>
            </div>
            </div>
            <div class="col-md-6">
                   <div class="form-floating form-floating-outline mb-4">
              
                <input type="text" id="jabatan_penanggung_jawab_${formId}" name="penggiat[jabatan_penanggung_jawab][]" 
                    class="form-control" placeholder="Jabatan" >
                      <label for="jabatan_penanggung_jawab_${formId}">Jabatan:</label>
            </div>
            </div>
        </div>
        </div>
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
             <div class="card mb-4">
             <div class="col-xl"> 
        <div class="row g-4">  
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
                placeholder="Nilai Kontrak" >
        </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label for="sasaran_${kegiatanId}">Sasaran:</label>
                        <input type="text" id="sasaran_${kegiatanId}" name="kegiatan[sasaran][]" class="form-control" placeholder="Sasaran">
                    </div>
                    <div class="col-md-6">
                        <label for="indikator_kinerja_${kegiatanId}">Indikator Kinerja:</label>
                        <input type="text" id="indikator_kinerja_${kegiatanId}" name="kegiatan[indikator_kinerja][]" class="form-control" placeholder="Indikator Kinerja" >
                    </div>
                </div>
                <div class="mb-3">
                    <label for="keterangan_${kegiatanId}">Keterangan:</label>
                    <textarea id="keterangan_${kegiatanId}" name="kegiatan[keterangan][]" class="form-control" placeholder="Keterangan" ></textarea>
                </div>
               
                </div>
                  <button type="button" class="btn btn-danger" onclick="hapusKegiatan(${kegiatanId})">Hapus Kegiatan</button>
                </div>
               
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
</script>

<script>
    // Menangani submit form
    document.querySelector('form').addEventListener('submit', function(event) {
        event.preventDefault(); // Mencegah pengiriman form default

        // Mengambil data form
        var formData = new FormData(this);

        // Kirim data menggunakan fetch
        fetch(this.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: data.message,
                    showConfirmButton: true
                }).then(() => {
                    // Setelah pengguna mengklik OK, redirect ke halaman kegiatan
                    window.location.href = "<?= base_url('kegiatan') ?>";
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: data.message,
                    showConfirmButton: true
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan',
                text: 'Terjadi kesalahan saat menghubungi server.',
                showConfirmButton: true
            });
        });
    });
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
<?= $this->endSection(); ?>