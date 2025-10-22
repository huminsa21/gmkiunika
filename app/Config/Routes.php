<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Router\RouteCollection;

/*
 * ---------------------------------------------------------------
 * ROUTE CONFIGURATION
 * ---------------------------------------------------------------
 */

$routes = Services::routes();

// Default Namespace untuk semua Controller
$routes->setDefaultNamespace('App\Controllers');

// Controller default yang akan dipanggil jika URL kosong
$routes->setDefaultController('Home');

// Method default yang akan dipanggil jika tidak ada method yang diberikan di URL
$routes->setDefaultMethod('index');

// Tentukan apakah kita menggunakan tanda hubung di URI
$routes->setTranslateURIDashes(false);

// Tentukan apakah kita ingin otomatis menggunakan "404 override"
$routes->set404Override();

// Tentukan auto-routing, bisa true atau false tergantung proyek
$routes->setAutoRoute(true);

/*
 * ---------------------------------------------------------------
 * ROUTE DEFINITIONS
 * ---------------------------------------------------------------
 */

// Landing Page (Public - No Auth)
$routes->get('/', 'Land\Home::index');
$routes->get('tentang', 'Land\Home::about');
$routes->get('kontak', 'Land\Home::contact');

// Blog Routes (Public - No Auth)
$routes->group('blog', ['namespace' => 'App\Controllers\Land'], function($routes) {
    $routes->get('/', 'Blog::index');
    $routes->get('(:segment)', 'Blog::read/$1');
});

// Kategori Routes (Public - No Auth)
$routes->group('kategori', ['namespace' => 'App\Controllers\Land'], function($routes) {
    $routes->get('(:segment)', 'Kategori::index/$1');
});

// Author Routes (Public - No Auth)
$routes->get('author/(:num)', 'Land\Author::index/$1');

// Rute publik untuk autentikasi (di luar filter)
$routes->get('/auth/index', 'Auth::index');
$routes->get('/auth', 'Auth::index');
$routes->post('/auth/index', 'Auth::index');
$routes->get('/auth/logout', 'Auth::logout');

// Semua rute lain WAJIB login
$routes->group('', ['filter' => 'auth'], function ($routes) {

    // MonitorG
    $routes->get('/monitorG', 'MonitorG::dashboard');
    $routes->get('/monitorG/dashboard', 'MonitorG::dashboard');
    $routes->get('/monitorG/getChartData', 'MonitorG::getChartData');
    $routes->get('/monitorG/getStatistics', 'MonitorG::getStatistics');
    $routes->get('/monitorG/getRecentActivities', 'MonitorG::getRecentActivities');

    // Anggota
    $routes->get('/anggota', 'Anggota::index');
    $routes->get('/anggota/new', 'Anggota::new');
    $routes->post('/anggota/create', 'Anggota::create');
    $routes->get('/anggota/edit/(:num)', 'Anggota::edit/$1');
    $routes->post('/anggota/update/(:num)', 'Anggota::update/$1');
    $routes->put('/anggota/update/(:num)', 'Anggota::update/$1');
    $routes->post('/anggota/delete/(:num)', 'Anggota::delete/$1');
    $routes->delete('/anggota/delete/(:num)', 'Anggota::delete/$1');
    $routes->get('/anggota/sync-users', 'Anggota::syncUsers');
    $routes->get('anggota/download-template', 'Anggota::downloadTemplate');
    $routes->post('anggota/import', 'Anggota::import');
    $routes->resource('anggota'); // jika masih diperlukan RESTful

    // Pengurus
    $routes->get('/pengurus', 'Pengurus::index');
    $routes->post('/pengurus/create', 'Pengurus::create');
    $routes->post('/pengurus/update/(:num)', 'Pengurus::update/$1');
    $routes->post('/pengurus/delete/(:num)', 'Pengurus::delete/$1');

    // Kaderisasi (API)
    $routes->resource('kaderisasi', ['controller' => 'Kaderisasi']);
    $routes->get('/kaderisasi/anggota/(:num)', 'Kaderisasi::showByAnggota/$1');

    // Menu/Mitra
    $routes->post('/menu/filterByKerjasama', 'Menu::filterByKerjasama');
    $routes->get('/dashboard/getKerjasamaData', 'Menu::getKerjasamaData');
    $routes->get('menu/mitra', 'Menu::mitra');
    $routes->get('/mitra', 'Menu::mitra');
    $routes->get('/mitra-data', 'Menu::getMitraData');
    $routes->get('/mitra-klasifikasi', 'Menu::getKlasifikasiMitra');
    $routes->get('/mitra-negara', 'Menu::getNegara');

    // Kegiatan
    $routes->get('/kegiatan', 'KegiatanController::index');
    $routes->post('/kegiatan/save', 'KegiatanController::save');
    $routes->get('/kegiatan/success', 'KegiatanController::success');
    $routes->get('kegiatan_form', 'KegiatanController::create');
    $routes->get('dokumen/view/(:num)', 'KegiatanController::view/$1');
    $routes->get('dokumen/edit/(:num)', 'KegiatanController::edit/$1');
    $routes->post('dokumen/update/(:num)', 'KegiatanController::update/$1');
    $routes->delete('/dokumen/delete/(:segment)', 'KegiatanController::delete/$1');
    $routes->get('/dokumen/list', 'KegiatanController::getDokumenData');
    $routes->get('kegiatan/getMitra', 'KegiatanController::getMitra');
    $routes->get('kegiatan/getMitraDetail/(:num)', 'KegiatanController::getMitraDetail/$1');
    $routes->get('kegiatan/getMitraDetailByName', 'KegiatanController::getMitraDetailByName');
    $routes->get('kegiatan/getBentukKegiatan', 'KegiatanController::getBentukKegiatan');

    // Master
    $routes->group('master', function($routes) {
        $routes->get('universitas', 'Master\Universitas::index');
        $routes->get('universitas/create', 'Master\Universitas::create');
        $routes->post('universitas/store', 'Master\Universitas::store');
        $routes->get('universitas/edit/(:num)', 'Master\Universitas::edit/$1');
        $routes->post('universitas/update/(:num)', 'Master\Universitas::update/$1');
        $routes->delete('universitas/delete/(:num)', 'Master\Universitas::delete/$1');
        $routes->post('universitas/delete/(:num)', 'Master\Universitas::delete/$1');
        $routes->get('universitas/show/(:num)', 'Master\Universitas::show/$1');

        $routes->get('cabang', 'Master\Cabang::index');
        $routes->get('cabang/create', 'Master\Cabang::create');
        $routes->post('cabang/store', 'Master\Cabang::store');
        $routes->get('cabang/edit/(:num)', 'Master\Cabang::edit/$1');
        $routes->post('cabang/update/(:num)', 'Master\Cabang::update/$1');
        $routes->delete('cabang/delete/(:num)', 'Master\Cabang::delete/$1');
        $routes->post('cabang/delete/(:num)', 'Master\Cabang::delete/$1');
        $routes->get('cabang/show/(:num)', 'Master\Cabang::show/$1');

        $routes->get('fakultas', 'Master\Fakultas::index');
        $routes->get('fakultas/create', 'Master\Fakultas::create');
        $routes->post('fakultas/store', 'Master\Fakultas::store');
        $routes->get('fakultas/edit/(:num)', 'Master\Fakultas::edit/$1');
        $routes->post('fakultas/update/(:num)', 'Master\Fakultas::update/$1');
        $routes->delete('fakultas/delete/(:num)', 'Master\Fakultas::delete/$1');
        $routes->post('fakultas/delete/(:num)', 'Master\Fakultas::delete/$1');
        $routes->get('fakultas/show/(:num)', 'Master\Fakultas::show/$1');

        $routes->get('program-studi', 'Master\Prodi::index');
        $routes->get('program-studi/create', 'Master\Prodi::create');
        $routes->post('program-studi/store', 'Master\Prodi::store');
        $routes->get('program-studi/edit/(:num)', 'Master\Prodi::edit/$1');
        $routes->post('program-studi/update/(:num)', 'Master\Prodi::update/$1');
        $routes->delete('program-studi/delete/(:num)', 'Master\Prodi::delete/$1');
        $routes->post('program-studi/delete/(:num)', 'Master\Prodi::delete/$1');
        $routes->get('program-studi/show/(:num)', 'Master\Prodi::show/$1');

        $routes->get('jabatan/detail/(:num)', 'Master\Jabatan::detail/$1');
        $routes->delete('jabatan/(:num)', 'Master\Jabatan::delete/$1');
        $routes->resource('jabatan', ['controller' => 'Master\Jabatan']);

        $routes->get('kegiatan/detail/(:num)', 'Master\Kegiatan::detail/$1');

        // PENTING: Custom routes untuk kegiatan HARUS di atas resource()
        // Panitia dan Laporan Kegiatan
        $routes->get('kegiatan/panitia/(:num)', 'Master\Kegiatan::panitia/$1');
        $routes->post('kegiatan/add_panitia', 'Master\Kegiatan::add_panitia');
        $routes->delete('kegiatan/delete_panitia/(:num)', 'Master\Kegiatan::delete_panitia/$1');
        $routes->post('kegiatan/delete_panitia/(:num)', 'Master\Kegiatan::delete_panitia/$1');
        $routes->get('kegiatan/panitiaList/(:num)', 'Master\Kegiatan::panitiaList/$1');
        $routes->get('kegiatan/laporan/(:num)', 'Master\Kegiatan::laporan/$1');
        $routes->get('kegiatan/buat_laporan/(:num)', 'Master\Kegiatan::buat_laporan/$1');
        $routes->get('kegiatan/edit_laporan/(:num)', 'Master\Kegiatan::edit_laporan/$1');
        $routes->post('kegiatan/simpan_laporan', 'Master\Kegiatan::simpan_laporan');
        $routes->get('kegiatan/detail_laporan/(:num)', 'Master\Kegiatan::detail_laporan/$1');
        $routes->post('kegiatan/update_status_laporan/(:num)', 'Master\Kegiatan::update_status_laporan/$1');
        $routes->post('kegiatan/update_laporan/(:num)', 'Master\Kegiatan::update_laporan/$1');

        // Resource route terakhir (agar tidak override custom routes di atas)
        $routes->resource('kegiatan', ['controller' => 'Master\Kegiatan']);

        // Absensi
        $routes->get('absensi', 'Master\Absensi::index');
        $routes->get('absensi/create', 'Master\Absensi::create');
        $routes->post('absensi/store', 'Master\Absensi::store');
        $routes->get('absensi/myAttendance', 'Master\Absensi::myAttendance');
    });

    // Laporan (Analytics Dashboard - Read Only)
    $routes->group('laporan', ['namespace' => 'App\Controllers\Laporan'], function($routes) {
        $routes->get('keanggotaan', 'Laporan::keanggotaan');
        $routes->get('keanggotaan/export-pdf', 'Laporan::exportKeanggotaanPDF');
        
        $routes->get('kepengurusan', 'Laporan::kepengurusan');
        $routes->get('kepengurusan/export-pdf', 'Laporan::exportKepengurusanPDF');
        
        $routes->get('kegiatan', 'Laporan::kegiatan');
        $routes->get('kegiatan/export-pdf', 'Laporan::exportKegiatanPDF');
        
        $routes->get('keuangan', 'Laporan::keuangan');
        $routes->get('keuangan/export-pdf', 'Laporan::exportKeuanganPDF');
        
        $routes->get('evaluasi', 'Laporan::evaluasi');
        $routes->get('evaluasi/export-pdf', 'Laporan::exportEvaluasiPDF');
        
        $routes->get('partisipasi', 'Laporan::partisipasi');
        $routes->get('partisipasi/export-pdf', 'Laporan::exportPartisipasiPDF');
    });

    // Route untuk preview file uploads (inline/preview, bukan download)
    $routes->get('uploads/laporan/(:any)', function($filename) {
        $filepath = ROOTPATH . 'uploads/laporan/' . $filename;
        if (!file_exists($filepath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        $mimeType = mime_content_type($filepath);
        
        // Return file untuk preview (inline) di browser
        return service('response')
            ->setHeader('Content-Type', $mimeType)
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($filepath) . '"')
            ->setBody(file_get_contents($filepath));
    });

    // Blog Management untuk Anggota (CRUD Posts)
    $routes->group('blog-manage', function($routes) {
        $routes->get('posts', 'Land\BlogManage::myPosts');
        $routes->get('posts/create', 'Land\BlogManage::create');
        $routes->post('posts/save', 'Land\BlogManage::save');
        $routes->get('posts/edit/(:num)', 'Land\BlogManage::edit/$1');
        $routes->post('posts/update/(:num)', 'Land\BlogManage::update/$1');
        $routes->put('posts/update/(:num)', 'Land\BlogManage::update/$1');
        $routes->post('posts/delete/(:num)', 'Land\BlogManage::delete/$1');
        $routes->delete('posts/delete/(:num)', 'Land\BlogManage::delete/$1');
    });
});
// app/Config/Routes.php
$routes->get('blog/(:segment)', 'Land\Blog::read/$1');
$routes->get('kategori/(:segment)', 'Land\Kategori::index/$1');
// app/Config/Routes.php

// Blog routes
$routes->get('blog', 'Land\Blog::index');
$routes->get('blog/(:segment)', 'Land\Blog::read/$1');

// Tetap pertahankan routes yang sudah ada
$routes->get('/', 'Land\Home::index');
$routes->get('tentang', 'Land\Home::about');
$routes->get('kontak', 'Land\Home::contact');
// app/Config/Routes.php

// Tambahkan route kategori
$routes->get('kategori/(:segment)', 'Land\Kategori::index/$1');

// Pastikan routes yang ada:
$routes->get('/', 'Land\Home::index');
$routes->get('tentang', 'Land\Home::about');
$routes->get('kontak', 'Land\Home::contact');
$routes->get('blog', 'Land\Blog::index');
$routes->get('blog/(:segment)', 'Land\Blog::read/$1');

// app/Config/Routes.php

// CRUD Routes untuk Anggota
$routes->group('anggota', function($routes) {
    $routes->get('posts', 'Land\BlogManage::myPosts');
    $routes->get('posts/create', 'Land\BlogManage::create');
    $routes->post('posts/save', 'Land\BlogManage::save');
    $routes->get('posts/edit/(:num)', 'Land\BlogManage::edit/$1');
    $routes->post('posts/update/(:num)', 'Land\BlogManage::update/$1');
    $routes->post('posts/delete/(:num)', 'Land\BlogManage::delete/$1');
});
// app/Config/Routes.php

// CRUD Routes untuk Anggota
$routes->group('anggota', function($routes) {
    $routes->get('posts', 'Land\BlogManage::myPosts');
    $routes->get('posts/create', 'Land\BlogManage::create');
    $routes->post('posts/save', 'Land\BlogManage::save');
    $routes->get('posts/edit/(:num)', 'Land\BlogManage::edit/$1');
    $routes->post('posts/update/(:num)', 'Land\BlogManage::update/$1');
    $routes->post('posts/delete/(:num)', 'Land\BlogManage::delete/$1');
});
// app/Config/Routes.php
$routes->get('tentang', 'Land\Home::about');
$routes->get('kontak', 'Land\Home::contact');