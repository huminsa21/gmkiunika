<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-6"><span class="text-muted fw-light">Kerjasama /</span> Tambah Data Kerjasama</h4>

    <div class="card">
        <div class="card-header">
            <h5>Form Kerjasama</h5>
        </div>
        <div class="card-body">
            <form action="/repositori/simpan" method="POST" enctype="multipart/form-data">
                <?= csrf_field(); ?>
                
                <div class="form-group">
                    <label for="kode_kerjasama">Kode Kerjasama</label>
                    <input type="text" class="form-control" id="kode_kerjasama" name="kode_kerjasama" value="<?= $kode_kerjasama; ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="no_dokumen">Nomor Dokumen</label>
                    <input type="text" class="form-control" id="no_dokumen" name="no_dokumen">
                </div>

                <div class="form-group">
                    <label for="status">Status Kerjasama</label>
                    <select name="status" class="form-control">
                        <?php foreach ($status as $row): ?>
                            <option value="<?= $row['nm_status']; ?>">
                                <?= $row['nm_status']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="judul_kerjasama">Judul Kerjasama</label>
                    <input type="text" class="form-control" id="judul_kerjasama" name="judul_kerjasama">
                </div>

                <div class="form-group">
                    <label for="deskripsi_kerjasama">Deskripsi Kerjasama</label>
                    <div id="full-editor">
                        <p>
                            Silahkan Masukkan Deskripsi Kerjasamanya Say...💓
                        </p>
                    </div>
                </div>
                <input type="hidden" name="deskripsi_kerjasama" id="deskripsi_kerjasama" required>

                <div class="form-group">
                    <label for="tanggal_awal">Tanggal Awal</label>
                    <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal">
                </div>

                <div class="form-group">
                    <label for="tanggal_akhir">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        
                    <div id="penggiat-container">
                        <div class="card mt-3" id="pihak1">
                            <div class="card-header">
                                <h5>PENGGIAT KERJA SAMA - Pihak 1</h5>
                                <button class="btn btn-danger btn-sm float-right" onclick="removeCard(this)">
                                    <i class="material-icons">remove_circle</i>
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nm_instansi_1">Nama Instansi</label>
                                    <input type="text" class="form-control" id="nm_instansi_1" name="nm_instansi[]">
                                </div>

                                <div class="form-group">
                                    <label for="alamat_pegiat_1">Alamat</label>
                                    <input type="text" class="form-control" id="alamat_pegiat_1" name="alamat_pegiat[]">
                                </div>

                                <div class="form-group">
                                    <label for="nama_penandatangan_1">Nama Penandatangan</label>
                                    <input type="text" class="form-control" id="nama_penandatangan_1" name="nama_penandatangan[]">
                                </div>

                                <div class="form-group">
                                    <label for="jabatan_pt_1">Jabatan Penandatangan</label>
                                    <input type="text" class="form-control" id="jabatan_pt_1" name="jabatan_pt[]">
                                </div>
                                
                                <div class="form-group">
                                    <label for="nm_penanggungjawab_1">Nama Penanggung Jawab</label>
                                    <input type="text" class="form-control" id="nm_penanggungjawab_1" name="nm_penanggungjawab[]">
                                </div>

                                <div class="form-group">
                                    <label for="jabatan_pj_1">Jabatan Penanggung Jawab</label>
                                    <input type="text" class="form-control" id="jabatan_pj_1" name="jabatan_pj[]">
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="add-pegiat" class="btn btn-primary mt-3">Tambah Penggiat</button>
                </div>

                    <div class="col-md-6">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5>BENTUK KEGIATAN</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="bentuk_kegiatan">Pilih Bentuk Kegiatan</label>
                                    <select name="bentuk_kegiatan" class="form-control" id="bentuk_kegiatan" onchange="showAdditionalFields()">
                                        <option value="">-- Pilih Bentuk Kegiatan --</option>
                                        <?php foreach ($bentuk_kegiatan as $row): ?>
                                            <option value="<?= $row['kd_kegiatan']; ?>">
                                                <?= $row['nm_bentukkegiatan']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="nm_sasaran">Sasaran</label>
                                    <select name="nm_sasaran" class="form-control">
                                        <option value="">-- Pilih Sasaran --</option>
                                        <?php foreach ($sasaran as $row): ?>
                                            <option value="<?= $row['nm_sasaran']; ?>">
                                                <?= $row['nm_sasaran']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="nm_indikatorkerja">Indikator Kinerja</label>
                                    <select name="indikator_kinerja" class="form-control">
                                        <option value="">-- Pilih Indikator --</option>
                                        <?php foreach ($indikator as $row): ?>
                                            <option value="<?= $row['nm_indikatorkerja']; ?>">
                                                <?= $row['nm_indikatorkerja']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="nilai_kontrak">Nilai Kontrak</label>
                                    <input type="text" class="form-control" id="nilai_kontrak" name="nilai_kontrak">
                                </div>

                                <div class="form-group">
                                    <label for="luaran">Luaran</label>
                                    <input type="text" class="form-control" id="luaran" name="luaran">
                                </div>

                                <div class="form-group">
                                    <label for="document">Upload Dokumen</label>
                                    <input type="file" class="form-control" id="document" name="document" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Simpan</button>
            </form>
        </div>
    </div>
</div>

    <script>
        document.getElementById('add-pegiat').addEventListener('click', function() {
            const formContainer = document.getElementById('penggiat-container');
            const kodeKerjasama = document.getElementById('kode_kerjasama').value; // Ambil kode kerjasama dari form

            // Hitung jumlah card yang ada
            const newIndex = formContainer.children.length + 1;

            // Create a new card for Penggiat
            const newCard = document.createElement('div');
            newCard.className = 'card mt-3';
            
            // Create card header
            const cardHeader = document.createElement('div');
            cardHeader.className = 'card-header';
            cardHeader.innerHTML = `<h5>PENGGIAT KERJA SAMA - Pihak ${newIndex}</h5>
                <button class="btn btn-danger btn-sm float-right" onclick="removeCard(this)">
                    <i class="material-icons">remove_circle</i>
                </button>`;
            
            // Create card body with input fields
            const cardBody = document.createElement('div');
            cardBody.className = 'card-body';

            const fields = `
                <input type="hidden" name="kode_kerjasama[]" value="${kodeKerjasama}"> <!-- Hidden kode kerjasama -->
                <div class="form-group">
                    <label for="nm_instansi_${newIndex}">Nama Instansi</label>
                    <input type="text" class="form-control" id="nm_instansi_${newIndex}" name="nm_instansi[]">
                </div>
                <div class="form-group">
                    <label for="alamat_pegiat_${newIndex}">Alamat</label>
                    <input type="text" class="form-control" id="alamat_pegiat_${newIndex}" name="alamat_pegiat[]">
                </div>
                <div class="form-group">
                    <label for="nama_penandatangan_${newIndex}">Nama Penandatangan</label>
                    <input type="text" class="form-control" id="nama_penandatangan_${newIndex}" name="nama_penandatangan[]">
                </div>
                <div class="form-group">
                    <label for="jabatan_pt_${newIndex}">Jabatan Penandatangan</label>
                    <input type="text" class="form-control" id="jabatan_pt_${newIndex}" name="jabatan_pt[]">
                </div>
                <div class="form-group">
                    <label for="nm_penanggungjawab_${newIndex}">Nama Penanggung Jawab</label>
                    <input type="text" class="form-control" id="nm_penanggungjawab_${newIndex}" name="nm_penanggungjawab[]">
                </div>
                <div class="form-group">
                    <label for="jabatan_pj_${newIndex}">Jabatan Penanggung Jawab</label>
                    <input type="text" class="form-control" id="jabatan_pj_${newIndex}" name="jabatan_pj[]">
                </div>
            `;

            cardBody.innerHTML = fields;

            // Append header and body to new card
            newCard.appendChild(cardHeader);
            newCard.appendChild(cardBody);
            formContainer.appendChild(newCard);
        });

        function removeCard(button) {
            const card = button.closest('.card'); // Find the closest card
            card.remove(); // Remove the card from the DOM
        }

    </script>

<?= $this->endSection(); ?>
