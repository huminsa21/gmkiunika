<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Portal Kreatif GMKI UNIKA SU</title>
    <link rel="stylesheet" href="<?= base_url('path/to/your/portal-kreatif.css') ?>">
    <style>
        .pk-header { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 0;
            margin-bottom: 3rem;
        }
        .feature-icon {
            width: 60px;
            height: 60px;
            background: #f8f9fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }
        .team-member {
            text-align: center;
            padding: 2rem 1rem;
        }
        .team-member img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 1rem;
            border: 4px solid #f8f9fa;
        }
    </style>
</head>
<body>
    <?php 
    $active_menu = 'tentang';
    echo view('land/templates/navbars', ['title' => $title, 'meta_description' => $meta_description, 'active_menu' => $active_menu]); 
    ?>

    <!-- About Header -->
    <section class="pk-header">
        <div class="container text-center">
            <h1><i class="bi bi-info-circle me-2"></i>Tentang Portal Kreatif</h1>
            <p class="lead">Wadah berkarya dan berbagi inspirasi untuk anggota GMKI UNIKA SU</p>
        </div>
    </section>

    <main class="container pb-5">
        <!-- Visi Misi -->
        <section class="row align-items-center mb-5">
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px;">
                                <i class="bi bi-eye fs-4"></i>
                            </div>
                            <h2 class="ms-3 mb-0">Visi Kami</h2>
                        </div>
                        <p class="lead mb-0">
                            Menjadi platform digital yang mempersatukan kreativitas dan inspirasi 
                            dalam komunitas GMKI UNIKA SU melalui karya tulis yang bermakna.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px;">
                                <i class="bi bi-target fs-4"></i>
                            </div>
                            <h2 class="ms-3 mb-0">Misi Kami</h2>
                        </div>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Memberikan wadah ekspresi bagi seluruh anggota</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Mendorong budaya menulis dan berbagi pengetahuan</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Membangun komunitas yang saling menginspirasi</li>
                            <li class="mb-0"><i class="bi bi-check-circle-fill text-success me-2"></i>Melestarikan nilai-nilai GMKI melalui karya tulis</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features -->
        <section class="mb-5">
            <h2 class="text-center mb-4"><i class="bi bi-stars me-2"></i>Apa yang Kami Tawarkan</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                                 style="width: 80px; height: 80px;">
                                <i class="bi bi-pencil-square text-primary fs-1"></i>
                            </div>
                            <h4 class="mb-3">Blog Personal</h4>
                            <p class="text-muted mb-0">Setiap anggota dapat memiliki blog pribadi untuk mengekspresikan kreativitas</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                                 style="width: 80px; height: 80px;">
                                <i class="bi bi-journal-richtext text-success fs-1"></i>
                            </div>
                            <h4 class="mb-3">Berbagai Kategori</h4>
                            <p class="text-muted mb-0">Puisi, cerpen, renungan, artikel, dan berita - semua ada tempatnya</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                                 style="width: 80px; height: 80px;">
                                <i class="bi bi-people-fill text-warning fs-1"></i>
                            </div>
                            <h4 class="mb-3">Komunitas</h4>
                            <p class="text-muted mb-0">Terhubung dengan anggota lain yang memiliki passion menulis</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section class="mb-5">
            <h2 class="text-center mb-4"><i class="bi bi-award-fill me-2"></i>Pengembang Platform</h2>
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                                 style="width: 120px; height: 120px;">
                                <span class="text-white fw-bold fs-1">GMKI</span>
                            </div>
                            <h5 class="mb-2">GMKI UNIKA SU</h5>
                            <p class="text-muted mb-3">Komunitas Mahasiswa Kristen</p>
                            <p class="mb-0">Pengembang dan pengelola platform Portal Kreatif untuk berbagi inspirasi</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Location Map Section -->
        <section class="mb-5">
            <h2 class="text-center mb-4"><i class="bi bi-geo-alt-fill me-2"></i>Lokasi Kami</h2>
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="row g-0">
                        <div class="col-lg-8">
                            <!-- Google Maps Embed - UNIKA Santo Thomas Medan -->
                            <div class="ratio ratio-16x9" style="min-height: 400px;">
                                <iframe 
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.9669682524286!2d98.66283631475754!3d3.599498997373!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30312fddfe1b00d1%3A0x9c6f1b2a6e8f0b1a!2sUniversitas%20Katolik%20Santo%20Thomas!5e0!3m2!1sid!2sid!4v1234567890123!5m2!1sid!2sid"
                                    style="border:0;" 
                                    allowfullscreen="" 
                                    loading="lazy" 
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="p-4 h-100 d-flex flex-column justify-content-center bg-light">
                                <h5 class="mb-3"><i class="bi bi-building me-2"></i>Alamat</h5>
                                <p class="mb-2">
                                    <strong>GMKI UNIKA Santo Thomas</strong>
                                </p>
                                <p class="mb-3 text-muted">
                                    <i class="bi bi-geo-alt me-2"></i>
                                    Universitas Katolik Santo Thomas<br>
                                    Jl. Setia Budi No. 479-F<br>
                                    Tanjung Sari, Medan<br>
                                    Sumatera Utara 20132
                                </p>
                                
                                <hr class="my-3">
                                
                                <h5 class="mb-3"><i class="bi bi-telephone me-2"></i>Kontak</h5>
                                <p class="mb-2">
                                    <i class="bi bi-envelope me-2"></i>
                                    <a href="mailto:gmki.unika@example.com" class="text-decoration-none">gmki.unika@example.com</a>
                                </p>
                                <p class="mb-3">
                                    <i class="bi bi-phone me-2"></i>
                                    <a href="tel:+6281234567890" class="text-decoration-none">+62 812-3456-7890</a>
                                </p>
                                
                                <a href="https://maps.google.com/?daddr=GMKI+UNIKA+Santo+Thomas,+Jl.+Setia+Budi+No.+479-F,+Tanjung+Sari,+Medan,+Sumatera+Utara+20132" 
                                target="_blank" 
                                class="btn btn-primary w-100 mt-3">
                                    <i class="bi bi-compass me-2"></i>Petunjuk Arah
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats -->
        <section class="card border-0 shadow-sm">
            <div class="card-body p-5">
                <h2 class="text-center mb-4"><i class="bi bi-graph-up-arrow me-2"></i>Statistik Platform</h2>
                <div class="row text-center">
                    <div class="col-6 col-md-3 mb-3">
                        <div class="text-primary fs-1 fw-bold mb-2">
                            <?= number_format($stats['total_anggota'] ?? 0) ?>+
                        </div>
                        <p class="text-muted mb-0"><i class="bi bi-people me-1"></i>Anggota Aktif</p>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="text-success fs-1 fw-bold mb-2">
                            <?= number_format($stats['total_posts'] ?? 0) ?>+
                        </div>
                        <p class="text-muted mb-0"><i class="bi bi-file-text me-1"></i>Karya Tulis</p>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="text-warning fs-1 fw-bold mb-2">
                            <?= number_format($stats['total_categories'] ?? 0) ?>
                        </div>
                        <p class="text-muted mb-0"><i class="bi bi-tags me-1"></i>Kategori Karya</p>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="text-info fs-1 fw-bold mb-2">
                            <?= number_format($stats['total_views'] ?? 0) ?>+
                        </div>
                        <p class="text-muted mb-0"><i class="bi bi-eye me-1"></i>Total Pembaca</p>
                    </div>
                </div>
                
                <!-- Detail by Category -->
                <?php if (!empty($stats['by_category'])): ?>
                <hr class="my-4">
                <h5 class="text-center mb-3">Distribusi Karya per Kategori</h5>
                <div class="row text-center">
                    <?php if (($stats['by_category']['puisi'] ?? 0) > 0): ?>
                    <div class="col-6 col-md-2 mb-3">
                        <div class="badge bg-primary bg-opacity-10 text-primary p-3 w-100">
                            <div class="fs-4 fw-bold"><?= $stats['by_category']['puisi'] ?></div>
                            <small>Puisi</small>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (($stats['by_category']['cerpen'] ?? 0) > 0): ?>
                    <div class="col-6 col-md-2 mb-3">
                        <div class="badge bg-success bg-opacity-10 text-success p-3 w-100">
                            <div class="fs-4 fw-bold"><?= $stats['by_category']['cerpen'] ?></div>
                            <small>Cerpen</small>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (($stats['by_category']['renungan'] ?? 0) > 0): ?>
                    <div class="col-6 col-md-2 mb-3">
                        <div class="badge bg-warning bg-opacity-10 text-warning p-3 w-100">
                            <div class="fs-4 fw-bold"><?= $stats['by_category']['renungan'] ?></div>
                            <small>Renungan</small>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (($stats['by_category']['artikel'] ?? 0) > 0): ?>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="badge bg-info bg-opacity-10 text-info p-3 w-100">
                            <div class="fs-4 fw-bold"><?= $stats['by_category']['artikel'] ?></div>
                            <small>Artikel</small>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (($stats['by_category']['berita'] ?? 0) > 0): ?>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="badge bg-danger bg-opacity-10 text-danger p-3 w-100">
                            <div class="fs-4 fw-bold"><?= $stats['by_category']['berita'] ?></div>
                            <small>Berita</small>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php echo view('land/templates/footers'); ?>
</body>
</html>