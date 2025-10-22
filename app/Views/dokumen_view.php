<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Dokumen</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Detail Dokumen</h2>

    <h5>No. Dokumen: <?= $dokumen['nomor_dokumen'] ?></h5>
    <h5>Judul: <?= $dokumen['judul_kerjasama'] ?></h5>
    <h5>Instansi: <?= !empty($penggiat[0]['nama_instansi']) ? $penggiat[0]['nama_instansi'] : 'Tidak ada instansi' ?></h5>
    <h5>Status: <?= $dokumen['status'] ?></h5>
    <h5>Masa Berlaku: <?= $dokumen['tanggal_awal'] ?> ~ <?= $dokumen['tanggal_akhir'] ?></h5>

    <h5>Mitra Kerjasama</h5>
    <ul>
        <?php foreach ($penggiat as $p): ?>
            <li><?= $p['nama_instansi'] ?> - <?= $p['alamat'] ?></li>
        <?php endforeach; ?>
    </ul>

    <h5>Kegiatan</h5>
    <ul>
        <?php foreach ($kegiatan as $k): ?>
            <li><?= $k['bentuk_kegiatan'] ?></li>
        <?php endforeach; ?>
    </ul>

    <a href="<?= base_url('kegiatan') ?>" class="btn btn-secondary">Kembali</a>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
