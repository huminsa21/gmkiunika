<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        .editor-toolbar { background: #f8f9fa; padding: 10px; border: 1px solid #ddd; border-bottom: none; }
        .editor-content { min-height: 300px; border: 1px solid #ddd; padding: 15px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="<?= base_url() ?>" class="navbar-brand">PortalKreatif</a>
            <div class="navbar-nav">
                <a href="<?= base_url() ?>">Beranda</a>
                <a href="<?= base_url('anggota/posts') ?>">Postingan Saya</a>
                <a href="<?= base_url('anggota/posts/create') ?>" class="active">Tulis Baru</a>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h1 class="mb-4">Tulis Post Baru</h1>

                <!-- Validation Errors -->
                <?php if (isset($errors) && !empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <form action="<?= base_url('anggota/posts/save') ?>" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Judul -->
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Post</label>
                                <input type="text" class="form-control" id="judul" name="judul" 
                                       value="<?= old('judul') ?>" required>
                            </div>

                            <!-- Konten -->
                            <div class="mb-3">
                                <label for="konten" class="form-label">Konten</label>
                                <div class="editor-toolbar">
                                    <small class="text-muted">Gunakan HTML atau teks biasa</small>
                                </div>
                                <textarea class="form-control editor-content" id="konten" name="konten" 
                                          rows="15" required><?= old('konten') ?></textarea>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <!-- Sidebar Settings -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Pengaturan</h5>
                                </div>
                                <div class="card-body">
                                    <!-- Kategori -->
                                    <div class="mb-3">
                                        <label for="kategori" class="form-label">Kategori</label>
                                        <select class="form-select" id="kategori" name="kategori" required>
                                            <option value="">Pilih Kategori</option>
                                            <option value="puisi" <?= old('kategori') == 'puisi' ? 'selected' : '' ?>>Puisi</option>
                                            <option value="cerpen" <?= old('kategori') == 'cerpen' ? 'selected' : '' ?>>Cerpen</option>
                                            <option value="renungan" <?= old('kategori') == 'renungan' ? 'selected' : '' ?>>Renungan</option>
                                            <option value="artikel" <?= old('kategori') == 'artikel' ? 'selected' : '' ?>>Artikel</option>
                                            <option value="berita" <?= old('kategori') == 'berita' ? 'selected' : '' ?>>Berita</option>
                                        </select>
                                    </div>

                                    <!-- Status -->
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="draft" <?= old('status') == 'draft' ? 'selected' : '' ?>>Draft</option>
                                            <option value="published" <?= old('status') == 'published' ? 'selected' : '' ?>>Published</option>
                                        </select>
                                    </div>

                                    <!-- Featured Image -->
                                    <div class="mb-3">
                                        <label for="featured_image" class="form-label">Featured Image</label>
                                        <input type="file" class="form-control" id="featured_image" name="featured_image" accept="image/*">
                                    </div>

                                    <!-- Excerpt -->
                                    <div class="mb-3">
                                        <label for="excerpt" class="form-label">Excerpt (Opsional)</label>
                                        <textarea class="form-control" id="excerpt" name="excerpt" 
                                                  rows="3" placeholder="Ringkasan singkat..."><?= old('excerpt') ?></textarea>
                                        <div class="form-text">Biarkan kosong untuk generate otomatis dari konten.</div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary w-100">Simpan Post</button>
                                    <a href="<?= base_url('anggota/posts') ?>" class="btn btn-outline-secondary w-100 mt-2">
                                        Batal
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        // Simple excerpt generator
        document.getElementById('konten').addEventListener('blur', function() {
            const excerptField = document.getElementById('excerpt');
            if (!excerptField.value) {
                const content = this.value.substring(0, 150);
                excerptField.value = content + (content.length >= 150 ? '...' : '');
            }
        });
    </script>
</body>
</html>