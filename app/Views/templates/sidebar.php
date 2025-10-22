<!-- Layout wrapper -->
 <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="<?= base_url('monitorG/dashboard') ?>" class="app-brand-link">
            <span class="app-brand-logo demo">
                  <span style="color: var(--bs-primary)">
                      <img src="<?= base_url(); ?>/public/assets/assets/img/elements/monitorGe.png" width="40" height="40" alt="">
                  </span>
              </span>
              <span class="app-brand-text demo menu-text fw-bold ms-2">Monitor G</span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
              <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M11.4854 4.88844C11.0081 4.41121 10.2344 4.41121 9.75715 4.88844L4.51028 10.1353C4.03297 10.6126 4.03297 11.3865 4.51028 11.8638L9.75715 17.1107C10.2344 17.5879 11.0081 17.5879 11.4854 17.1107C11.9626 16.6334 11.9626 15.8597 11.4854 15.3824L7.96672 11.8638C7.48942 11.3865 7.48942 10.6126 7.96672 10.1353L11.4854 6.61667C11.9626 6.13943 11.9626 5.36568 11.4854 4.88844Z"
                  fill="currentColor"
                  fill-opacity="0.6" />
                <path
                  d="M15.8683 4.88844L10.6214 10.1353C10.1441 10.6126 10.1441 11.3865 10.6214 11.8638L15.8683 17.1107C16.3455 17.5879 17.1192 17.5879 17.5965 17.1107C18.0737 16.6334 18.0737 15.8597 17.5965 15.3824L14.0778 11.8638C13.6005 11.3865 13.6005 10.6126 14.0778 10.1353L17.5965 6.61667C18.0737 6.13943 18.0737 5.36568 17.5965 4.88844C17.1192 4.41121 16.3455 4.41121 15.8683 4.88844Z"
                  fill="currentColor"
                  fill-opacity="0.38" />
              </svg>
            </a>
          </div>

          <div class="menu-inner-shadow"></div>

          <?php 
            $session = \Config\Services::session();
            $level = $session->get('level') ?? '';
          ?>

          <ul class="menu-inner py-1">
            <!-- Dashboard -->
            <li class="menu-item active">
              <a href="<?= base_url('monitorG/dashboard') ?>" class="menu-link">
                <i class="menu-icon tf-icons mdi mdi-home-outline"></i>
                <div data-i18n="Dashboard">Dashboard</div>
              </a>
            </li>

           <!-- Blog Management (Untuk semua user) -->
            <li class="menu-item">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons mdi mdi-book-open-page-variant"></i>
                    <div data-i18n="Blog Portal Kreatif">Blog Portal Kreatif</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="<?= base_url() ?>" class="menu-link" target="_blank">
                            <i class="mdi mdi-open-in-new me-1"></i>
                            <div data-i18n="Lihat Portal">Lihat Portal</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="<?= base_url('blog-manage/posts') ?>" class="menu-link">
                            <i class="mdi mdi-format-list-bulleted me-1"></i>
                            <div data-i18n="Postingan Saya">Postingan Saya</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="<?= base_url('blog-manage/posts?action=create') ?>" class="menu-link">
                            <i class="mdi mdi-pencil-plus me-1"></i>
                            <div data-i18n="Tulis Baru">Tulis Baru</div>
                        </a>
                    </li>
                </ul>
            </li>

            <?php if ($level === 'admin' || $level === 'pengurus'): ?>
            <!-- Anggota Management -->
            <li class="menu-item">
              <a href="<?= base_url('anggota') ?>" class="menu-link">
                <i class="menu-icon tf-icons mdi mdi-account-group"></i>
                <div data-i18n="Data Anggota">Data Anggota</div>
              </a>
            </li>
            <?php endif; ?>

            <?php if ($level === 'admin' || $level === 'pengurus'): ?>
            <!-- Kepengurusan Management -->
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons mdi mdi-account-supervisor-circle"></i>
                <div data-i18n="Kepengurusan">Kepengurusan</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="<?= base_url('pengurus') ?>" class="menu-link">
                    <div data-i18n="Data Pengurus">Data Pengurus</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="#" class="menu-link" onclick="alert('Fitur Struktur Pengurus akan segera tersedia')">
                    <div data-i18n="Struktur Pengurus">Struktur Pengurus</div>
                  </a>
                </li>
              </ul>
            </li>
            <?php endif; ?>

            <?php if ($level === 'admin'): ?>
            <!-- Master Data Management (khusus admin) -->
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons mdi mdi-database"></i>
                <div data-i18n="Master Data">Master Data</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="<?= base_url('master/jabatan') ?>" class="menu-link">
                    <div data-i18n="Data Jabatan">Data Jabatan</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="<?= base_url('master/kegiatan') ?>" class="menu-link">
                    <div data-i18n="Data Kegiatan">Data Kegiatan</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="<?= base_url('master/cabang') ?>" class="menu-link">
                    <div data-i18n="Data Cabang">Data Cabang</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="<?= base_url('master/komisariat') ?>" class="menu-link">
                    <div data-i18n="Data Komisariat">Data Komisariat</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="<?= base_url('master/universitas') ?>" class="menu-link">
                    <div data-i18n="Data Universitas">Data Universitas</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="<?= base_url('master/fakultas') ?>" class="menu-link">
                    <div data-i18n="Data Fakultas">Data Fakultas</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="<?= base_url('master/program-studi') ?>" class="menu-link">
                    <div data-i18n="Data Program Studi">Data Program Studi</div>
                  </a>
                </li>
              </ul>
            </li>
            <?php endif; ?>

            <!-- Program Kerja -->
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons mdi mdi-school"></i>
                <div data-i18n="Program Kerja">Program Kerja</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="<?= base_url('master/kegiatan/') ?>" class="menu-link">
                    <div data-i18n="Kegiatan">Kegiatan</div>
                  </a>
                </li>
                <?php if ($level === 'admin'): ?>
                <li class="menu-item">
                  <a href="<?= base_url('master/absensi') ?>" class="menu-link">
                    <div data-i18n="Absensi (Admin)">Absensi (Admin)</div>
                  </a>
                </li>
                <?php else: ?>
                <li class="menu-item">
                  <a href="<?= base_url('master/absensi/myAttendance') ?>" class="menu-link">
                    <div data-i18n="Absensi Saya">Absensi Saya</div>
                  </a>
                </li>
                <?php endif; ?>
              </ul>
            </li>

            <!-- Laporan & Analytics -->
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons mdi mdi-chart-box"></i>
                <div data-i18n="Laporan">Laporan</div>
              </a>
              <ul class="menu-sub">
                <!-- Menu untuk SEMUA USER (Informatif & Transparansi) -->
                <li class="menu-item">
                  <a href="<?= base_url('laporan/keanggotaan') ?>" class="menu-link">
                    <div data-i18n="Laporan Keanggotaan">Laporan Keanggotaan</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="<?= base_url('laporan/kepengurusan') ?>" class="menu-link">
                    <div data-i18n="Laporan Kepengurusan">Laporan Kepengurusan</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="<?= base_url('laporan/kegiatan') ?>" class="menu-link">
                    <div data-i18n="Laporan Kegiatan">Laporan Kegiatan</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="<?= base_url('laporan/partisipasi') ?>" class="menu-link">
                    <div data-i18n="Laporan Partisipasi">Laporan Partisipasi</div>
                  </a>
                </li>
                
                <?php if ($level === 'admin' || $level === 'pengurus'): ?>
                <!-- Menu HANYA untuk ADMIN/PENGURUS (Sensitif & Internal) -->
                <li class="menu-header small text-uppercase mt-3">
                  <span class="menu-header-text">Internal BPH</span>
                </li>
                <li class="menu-item">
                  <a href="<?= base_url('laporan/keuangan') ?>" class="menu-link">
                    <i class="mdi mdi-lock-outline me-1"></i>
                    <div data-i18n="Laporan Keuangan">Laporan Keuangan</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="<?= base_url('laporan/evaluasi') ?>" class="menu-link">
                    <i class="mdi mdi-lock-outline me-1"></i>
                    <div data-i18n="Laporan Evaluasi">Laporan Evaluasi</div>
                  </a>
                </li>
                <?php endif; ?>
              </ul>
            </li>

            <!-- Logout -->
            <li class="menu-item">
              <a href="<?= base_url('auth/logout') ?>" class="menu-link" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                <i class="menu-icon tf-icons mdi mdi-logout"></i>
                <div data-i18n="Logout">Logout</div>
              </a>
            </li>

          </ul>
        </aside>
        <!-- / Menu -->