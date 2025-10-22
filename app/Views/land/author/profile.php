<?php 
$active_menu = 'blog';
echo view('land/templates/navbars', ['title' => $title, 'meta_description' => $meta_description, 'active_menu' => $active_menu]); 
?>

<!-- Author Header -->
<section class="pk-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-auto">
                <?php if (!empty($author['foto'])): ?>
                <img src="<?= base_url('uploads/foto_anggota/' . $author['foto']) ?>" 
                     alt="<?= esc($author['nama_lengkap']) ?>" 
                     class="rounded-circle shadow-lg"
                     style="width: 120px; height: 120px; object-fit: cover; border: 5px solid white;">
                <?php else: ?>
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-lg" 
                     style="width: 120px; height: 120px; font-size: 3rem; font-weight: 700; border: 5px solid white;">
                    <?= strtoupper(substr($author['nama_lengkap'] ?? 'A', 0, 1)) ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="col">
                <h1><i class="bi bi-person-circle me-2"></i><?= esc($author['nama_lengkap']) ?></h1>
                <p class="mb-2">
                    <i class="bi bi-award me-1"></i>Anggota GMKI UNIKA SU
                </p>
                <?php if (!empty($author['nama_prodi'])): ?>
                <p class="mb-2">
                    <i class="bi bi-book me-1"></i><?= esc($author['nama_prodi']) ?>
                    <?php if (!empty($author['nama_fakultas'])): ?>
                    - <?= esc($author['nama_fakultas']) ?>
                    <?php endif; ?>
                </p>
                <?php endif; ?>
                
                <!-- Author Stats -->
                <div class="d-flex gap-4 mt-3">
                    <div>
                        <h4 class="mb-0"><?= $total_posts ?></h4>
                        <small class="text-muted">Karya</small>
                    </div>
                    <div>
                        <h4 class="mb-0"><?= number_format($total_views) ?></h4>
                        <small class="text-muted">Total Views</small>
                    </div>
                    <?php if (!empty($posts_by_category)): ?>
                    <div>
                        <h4 class="mb-0"><?= count($posts_by_category) ?></h4>
                        <small class="text-muted">Kategori</small>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Author Posts -->
<main class="container pb-5">
    <?php if (!empty($posts)): ?>
    <!-- Category Filter -->
    <?php if (!empty($posts_by_category)): ?>
    <div class="mb-4">
        <h5 class="mb-3">Filter Kategori:</h5>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-sm btn-outline-secondary active" data-filter="all">
                Semua (<?= $total_posts ?>)
            </button>
            <?php foreach ($posts_by_category as $kategori => $count): ?>
            <button class="btn btn-sm btn-outline-secondary" data-filter="<?= $kategori ?>">
                <?= ucfirst($kategori) ?> (<?= $count ?>)
            </button>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Posts Grid -->
    <div class="row g-4">
        <?php foreach ($posts as $post): ?>
        <div class="col-lg-4 col-md-6" data-category="<?= esc($post['kategori']) ?>">
            <div class="pk-post-card">
                <span class="pk-category-badge pk-badge-<?= esc($post['kategori']) ?>">
                    <?= ucfirst(esc($post['kategori'])) ?>
                </span>
                <h5 class="pk-post-title"><?= esc($post['judul']) ?></h5>
                
                <p class="pk-post-meta">
                    <i class="bi bi-calendar3"></i> <?= date('d M Y', strtotime($post['published_at'])) ?>
                    <i class="bi bi-eye ms-3"></i> <?= number_format($post['view_count'] ?? 0) ?>
                </p>
                
                <p class="pk-post-excerpt">
                    <?= esc(substr(strip_tags($post['excerpt'] ?? $post['konten']), 0, 120)) ?>...
                </p>
                
                <a href="<?= base_url('blog/' . esc($post['slug'])) ?>" class="btn btn-primary btn-sm">
                    Baca <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php else: ?>
    <div class="pk-empty-state">
        <i class="bi bi-inbox"></i>
        <p class="lead">Belum ada karya yang dipublikasikan</p>
        <p class="text-muted">Penulis ini sedang menyiapkan karya terbaiknya untuk Anda.</p>
        <a href="<?= base_url('blog') ?>" class="btn btn-primary">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Blog
        </a>
    </div>
    <?php endif; ?>
</main>

<script>
// Category filter functionality
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('[data-filter]');
    const postCards = document.querySelectorAll('[data-category]');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.dataset.filter;
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Filter posts
            postCards.forEach(card => {
                if (filter === 'all' || card.dataset.category === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>

<?php echo view('land/templates/footers'); ?>
