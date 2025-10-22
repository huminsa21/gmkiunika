<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>

<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-6"><span class="text-muted fw-light">Kerjasama /</span> Edit Data Kerjasama</h4>

    <div class="card">
        <div class="card-header">
            <h5>Form Edit Kerjasama</h5>
        </div>
        <div class="card-body">
        <form action="/repositori/update_moa/<?= $moa['id_kerjasama']; ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field(); ?>
                
                <div class="form-group">
                    <label for="kode_kerjasama">Kode Kerjasama</label>
                    <input type="text" class="form-control" id="kode_kerjasama" name="kode_kerjasama" value="<?= $moa['kode_kerjasama']; ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="no_dokumen">Nomor Dokumen</label>
                    <input type="text" class="form-control" id="no_dokumen" name="no_dokumen" value="<?= $moa['no_dokumen']; ?>">
                </div>

                <div class="form-group">
                    <label for="status">Status Kerjasama</label>
                    <select name="status" class="form-control">
                        <?php foreach ($status as $row): ?>
                            <option value="<?= $row['nm_status']; ?>" <?= ($moa['status'] == $row['nm_status']) ? 'selected' : ''; ?>>
                                <?= $row['nm_status']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="judul_kerjasama">Judul Kerjasama</label>
                    <input type="text" class="form-control" id="judul_kerjasama" name="judul_kerjasama" value="<?= $moa['judul_kerjasama']; ?>">
                </div>

                <div class="form-group">
                    <label for="deskripsi_kerjasama">Deskripsi Kerjasama</label>
                    <div id="full-editor">
                        <?= $moa['deskripsi_kerjasama']; ?>
                    </div>
                </div>
                <input type="hidden" name="deskripsi_kerjasama" id="deskripsi_kerjasama" required>

                <div class="form-group">
                    <label for="tanggal_awal">Tanggal Awal</label>
                    <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal" value="<?= $moa['tgl_mulai']; ?>">
                </div>

                <div class="form-group">
                    <label for="tanggal_akhir">Tanggal Akhir</label>
                    <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" value="<?= $moa['tgl_akhir']; ?>">
                </div> 

                <div class="row">
                    <div class="col-md-6">
                        <div class="card mt-3">
                            <div class="card-header">
                                <h5>PENGGIAT KERJA SAMA</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="nm_instansi">Nama Instansi</label>
                                    <input type="text" class="form-control" id="nm_instansi" name="nm_instansi" value="<?= $moa['nm_institusi']; ?>">
                                </div>

                                <div class="form-group">
                                    <label for="alamat_pegiat">Alamat</label>
                                    <input type="text" class="form-control" id="alamat_pegiat" name="alamat_pegiat" value="<?= isset($moa['alamat_pegiat']) ? $moa['alamat_pegiat'] : ''; ?>">
                                </div>

                                <div class="form-group">
                                    <label for="nm_penandatangan">Nama Penandatangan</label>
                                    <input type="text" class="form-control" id="nm_penandatangan" name="nm_penandatangan" value="<?= isset ($moa['nm_penandatangan']) ? $moa['nm_penandatangan'] : ''; ?>">
                                </div>

                                <div class="form-group">
                                    <label for="jabatan_pt">Jabatan Penandatangan</label>
                                    <input type="text" class="form-control" id="jabatan_pt" name="jabatan_pt" value="<?= isset($moa['jabatan_pt']) ? $moa['jabatan_pt'] : ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="nm_penanggungjawab">Nama Penanggung Jawab</label>
                                    <input type="text" class="form-control" id="nm_penanggungjawab" name="nm_penanggungjawab" value="<?= isset ($moa['nm_penanggungjawab']) ? $moa(['nm_penanggungjawab']) : ''; ?>">
                                </div>

                                <div class="form-group">
                                    <label for="jabatan_pj">Jabatan Penanggung Jawab</label>
                                    <input type="text" class="form-control" id="jabatan_pj" name="jabatan_pj" value="<?= isset ($moa['jabatan_pj']) ? $moa(['jabatan_pj']) : ''; ?>">
                                </div>
                            </div>
                        </div>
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
                                            <option value="<?= $row['kd_kegiatan']; ?>" <?= (isset($moa['kd_kegiatan']) && $moa['kd_kegiatan'] == $row['kd_kegiatan']) ? 'selected' : ''; ?>>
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
                                            <option value="<?= $row['nm_sasaran']; ?>" <?= (isset($moa['sasaran']) && $moa['sasaran'] == $row['nm_sasaran']) ? 'selected' : ''; ?>>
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
                                            <option value="<?= $row['nm_indikatorkerja']; ?>" <?= (isset($moa['indikator_kinerja']) && $moa['indikator_kinerja'] == $row['nm_indikatorkerja']) ? 'selected' : ''; ?>>
                                                <?= $row['nm_indikatorkerja']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="nilai_kontrak">Nilai Kontrak</label>
                                    <input type="text" class="form-control" id="nilai_kontrak" name="nilai_kontrak" value="<?= (isset($moa['nilai_kontrak']) && $moa['nilai_kontrak'] == $row['nilai_kontrak']) ?'selected' :''; ?>">
                                </div>

                                <div class="form-group">
                                    <label for="luaran">Luaran</label>
                                    <input type="text" class="form-control" id="luaran" name="luaran" value="<?= (isset($moa['luaran']) && $moa['luaran'] == $row['luaran']) ?'selected' :''; ?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="document">Upload Dokumen</label>
                                    <input type="file" class="form-control" id="document" name="document">
                                    <input type="hidden" name="existing_filename" value="<?= $moa['filename']; ?>">
                                    <input type="hidden" name="existing_file_path" value="<?= $moa['file_path']; ?>">
                                    <small>File saat ini: <?= $moa['filename']; ?></small>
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
    function showAdditionalFields() {
        var selectElement = document.getElementById('bentuk_kegiatan');
        var additionalFields = document.getElementById('additionalFields');

        // Tampilkan atau sembunyikan field tambahan berdasarkan pilihan
        if (selectElement.value) {
            additionalFields.style.display = 'block'; // Tampilkan field tambahan
        } else {
            additionalFields.style.display = 'none'; // Sembunyikan field tambahan
        }
    }

    // Script untuk memindahkan data dari editor ke input hidden saat form disubmit
    document.querySelector('form').addEventListener('submit', function() {
        var editorContent = document.getElementById('full-editor').innerHTML;
        document.getElementById('deskripsi_kerjasama').value = editorContent;
    });
</script>

<?= $this->endSection(); ?>
