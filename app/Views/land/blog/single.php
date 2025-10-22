<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <meta name="description" content="<?= esc($meta_description) ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?= esc($post['judul']) ?>">
    <meta property="og:description" content="<?= esc($meta_description) ?>">
    <meta property="og:type" content="article">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- CORRECTED CSS PATH -->
    <link rel="stylesheet" href="<?= base_url('public/assets/css/portal-kreatif.css') ?>">
</head>
<body>
<?php 
$active_menu = 'blog';
echo view('land/templates/navbars', [
    'title' => $title, 
    'meta_description' => $meta_description, 
    'active_menu' => $active_menu,
    'post' => $post
]); 
?>

    <!-- Article Header -->
    <section class="article-header">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url() ?>">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('blog') ?>">Blog</a></li>
                    <li class="breadcrumb-item active"><?= esc($post['judul']) ?></li>
                </ol>
            </nav>
            
            <span class="pk-category-badge pk-badge-<?= esc($post['kategori']) ?>">
                <?= ucfirst(esc($post['kategori'])) ?>
            </span>
            
            <h1 class="article-title mt-3"><?= esc($post['judul']) ?></h1>
            
            <div class="article-meta">
                <i class="bi bi-person-circle"></i> <strong><?= esc($post['penulis_nama'] ?? 'Anggota GMKI') ?></strong>
                <i class="bi bi-calendar3 ms-3"></i> <?= date('d F Y', strtotime($post['published_at'])) ?>
                <i class="bi bi-eye ms-3"></i> <?= number_format($post['view_count'] ?? 0) ?> views
                <?php if ($post['kategori'] === 'cerpen'): ?>
                <i class="bi bi-clock ms-3"></i> <?= estimateReadingTime($post['konten']) ?> baca
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Article Content -->
    <main class="container pb-5">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <?php 
                // Detect content type for special formatting
                $isPuisi = (isset($post['kategori']) && $post['kategori'] === 'puisi');
                $isCerpen = (isset($post['kategori']) && $post['kategori'] === 'cerpen');
                
                if ($isPuisi) {
                    $contentClass = 'article-content poetry-content';
                } elseif ($isCerpen) {
                    $contentClass = 'article-content cerpen-content';
                } else {
                    $contentClass = 'article-content';
                }
                ?>
                
                <article class="<?= $contentClass ?>">
                    <?php if ($isPuisi): ?>
                        <?= formatPoetry($post['konten']) ?>
                    <?php elseif ($isCerpen): ?>
                        <?= formatCerpen($post['konten']) ?>
                    <?php else: ?>
                        <?= $post['konten'] ?>
                    <?php endif; ?>
                </article>

                <!-- Reading Mode Toggle (Optional for Cerpen) -->
                <?php if ($isCerpen): ?>
                <div class="reading-mode-toggle" onclick="toggleReadingMode()" title="Mode Baca Fokus">
                    <i class="bi bi-book"></i>
                </div>
                <?php endif; ?>

                <!-- Author Card -->
                <div class="author-card mt-4">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <?php if (!empty($post['penulis_foto'])): ?>
                            <img src="<?= base_url('uploads/foto_anggota/' . $post['penulis_foto']) ?>" 
                                 alt="<?= esc($post['penulis_nama']) ?>" 
                                 class="author-avatar"
                                 style="border: 3px solid #0066cc;">
                            <?php else: ?>
                            <div class="author-avatar bg-primary d-flex align-items-center justify-content-center text-white">
                                <span style="font-size: 2.5rem; font-weight: 700;">
                                    <?= strtoupper(substr($post['penulis_nama'] ?? 'A', 0, 1)) ?>
                                </span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="col">
                            <h5 class="mb-1"><?= esc($post['penulis_nama'] ?? 'Anggota GMKI') ?></h5>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-award me-1"></i>Anggota GMKI UNIKA SU
                            </p>
                            <?php if (!empty($post['nama_prodi'])): ?>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-book me-1"></i><?= esc($post['nama_prodi']) ?>
                                <?php if (!empty($post['nama_fakultas'])): ?>
                                - <?= esc($post['nama_fakultas']) ?>
                                <?php endif; ?>
                            </p>
                            <?php endif; ?>
                            
                            <?php 
                            $authorPostsCount = 1;
                            ?>
                            <div class="small text-muted mb-2">
                                <span class="me-3">
                                    <i class="bi bi-file-text"></i> <?= $authorPostsCount ?> Karya
                                </span>
                                <span>
                                    <i class="bi bi-eye"></i> <?= number_format($post['view_count'] ?? 0) ?> Views
                                </span>
                            </div>
                            
                            <a href="<?= base_url('author/' . $post['id_penulis']) ?>" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-book me-1"></i>Lihat Karya Lainnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Related Posts -->
                <?php if (!empty($related_posts)): ?>
                <div class="sidebar-section mb-4">
                    <h6 class="sidebar-title">
                        <i class="bi bi-bookmarks me-2"></i>Artikel Terkait
                    </h6>
                    
                    <div class="row g-3">
                        <?php foreach ($related_posts as $related): ?>
                        <div class="col-12">
                            <a href="<?= base_url('blog/' . esc($related['slug'])) ?>" class="text-decoration-none">
                                <div class="related-card">
                                    <div class="related-card-icon">
                                        <i class="bi bi-file-text"></i>
                                    </div>
                                    <div class="related-card-content">
                                        <h6 class="related-card-title"><?= esc($related['judul']) ?></h6>
                                        <div class="related-card-meta">
                                            <small>
                                                <i class="bi bi-person"></i> <?= esc($related['penulis_nama']) ?>
                                            </small>
                                            <small class="ms-2">
                                                <i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($related['published_at'])) ?>
                                            </small>
                                        </div>
                                    </div>
                                    <div class="related-card-arrow">
                                        <i class="bi bi-arrow-right"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Popular Posts -->
                <?php if (!empty($popular_posts)): ?>
                <div class="sidebar-section mb-4">
                    <h6 class="sidebar-title">
                        <i class="bi bi-fire me-2"></i>Artikel Populer
                    </h6>
                    
                    <div class="row g-3">
                        <?php foreach ($popular_posts as $index => $popular): ?>
                        <div class="col-12">
                            <a href="<?= base_url('blog/' . esc($popular['slug'])) ?>" class="text-decoration-none">
                                <div class="popular-card">
                                    <div class="popular-rank rank-<?= $index + 1 ?>">
                                        <?= $index + 1 ?>
                                    </div>
                                    <div class="popular-content">
                                        <h6 class="popular-title"><?= esc($popular['judul']) ?></h6>
                                        <div class="popular-stats">
                                            <span class="views-badge">
                                                <i class="bi bi-eye-fill"></i>
                                                <?= number_format($popular['view_count']) ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Back to Blog Button -->
                <div class="text-center mt-4">
                    <a href="<?= base_url('blog') ?>" class="btn btn-outline-primary w-100">
                        <i class="bi bi-arrow-left me-2"></i>Kembali ke Blog
                    </a>
                </div>
            </div>
        </div>
    </main>

    <?php if ($isCerpen): ?>
    <script>
    // Reading mode toggle for immersive cerpen reading
    function toggleReadingMode() {
        const article = document.querySelector('.cerpen-content');
        const sidebar = document.querySelector('.col-lg-4');
        const mainCol = document.querySelector('.col-lg-8');
        
        article.classList.toggle('reading-mode-active');
        
        if (article.classList.contains('reading-mode-active')) {
            mainCol.classList.remove('col-lg-8');
            mainCol.classList.add('col-lg-10', 'offset-lg-1');
            if (sidebar) sidebar.style.display = 'none';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            mainCol.classList.remove('col-lg-10', 'offset-lg-1');
            mainCol.classList.add('col-lg-8');
            if (sidebar) sidebar.style.display = 'block';
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const cerpenContent = document.querySelector('.cerpen-content');
        if (cerpenContent) {
            cerpenContent.style.scrollBehavior = 'smooth';
        }
    });
    </script>
    <?php endif; ?>

<?php echo view('land/templates/footers'); ?>
</body>
</html>