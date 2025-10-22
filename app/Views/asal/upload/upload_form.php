<?= $this->extend('templates/doctype'); ?> 
 <!--Tempat Edit Content -->
 <?= $this->section('content'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload File</title>
</head>
<body>
   
    <?php if (session()->getFlashdata('message')): ?>
        <p style="color: green;"><?= session()->getFlashdata('message') ?></p>
    <?php elseif (session()->getFlashdata('error')): ?>
        <p style="color: red;"><?= session()->getFlashdata('error') ?></p>
    <?php endif; ?>

    <div class="row">
    <div class="col-xl">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Upload Dokumen</h5>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('message')): ?>
                    <p style="color: green;"><?= session()->getFlashdata('message') ?></p>
                <?php elseif (session()->getFlashdata('error')): ?>
                    <p style="color: red;"><?= session()->getFlashdata('error') ?></p>
                <?php endif; ?>

                <form action="/fileuploads/upload" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="document" class="form-label">Pilih File Dokumen:</label>
                        <input type="file" name="document" id="document" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
<!-- / Content -->
<?= $this->endSection(); ?>   

