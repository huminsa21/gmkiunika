4<?= $this->extend('templates/doctype'); ?>

<?= $this->section('content'); ?>
<div class="content-wrapper">
    <div class="container-xxxl flex-grow-1 container-p-y">
        
        <!-- Header -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="card-title mb-1">Manajemen Panitia</h4>
                    <p class="text-muted mb-0">Kelola tim panitia untuk: <strong><?= esc($kegiatan['nama_kegiatan']) ?></strong></p>
                </div>
                <a href="<?= site_url('master/kegiatan') ?>" class="btn btn-secondary">
                    <i class="mdi mdi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body"> 
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Deskripsi:</strong> <?= esc($kegiatan['deskripsi'] ?? '-') ?></p>
                        <p><strong>Tanggal:</strong> <?= $kegiatan['tanggal_mulai'] ? date('d/m/Y', strtotime($kegiatan['tanggal_mulai'])) : '-' ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Lokasi:</strong> <?= esc($kegiatan['lokasi'] ?? '-') ?></p>
                        <p><strong>Status:</strong> <span class="badge bg-<?= $kegiatan['status'] == 'Selesai' ? 'success' : ($kegiatan['status'] == 'Berjalan' ? 'primary' : 'warning') ?>"><?= esc($kegiatan['status']) ?></span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Tambah Panitia -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Tambah Panitia Baru</h5>
            </div>
            <div class="card-body">
                <form action="<?= site_url('master/kegiatan/add_panitia') ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id_kegiatan" value="<?= $kegiatan['id_kegiatan'] ?>">
                    
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Pilih Anggota</label>
                            <select name="id_anggota" class="form-select" required>
                                <option value="">-- Pilih Anggota --</option>
                                <?php foreach(($anggotaAvailable ?? []) as $a): ?>
                                <option value="<?= (int)$a['id_anggota'] ?>">
                                    <?= esc($a['nama_lengkap']) ?><?= !empty($a['nama_prodi']) ? ' - ' . esc($a['nama_prodi']) : '' ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Semua anggota bisa jadi panitia</small>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label">Jabatan Panitia</label>
                            <select name="id_jabatan_panitia" class="form-select" required>
                                <option value="">-- Pilih Jabatan --</option>
                                <?php foreach(($jabatanPanitia ?? []) as $j): ?>
                                <option value="<?= (int)$j['id_jabatan'] ?>"><?= esc($j['nama_jabatan']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label">Peran Khusus</label>
                            <input type="text" name="peran" class="form-control" placeholder="Contoh: Koordinator Acara">
                        </div>
                        
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="mdi mdi-plus me-1"></i>Tambah
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Daftar Panitia -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Daftar Panitia</h5>
            </div>
            <div class="card-body">
                <?php if(!empty($panitia)): ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nama Anggota</th>
                                <th>Jabatan Panitia</th>
                                <th>Peran</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($panitia as $p): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($p['nama_lengkap']) ?></strong>
                                    <?php if (!empty($p['nama_prodi'])): ?>
                                      <br><small class="text-muted"><?= esc($p['nama_prodi']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($p['jabatan_panitia']) ?></td>
                                <td><?= esc($p['peran'] ?: '-') ?></td>
                                <td><span class="badge bg-success"><?= esc($p['status']) ?></span></td>
                                <td>
                                    <form action="<?= site_url('master/kegiatan/delete_panitia/' . (int)$p['id_panitia_kegiatan']) ?>" 
                                          method="POST" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Hapus panitia ini?')">
                                            <i class="mdi mdi-delete"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-4">
                    <i class="mdi mdi-account-group-outline mdi-48px text-muted d-block mb-2"></i>
                    <p class="text-muted">Belum ada panitia untuk kegiatan ini.</p>
                    <p class="text-muted small">Semua anggota dapat ditambahkan sebagai panitia.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection(); ?>