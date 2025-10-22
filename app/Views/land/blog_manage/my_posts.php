<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">Postingan Saya</h4>
                    <p class="text-muted mb-0">Kelola semua postingan Anda di portal kreatif.</p>
                </div>
                <button type="button" id="btnOpenAdd" class="btn btn-primary">
                    <i class="mdi mdi-plus me-1"></i>Tulis Post Baru
                </button>
            </div>

            <div class="card-body">
                <!-- Flash Messages -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <h4 class="alert-heading d-flex align-items-center">
                            <i class="mdi mdi-check-circle-outline mdi-24px me-2"></i>Berhasil!
                        </h4>
                        <p class="mb-0"><?= session()->getFlashdata('success') ?></p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <h4 class="alert-heading d-flex align-items-center">
                            <i class="mdi mdi-alert-circle-outline mdi-24px me-2"></i>Error!
                        </h4>
                        <p class="mb-0"><?= session()->getFlashdata('error') ?></p>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-bordered" id="postsTable">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th>Tanggal Dibuat</th>
                                <th>Views</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($posts) && is_array($posts)): ?>
                                <?php foreach ($posts as $post): ?>
                                    <tr>
                                        <td>
                                            <div>
                                                <h6 class="mb-0"><?= esc($post['judul']) ?></h6>
                                                <?php if ($post['status'] == 'published'): ?>
                                                <small class="text-muted">
                                                    <a href="<?= base_url('blog/' . $post['slug']) ?>" target="_blank">
                                                        <i class="mdi mdi-open-in-new me-1"></i>Lihat Post
                                                    </a>
                                                </small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary"><?= ucfirst(esc($post['kategori'])) ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $badgeClass = 'secondary';
                                            if ($post['status'] == 'published') $badgeClass = 'success';
                                            elseif ($post['status'] == 'draft') $badgeClass = 'warning';
                                            elseif ($post['status'] == 'archived') $badgeClass = 'danger';
                                            ?>
                                            <span class="badge bg-<?= $badgeClass ?>"><?= ucfirst(esc($post['status'])) ?></span>
                                        </td>
                                        <td>
                                            <small><?= date('d M Y, H:i', strtotime($post['created_at'])) ?></small>
                                        </td>
                                        <td><?= number_format($post['view_count'] ?? 0) ?></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-primary js-open-edit"
                                                        data-post='<?= htmlspecialchars(json_encode($post), ENT_QUOTES, "UTF-8") ?>'>
                                                    <i class="mdi mdi-pencil"></i>
                                                </button>
                                                <form action="<?= site_url('blog-manage/posts/delete/' . $post['id_post']) ?>" 
                                                      method="post" class="js-confirm-delete d-inline"
                                                      data-title="Konfirmasi Hapus"
                                                      data-text="Post akan dihapus secara permanen!"
                                                      data-confirm-text="Ya, Hapus!"
                                                      data-cancel-text="Batal">
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="mdi mdi-delete"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="mdi mdi-file-document-outline mdi-48px d-block mb-2"></i>
                                            <p>Belum ada postingan. Mulai bagikan karya kreatif Anda!</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Post -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formAddPost" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title" id="addModalLabel"><i class="mdi mdi-file-document-edit me-2"></i>Tulis Post Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label">Judul <span class="text-danger">*</span></label>
              <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Kategori <span class="text-danger">*</span></label>
              <select name="kategori" class="form-select" required>
                <option value="">Pilih Kategori</option>
                <option value="puisi">Puisi</option>
                <option value="cerpen">Cerpen</option>
                <option value="renungan">Renungan</option>
                <option value="artikel">Artikel</option>
                <option value="berita">Berita</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Konten <span class="text-danger">*</span></label>
              <textarea name="konten" class="form-control" rows="15" required></textarea>
              <small class="text-muted">Gunakan HTML untuk formatting atau teks biasa.</small>
            </div>
            <div class="col-md-6">
              <label class="form-label">Excerpt (Ringkasan)</label>
              <textarea name="excerpt" class="form-control" rows="3" placeholder="Biarkan kosong untuk generate otomatis..."></textarea>
            </div>
            <div class="col-md-3">
              <label class="form-label">Status</label>
              <select name="status" class="form-select">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Featured Image</label>
              <input type="file" name="featured_image" class="form-control" accept="image/*">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="mdi mdi-close me-1"></i>Batal</button>
          <button type="submit" class="btn btn-primary"><i class="mdi mdi-content-save me-1"></i>Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Post -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <form id="formEditPost" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <input type="hidden" name="id_post" id="edit_id_post">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel"><i class="mdi mdi-file-document-edit me-2"></i>Edit Post</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label">Judul <span class="text-danger">*</span></label>
              <input type="text" name="judul" id="edit_judul" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Kategori <span class="text-danger">*</span></label>
              <select name="kategori" id="edit_kategori" class="form-select" required>
                <option value="">Pilih Kategori</option>
                <option value="puisi">Puisi</option>
                <option value="cerpen">Cerpen</option>
                <option value="renungan">Renungan</option>
                <option value="artikel">Artikel</option>
                <option value="berita">Berita</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Konten <span class="text-danger">*</span></label>
              <textarea name="konten" id="edit_konten" class="form-control" rows="15" required></textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Excerpt (Ringkasan)</label>
              <textarea name="excerpt" id="edit_excerpt" class="form-control" rows="3"></textarea>
            </div>
            <div class="col-md-3">
              <label class="form-label">Status</label>
              <select name="status" id="edit_status" class="form-select">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Ganti Featured Image</label>
              <input type="file" name="featured_image" class="form-control" accept="image/*">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="mdi mdi-close me-1"></i>Batal</button>
          <button type="submit" class="btn btn-primary"><i class="mdi mdi-content-save me-1"></i>Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
.swal2-container { z-index: 20000 !important; }
.swal2-actions { gap: 0.75rem !important; }
.swal2-styled {
    font-size: 0.875rem !important;
    padding: 0.5rem 1.25rem !important;
    min-width: 100px !important;
    font-weight: 500 !important;
}
</style>

<script>
$(document).ready(function() {
    // Initialize DataTables
    if ($.fn && $.fn.DataTable && $('#postsTable').length) {
        $('#postsTable').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "responsive": true
        });
    }
    
    // Auto open modal jika ada parameter action=create
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('action') === 'create') {
        const modal = new bootstrap.Modal(document.getElementById('addModal'));
        modal.show();
        
        // Clean URL (hapus parameter setelah modal terbuka)
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});

const siteUrl = '<?= rtrim(site_url(), '/') ?>';

// Open Add Modal
document.getElementById('btnOpenAdd')?.addEventListener('click', function() {
    const modal = new bootstrap.Modal(document.getElementById('addModal'));
    modal.show();
});

// Submit Add Form
document.getElementById('formAddPost')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    Swal.fire({
        title: 'Menyimpan...',
        text: 'Mohon tunggu sebentar',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });
    
    fetch(siteUrl + '/blog-manage/posts/save', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: data.message,
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan: ' + error.message,
            confirmButtonText: 'OK'
        });
    });
});

// Open Edit Modal
$(document).on('click', '.js-open-edit', function() {
    const raw = $(this).attr('data-post') || '';
    try {
        const data = JSON.parse(raw.replace(/&quot;/g, '"').replace(/&#039;/g, "'").replace(/&amp;/g, '&'));
        
        document.getElementById('edit_id_post').value = data.id_post;
        document.getElementById('edit_judul').value = data.judul;
        document.getElementById('edit_kategori').value = data.kategori;
        document.getElementById('edit_konten').value = data.konten;
        document.getElementById('edit_excerpt').value = data.excerpt || '';
        document.getElementById('edit_status').value = data.status;
        
        const form = document.getElementById('formEditPost');
        form.action = siteUrl + '/blog-manage/posts/update/' + data.id_post;
        
        const modal = new bootstrap.Modal(document.getElementById('editModal'));
        modal.show();
    } catch (err) {
        console.error('Parse error:', err);
        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Data post tidak valid.' });
    }
});

// Submit Edit Form
document.getElementById('formEditPost')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const id = document.getElementById('edit_id_post').value;
    
    Swal.fire({
        title: 'Mengupdate...',
        text: 'Mohon tunggu sebentar',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });
    
    fetch(siteUrl + '/blog-manage/posts/update/' + id, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message,
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: data.message,
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan: ' + error.message,
            confirmButtonText: 'OK'
        });
    });
});

// Confirm Delete
$(document).on('submit', 'form.js-confirm-delete', function(e) {
    e.preventDefault();
    const form = this;
    const title = $(form).data('title') || 'Konfirmasi Hapus';
    const text = $(form).data('text') || 'Data akan dihapus!';

    Swal.fire({
        icon: 'warning',
        title: title,
        text: text,
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        buttonsStyling: false,
        customClass: {
            confirmButton: 'btn btn-danger me-2',
            cancelButton: 'btn btn-secondary'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Menghapus...',
                text: 'Mohon tunggu',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
            form.submit();
        }
    });
});

// Handle Tulis Baru dari sidebar
document.getElementById('btnTulisBaru')?.addEventListener('click', function(e) {
    e.preventDefault();
    window.location.href = siteUrl + '/anggota/posts';
    setTimeout(() => {
        const modal = new bootstrap.Modal(document.getElementById('addModal'));
        modal.show();
    }, 500);
});
</script>
<?= $this->endSection(); ?>
