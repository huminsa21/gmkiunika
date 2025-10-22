<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dokumen</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="container mt-5">
    <h2>Edit Dokumen</h2>

    <form action="<?= base_url('dokumen/update/' . $dokumen['id']) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        
        <h3 class="mb-3">Form Dokumen</h3>
        <div class="mb-3">
            <label for="nomor_dokumen">Nomor Dokumen:</label>
            <input type="text" name="nomor_dokumen" class="form-control" value="<?= $dokumen['nomor_dokumen'] ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="judul_kerjasama">Judul Kerjasama:</label>
            <input type="text" name="judul_kerjasama" class="form-control" value="<?= $dokumen['judul_kerjasama'] ?>" required>
        </div>

        <div class="mb-3">
    <label for="status">Status Kerjasama:</label>
    <select name="status" class="form-control" required>
        <option value="">Pilih Status Kerjasama</option>
        <?php foreach ($status_options as $status): ?>
            <option value="<?= $status['nm_status'] ?>" <?= ($dokumen['status'] == $status['nm_status']) ? 'selected' : '' ?>>
                <?= $status['nm_status'] ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

        <div class="mb-3">
            <label for="tanggal_awal">Tanggal Awal:</label>
            <input type="date" name="tanggal_awal" class="form-control" value="<?= $dokumen['tanggal_awal'] ?>" required>
        </div>

        <div class="mb-3">
            <label for="tanggal_akhir">Tanggal Akhir:</label>
            <input type="date" name="tanggal_akhir" class="form-control" value="<?= $dokumen['tanggal_akhir'] ?>" required>
        </div>

        <div class="mb-3">
            <label for="dokumen">Upload Dokumen:</label>
            <input type="file" name="dokumen" class="form-control" accept=".pdf,.doc,.docx">
            <small>File saat ini: <a href="<?= base_url($dokumen['dokumen']) ?>" target="_blank"><?= basename($dokumen['dokumen']) ?></a></small>
        </div>

        <h3 class="mb-3">Form Penggiat Kerjasama</h3>
        <div id="penggiat-container">
            <?php foreach ($penggiat as $index => $p): ?>
                <div class="row mb-2">
                        <div class="col-md-6">
                            <label for="nama_instansi_<?= $index ?>">Nama Instansi:</label>
                            <select id="nama_instansi_<?= $index ?>" name="penggiat[nama_instansi][]" class="form-control mitra-select" required>
                                <option value="<?= $p['nama_instansi'] ?>" selected><?= $p['nama_instansi'] ?></option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="alamat_<?= $index ?>">Alamat:</label>
                            <input type="text" id="alamat_<?= $index ?>" name="penggiat[alamat][]" class="form-control" value="<?= $p['alamat'] ?>" required>
                        </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label for="nama_<?= $index ?>">Nama:</label>
                        <input type="text" id="nama_<?= $index ?>" name="penggiat[nama][]" class="form-control" value="<?= $p['nama'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="jabatan_<?= $index ?>">Jabatan:</label>
                        <input type="text" id="jabatan_<?= $index ?>" name="penggiat[jabatan][]" class="form-control" value="<?= $p['jabatan'] ?>" required>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="btn btn-success mb-3" onclick="tambahPenggiat()">Tambah Penggiat</button>

        <h3 class="mb-3">Form Kegiatan</h3>
        <div id="kegiatan-container">
            <?php foreach ($kegiatan as $index => $k): ?>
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
                        <input type="number" id="nilai_kontrak_<?= $index ?>" name="kegiatan[nilai_kontrak][]" class="form-control" value="<?= $k['nilai_kontrak'] ?>" required>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-6">
                        <label for="sasaran_<?= $index ?>">Sasaran:</label>
                        <input type="text" id="sasaran_<?= $index ?>" name="kegiatan[sasaran][]" class="form-control" value="<?= $k['sasaran'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="indikator_kinerja_<?= $index ?>">Indikator Kinerja:</label>
                        <input type="text" id="indikator_kinerja_<?= $index ?>" name="kegiatan[indikator_kinerja][]" class="form-control" value="<?= $k['indikator_kinerja'] ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="keterangan_<?= $index ?>">Keterangan:</label>
                    <textarea id="keterangan_<?= $index ?>" name="kegiatan[keterangan][]" class="form-control" required><?= $k['keterangan'] ?></textarea>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="btn btn-success mb-3" onclick="tambahKegiatan()">Tambah Kegiatan</button>

        <!-- Tombol Submit -->
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= base_url('kegiatan') ?>" class="btn btn-secondary">Kembali</a>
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    // Fungsi untuk menambah form penggiat kerja sama secara dinamis
    function tambahPenggiat() {
        var container = document.getElementById('penggiat-container');
        var formId = new Date().getTime();  // Membuat ID unik berdasarkan waktu

        var newForm = document.createElement('div');
        newForm.setAttribute('id', 'penggiat-' + formId);  // Set ID unik untuk form ini
        newForm.classList.add('mb-3');

        newForm.innerHTML = `
            <div class="row mb-2">
                <div class="col-md-6">
                    <label for="nama_instansi_${formId}">Nama Instansi:</label>
                    <input type="text" id="nama_instansi_${formId}" name="penggiat[nama_instansi][]" class="form-control" placeholder="Nama Instansi" required>
                </div>
                <div class="col-md-6">
                    <label for="alamat_${formId}">Alamat:</label>
                    <input type="text" id="alamat_${formId}" name="penggiat[alamat][]" class="form-control" placeholder="Alamat" required>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6">
                    <label for="nama_${formId}">Nama:</label>
                    <input type="text" id="nama_${formId}" name="penggiat[nama][]" class="form-control" placeholder="Nama" required>
                </div>
                <div class="col-md-6">
                    <label for="jabatan_${formId}">Jabatan:</label>
                    <input type="text" id="jabatan_${formId}" name="penggiat[jabatan][]" class="form-control" placeholder="Jabatan" required>
                </div>
            </div>
            <button type="button" class="btn btn-danger" onclick="hapusPenggiat(${formId})">Hapus Penggiat</button>
            <hr>
        `;
        container.appendChild(newForm);
    }

    // Fungsi untuk menghapus form penggiat dengan konfirmasi
    function hapusPenggiat(id) {
        var formToRemove = document.getElementById('penggiat-' + id);
        formToRemove.remove();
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
                    <select name="kegiatan[bentuk_kegiatan][]" id="bentuk_kegiatan_${kegiatanId}" class="form-control" required>
                        <option value="">Pilih Bentuk Kegiatan</option>
                        <option value="Pelatihan">Pelatihan</option>
                        <option value="Workshop">Workshop</option>
                        <option value="Penelitian">Penelitian</option>
                        <option value="Kerjasama Teknis">Kerjasama Teknis</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="nilai_kontrak_${kegiatanId}">Nilai Kontrak:</label>
                    <input type="number" id="nilai_kontrak_${kegiatanId}" name="kegiatan[nilai_kontrak][]" class="form-control" placeholder="Nilai Kontrak" required>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col-md-6">
                    <label for="sasaran_${kegiatanId}">Sasaran:</label>
                    <input type="text" id="sasaran_${kegiatanId}" name="kegiatan[sasaran][]" class="form-control" placeholder="Sasaran" required>
                </div>
                <div class="col-md-6">
                    <label for="indikator_kinerja_${kegiatanId}">Indikator Kinerja:</label>
                    <input type="text" id="indikator_kinerja_${kegiatanId}" name="kegiatan[indikator_kinerja][]" class="form-control" placeholder="Indikator Kinerja" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="keterangan_${kegiatanId}">Keterangan:</label>
                <textarea id="keterangan_${kegiatanId}" name="kegiatan[keterangan][]" class="form-control" placeholder="Keterangan" required></textarea>
            </div>
            <button type="button" class="btn btn-danger" onclick="hapusKegiatan(${kegiatanId})">Hapus Kegiatan</button>
            <hr>
        `;
        container.appendChild(newKegiatan);
    }

    // Fungsi untuk menghapus form kegiatan dengan konfirmasi
    function hapusKegiatan(id) {
        var kegiatanToRemove = document.getElementById('kegiatan-' + id);
        kegiatanToRemove.remove();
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
                    text: 'Data berhasil diupdate.',
                    showConfirmButton: true
                }).then(() => {
                    // Setelah pengguna mengklik OK, redirect ke halaman kegiatan
                    window.location.href = "<?= base_url('kegiatan') ?>";
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Gagal mengupdate data.',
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
</body>
</html>
