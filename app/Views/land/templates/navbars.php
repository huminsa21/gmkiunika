<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Portal Kreatif GMKI UNIKA SU') ?></title>
    <meta name="description" content="<?= esc($meta_description ?? 'Platform berbagi karya kreatif') ?>">
    
    <?php if (isset($post)): ?>
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?= esc($post['judul']) ?>">
    <meta property="og:description" content="<?= esc($meta_description) ?>">
    <meta property="og:type" content="article">
    <?php endif; ?>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('public/assets/css/portal-kreatif.css') ?>">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark pk-navbar">
        <div class="container">
            <a href="<?= base_url() ?>" class="navbar-brand">
                <i class="bi bi-book-half me-2"></i>Portal Kreatif GMKI UNIKA ST
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_menu ?? '') == 'home' ? 'active' : '' ?>" href="<?= base_url() ?>">
                            <i class="bi bi-house-door me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_menu ?? '') == 'blog' ? 'active' : '' ?>" href="<?= base_url('blog') ?>">
                            <i class="bi bi-journal-text me-1"></i>Blog
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_menu ?? '') == 'tentang' ? 'active' : '' ?>" href="<?= base_url('tentang') ?>">
                            <i class="bi bi-info-circle me-1"></i>Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_menu ?? '') == 'kontak' ? 'active' : '' ?>" href="<?= base_url('kontak') ?>">
                            <i class="bi bi-envelope me-1"></i>Kontak
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-login" href="<?= base_url('auth') ?>">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
