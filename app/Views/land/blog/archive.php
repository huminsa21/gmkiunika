<!-- land/blog/archive.php - Tambahkan author info -->

<?php 
$active_menu = 'blog';
echo view('land/templates/navbars', ['title' => $title ?? 'Arsip Blog', 'meta_description' => $meta_description ?? '', 'active_menu' => $active_menu]); 
?>

    <?php if ($has_posts): ?>
    <div class="container py-4">
        <div class="row">
            <?php foreach ($posts as $post): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <span class="badge bg-secondary mb-2"><?= ucfirst($post['kategori']) ?></span>
                        <h5 class="card-title"><?= $post['judul'] ?></h5>
                        <p class="card-text"><?= $post['excerpt'] ?? substr(strip_tags($post['konten']), 0, 100) ?>...</p>
                    </div>
                    <div class="card-footer bg-transparent">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-user"></i> <?= $post['penulis_nama'] ?? 'Penulis' ?>
                            </small>
                            <a href="<?= base_url('blog/' . $post['slug']) ?>" class="btn btn-sm btn-primary">
                                Baca
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

<?php echo view('land/templates/footers'); ?>