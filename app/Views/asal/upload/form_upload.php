<?= $this->extend('templates/doctype'); ?> 
 <!--Tempat Edit Content -->
 <?= $this->section('content'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar File</title>
</head>
<body>
    <h1>Daftar File yang Diupload</h1>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama File</th>
            <th>Path</th>
            <th>Waktu Upload</th>
        </tr>
        <?php if (!empty($uploads)): ?>
            <?php foreach ($uploads as $index => $upload): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= $upload['filename'] ?></td>
                    <td><?= $upload['filepath'] ?></td>
                    <td><?= $upload['uploaded_at'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">Belum ada file yang diupload.</td> 
            </tr>
        <?php endif; ?>
    </table>

    <br>
    <a href=<?= base_url('fileuploads/index') ?>>Kembali ke Form Upload</a>
</body>
</html>
<!-- / Content -->
<?= $this->endSection(); ?>   