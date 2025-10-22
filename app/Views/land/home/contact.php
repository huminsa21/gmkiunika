<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Portal Kreatif GMKI UNIKA SU</title>
    <style>
        .pk-header {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 3rem;
        }
        .contact-card {
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .contact-card:hover {
            transform: translateY(-5px);
        }
        .contact-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <?php 
    $active_menu = 'kontak';
    echo view('land/templates/navbars', ['title' => $title, 'meta_description' => $meta_description, 'active_menu' => $active_menu]); 
    ?>

    <!-- Contact Header -->
    <section class="pk-header">
        <div class="container text-center">
            <h1><i class="bi bi-envelope me-2"></i>Hubungi Kami</h1>
            <p class="lead">Punya pertanyaan atau ingin berkolaborasi? Mari terhubung!</p>
        </div>
    </section>

    <main class="container pb-5">
        <div class="row g-4">
            <!-- Contact Info -->
            <div class="col-lg-4">
                <h2 class="mb-4"><i class="bi bi-info-circle me-2"></i>Informasi Kontak</h2>
                
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                             style="width: 60px; height: 60px;">
                            <i class="bi bi-geo-alt-fill text-primary fs-3"></i>
                        </div>
                        <h5 class="mb-2">Alamat</h5>
                        <p class="text-muted mb-0 small">
                            GMKI UNIKA Santo Thomas<br>
                            Universitas Katolik Santo Thomas<br>
                            Jl. Setia Budi No. 479-F, Medan
                        </p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body text-center p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                             style="width: 60px; height: 60px;">
                            <i class="bi bi-envelope-fill text-success fs-3"></i>
                        </div>
                        <h5 class="mb-2">Email</h5>
                        <p class="text-muted mb-0 small">
                            gmki.unika@example.com<br>
                            portal.kreatif@example.com
                        </p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body text-center p-4">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                             style="width: 60px; height: 60px;">
                            <i class="bi bi-telephone-fill text-warning fs-3"></i>
                        </div>
                        <h5 class="mb-2">Telepon</h5>
                        <p class="text-muted mb-0 small">
                            +62 812-3456-7890<br>
                            +62 823-4567-8901
                        </p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                             style="width: 60px; height: 60px;">
                            <i class="bi bi-clock-fill text-info fs-3"></i>
                        </div>
                        <h5 class="mb-2">Jam Operasional</h5>
                        <p class="text-muted mb-0 small">
                            Senin - Jumat: 08.00 - 16.00<br>
                            Sabtu: 08.00 - 12.00
                        </p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-chat-dots me-2"></i>Kirim Pesan</h4>
                    </div>
                    <div class="card-body p-4">
                        <form id="contactForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="name" required placeholder="Masukkan nama lengkap">
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" required placeholder="nama@email.com">
                                </div>
                                <div class="col-12">
                                    <label for="subject" class="form-label">Subjek</label>
                                    <input type="text" class="form-control" id="subject" required placeholder="Subjek pesan">
                                </div>
                                <div class="col-12">
                                    <label for="category" class="form-label">Kategori Pesan</label>
                                    <select class="form-select" id="category">
                                        <option value="">Pilih Kategori</option>
                                        <option value="general">Pertanyaan Umum</option>
                                        <option value="technical">Masalah Teknis</option>
                                        <option value="collaboration">Kolaborasi</option>
                                        <option value="suggestion">Saran & Kritik</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Pesan</label>
                                    <textarea class="form-control" id="message" rows="6" required placeholder="Tulis pesan Anda di sini..."></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-send me-2"></i>Kirim Pesan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body p-4 text-center">
                        <h5 class="mb-3"><i class="bi bi-share me-2"></i>Ikuti Kami di Media Sosial</h5>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <a href="#" class="btn btn-outline-primary">
                                <i class="bi bi-facebook"></i> Facebook
                            </a>
                            <a href="#" class="btn btn-outline-info">
                                <i class="bi bi-twitter"></i> Twitter
                            </a>
                            <a href="#" class="btn btn-outline-danger">
                                <i class="bi bi-instagram"></i> Instagram
                            </a>
                            <a href="#" class="btn btn-outline-success">
                                <i class="bi bi-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Location Map Section -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Lokasi Kami</h4>
            </div>
            <div class="card-body p-0">
                <div class="ratio ratio-21x9" style="min-height: 450px;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3981.9669682524286!2d98.66283631475754!3d3.599498997373!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30312fddfe1b00d1%3A0x9c6f1b2a6e8f0b1a!2sUniversitas%20Katolik%20Santo%20Thomas!5e0!3m2!1sid!2sid!4v1234567890123!5m2!1sid!2sid"
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
            <div class="card-footer bg-light">
                <div class="row text-center">
                    <div class="col-md-4 mb-2">
                        <i class="bi bi-building fs-4 text-primary"></i>
                        <p class="mb-0 mt-2"><strong>GMKI UNIKA Santo Thomas</strong></p>
                        <small class="text-muted">Universitas Katolik Santo Thomas</small>
                    </div>
                    <div class="col-md-4 mb-2">
                        <i class="bi bi-geo-alt-fill fs-4 text-success"></i>
                        <p class="mb-0 mt-2"><strong>Tanjung Sari, Medan</strong></p>
                        <small class="text-muted">Sumatera Utara 20132</small>
                    </div>
                    <div class="col-md-4 mb-2">
                        <i class="bi bi-compass fs-4 text-warning"></i>
                        <p class="mb-0 mt-2">
                            <a href="https://www.google.com/maps/dir//Universitas+Katolik+Santo+Thomas+Medan" 
                               target="_blank" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-arrow-right me-1"></i>Petunjuk Arah
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Simple form handling
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show success message
            const name = document.getElementById('name').value;
            
            Swal.fire({
                icon: 'success',
                title: 'Terima Kasih!',
                text: `Pesan Anda telah dikirim, ${name}. Kami akan membalas dalam 1x24 jam.`,
                confirmButtonText: 'OK'
            }).then(() => {
                this.reset();
            });
        });
    </script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php echo view('land/templates/footers'); ?>
</body>
</html>