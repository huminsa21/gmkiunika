<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Portal Kreatif GMKI UNIKA SU') ?></title>
    <meta name="description" content="<?= esc($meta_description ?? 'Wadah berkarya dan berbagi inspirasi') ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Custom CSS - ALL STYLES NOW HERE -->
    <link rel="stylesheet" href="<?= base_url('public/assets/css/portal-kreatif.css') ?>">
</head>
<body>
    <!-- Navigation -->
<?php 
$active_menu = 'home';
echo view('land/templates/navbars', ['title' => $title ?? 'Portal Kreatif GMKI UNIKA SU', 'meta_description' => $meta_description ?? 'Wadah berkarya dan berbagi inspirasi', 'active_menu' => $active_menu]); 
?>

    <!-- Hero Section -->
    <section class="pk-hero">
        <div class="container pk-hero-content">
            <h1><i class="bi bi-stars me-2"></i>Selamat Datang di Portal Kreatif GMKI UNIKA ST</h1>
            <p class="mt-3">Wadah berkarya dan berbagi inspirasi melalui puisi, cerpen, renungan dan artikel</p>
        </div>
    </section>

    <main class="container">
        <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
            <strong>Error:</strong> <?= esc($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Statistics Section -->
        <?php if (!empty($stats) && isset($stats['total']) && $stats['total'] > 0): ?>
        <section class="pk-section">
            <div class="row g-3">
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="pk-stats-box">
                        <h3><?= $stats['puisi'] ?? 0 ?></h3>
                        <p>Puisi</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="pk-stats-box">
                        <h3><?= $stats['cerpen'] ?? 0 ?></h3>
                        <p>Cerpen</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="pk-stats-box">
                        <h3><?= $stats['renungan'] ?? 0 ?></h3>
                        <p>Renungan</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="pk-stats-box">
                        <h3><?= $stats['artikel'] ?? 0 ?></h3>
                        <p>Artikel</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="pk-stats-box">
                        <h3><?= $stats['berita'] ?? 0 ?></h3>
                        <p>Berita</p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="pk-stats-box">
                        <h3><?= $stats['total'] ?? 0 ?></h3>
                        <p>Total Karya</p>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- Featured Posts -->
        <?php if (isset($has_posts) && $has_posts && !empty($featured_posts)): ?>
        <section class="pk-section">
            <h2 class="pk-section-title">
                <i class="bi bi-star-fill me-2"></i>Karya Unggulan
            </h2>
            <div class="row g-4">
                <?php foreach ($featured_posts as $post): ?>
                <div class="col-md-4">
                    <div class="pk-post-card">
                        <span class="pk-category-badge pk-badge-<?= esc($post['kategori']) ?>">
                            <?= ucfirst(esc($post['kategori'])) ?>
                        </span>
                        <h5 class="pk-post-title"><?= esc($post['judul']) ?></h5>
                        <p class="pk-post-meta">
                            <i class="bi bi-person"></i><?= esc($post['penulis_nama'] ?? 'Anggota GMKI') ?>
                            <i class="bi bi-eye ms-3"></i><?= number_format($post['view_count'] ?? 0) ?>
                        </p>
                        <p class="pk-post-excerpt">
                            <?= esc(substr(strip_tags($post['excerpt'] ?? $post['konten']), 0, 100)) ?>...
                        </p>
                        <a href="<?= base_url('blog/' . esc($post['slug'])) ?>" class="btn btn-primary btn-sm">
                            <i class="bi bi-book-open me-1"></i>Baca Selengkapnya
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Recent Posts -->
        <section class="pk-section">
            <h2 class="pk-section-title">
                <i class="bi bi-clock-history me-2"></i>Konten Terbaru
            </h2>
            
            <?php if (isset($has_posts) && $has_posts && !empty($recent_posts)): ?>
            <div class="row g-4">
                <?php foreach ($recent_posts as $post): ?>
                <div class="col-lg-6">
                    <div class="pk-post-card">
                        <span class="pk-category-badge pk-badge-<?= esc($post['kategori']) ?>">
                            <?= ucfirst(esc($post['kategori'])) ?>
                        </span>
                        <h5 class="pk-post-title"><?= esc($post['judul']) ?></h5>
                        
                        <!-- Author Info with Avatar -->
                        <div class="d-flex align-items-center mb-2">
                            <?php if (!empty($post['penulis_foto'])): ?>
                            <img src="<?= base_url('uploads/foto_anggota/' . $post['penulis_foto']) ?>" 
                                 alt="<?= esc($post['penulis_nama']) ?>" 
                                 class="rounded-circle me-2"
                                 style="width: 24px; height: 24px; object-fit: cover;">
                            <?php else: ?>
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" 
                                 style="width: 24px; height: 24px; font-size: 0.7rem;">
                                <?= strtoupper(substr($post['penulis_nama'] ?? 'A', 0, 1)) ?>
                            </div>
                            <?php endif; ?>
                            <p class="pk-post-meta mb-0">
                                <strong><?= esc($post['penulis_nama'] ?? 'Anggota GMKI') ?></strong>
                                <i class="bi bi-calendar3 ms-3"></i><?= date('d M Y', strtotime($post['published_at'])) ?>
                            </p>
                        </div>
                        
                        <p class="pk-post-excerpt">
                            <?= esc(substr(strip_tags($post['excerpt'] ?? $post['konten']), 0, 130)) ?>...
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <small class="text-muted">
                                <i class="bi bi-eye"></i> <?= number_format($post['view_count'] ?? 0) ?> views
                            </small>
                            <a href="<?= base_url('blog/' . esc($post['slug'])) ?>" class="btn btn-outline-primary btn-sm">
                                Baca <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-5">
                <a href="<?= base_url('blog') ?>" class="btn btn-primary btn-lg">
                    <i class="bi bi-collection me-2"></i>Lihat Semua Karya
                </a>
            </div>
            <?php else: ?>
            <div class="pk-empty-state">
                <i class="bi bi-inbox"></i>
                <p class="lead">Belum ada konten tersedia</p>
                <p class="text-muted">Jadilah yang pertama untuk berbagi karya!</p>
                <a href="<?= base_url('auth') ?>" class="btn btn-primary mt-3">
                    <i class="bi bi-plus-circle me-2"></i>Mulai Menulis
                </a>
            </div>
            <?php endif; ?>
        </section>
    </main>

<?php echo view('land/templates/footers'); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>