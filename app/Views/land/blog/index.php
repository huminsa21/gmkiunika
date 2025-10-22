<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <meta name="description" content="<?= esc($meta_description) ?>">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('public/assets/css/portal-kreatif.css') ?>">
</head>
<body>
<?php 
$active_menu = 'blog';
echo view('land/templates/navbars', ['title' => $title, 'meta_description' => $meta_description, 'active_menu' => $active_menu]); 
?>

    <!-- Header -->
    <section class="pk-header">
        <div class="container">
            <h1><i class="bi bi-journal-text me-2"></i>Semua Artikel</h1>
            <p>Kumpulan karya kreatif dari anggota GMKI UNIKA SU</p>
            <p class="mb-0"><strong><?= number_format($total_posts) ?></strong> artikel tersedia</p>
        </div>
    </section>

    <!-- Blog Grid -->
    <main class="container pb-5">
        <?php if (!empty($posts)): ?>
        <div class="row g-4">
            <?php foreach ($posts as $post): ?>
            <div class="col-lg-4 col-md-6">
                <div class="pk-post-card">
                    <span class="pk-category-badge pk-badge-<?= esc($post['kategori']) ?>">
                        <?= ucfirst(esc($post['kategori'])) ?>
                    </span>
                    <h5 class="pk-post-title"><?= esc($post['judul']) ?></h5>
                    
                    <!-- Author Info -->
                    <div class="d-flex align-items-center mb-2">
                        <?php if (!empty($post['penulis_foto'])): ?>
                        <img src="<?= base_url('uploads/foto_anggota/' . $post['penulis_foto']) ?>" 
                             alt="<?= esc($post['penulis_nama']) ?>" 
                             class="rounded-circle me-2"
                             style="width: 32px; height: 32px; object-fit: cover;">
                        <?php else: ?>
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" 
                             style="width: 32px; height: 32px; font-size: 0.9rem;">
                            <?= strtoupper(substr($post['penulis_nama'] ?? 'A', 0, 1)) ?>
                        </div>
                        <?php endif; ?>
                        <div>
                            <p class="mb-0 fw-bold" style="font-size: 0.85rem;">
                                <?= esc($post['penulis_nama'] ?? 'Anggota GMKI') ?>
                            </p>
                            <small class="text-muted">
                                <?= date('d M Y', strtotime($post['published_at'])) ?>
                            </small>
                        </div>
                    </div>
                    
                    <p class="pk-post-excerpt">
                        <?= esc(substr(strip_tags($post['excerpt'] ?? $post['konten']), 0, 120)) ?>...
                    </p>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <small class="text-muted">
                            <i class="bi bi-eye"></i> <?= number_format($post['view_count'] ?? 0) ?>
                        </small>
                        <a href="<?= base_url('blog/' . esc($post['slug'])) ?>" class="btn btn-primary btn-sm">
                            Baca <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <nav class="mt-5">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= $current_page == 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= base_url('blog?page=' . ($current_page - 1)) ?>">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
                
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= $current_page == $i ? 'active' : '' ?>">
                    <a class="page-link" href="<?= base_url('blog?page=' . $i) ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
                
                <li class="page-item <?= $current_page == $total_pages ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= base_url('blog?page=' . ($current_page + 1)) ?>">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
        
        <?php else: ?>
        <div class="pk-empty-state">
            <i class="bi bi-inbox"></i>
            <p class="lead">Belum ada artikel tersedia</p>
            <p class="text-muted">Jadilah yang pertama untuk berbagi karya!</p>
        </div>
        <?php endif; ?>
    </main>

<?php echo view('land/templates/footers'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
