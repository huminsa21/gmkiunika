<?php
namespace App\Controllers\Land;

use App\Controllers\BaseController;
use App\Models\Land\PostModel;

class Kategori extends BaseController
{
    protected $postModel;
    
    public function __construct()
    {
        $this->postModel = new PostModel();
    }
    
    /**
     * Display posts by category
     */
    public function index($kategori_slug)
    {
        // Validasi kategori
        $valid_categories = ['puisi', 'cerpen', 'renungan', 'artikel', 'berita'];
        
        if (!in_array($kategori_slug, $valid_categories)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan');
        }
        
        try {
            // Get pagination
            $page = (int)($this->request->getGet('page') ?? 1);
            $perPage = 12;
            $offset = ($page - 1) * $perPage;
            
            // Get posts
            $posts = $this->postModel->getPostsByKategori($kategori_slug, $perPage, $offset); // ✅ FIXED
            
            // Get total
            $total = $this->postModel
                ->where('kategori', $kategori_slug)
                ->where('status', 'published')
                ->countAllResults();
            
            $data = [
                'title' => ucfirst($kategori_slug) . ' - Portal Kreatif GMKI UNIKA SU',
                'meta_description' => 'Kumpulan ' . $kategori_slug . ' dari anggota GMKI UNIKA SU',
                'kategori' => $kategori_slug,
                'kategori_label' => ucfirst($kategori_slug),
                'posts' => $posts,
                'total_posts' => $total,
                'current_page' => $page,
                'total_pages' => ceil($total / $perPage),
                'per_page' => $perPage,
                'has_posts' => !empty($posts)
            ];
            
            return view('land/kategori/index', $data);
            
        } catch (\Exception $e) {
            log_message('error', 'Kategori::index Error: ' . $e->getMessage());
            
            return view('land/kategori/index', [
                'title' => ucfirst($kategori_slug) . ' - Portal Kreatif GMKI UNIKA SU',
                'kategori' => $kategori_slug,
                'kategori_label' => ucfirst($kategori_slug),
                'posts' => [],
                'total_posts' => 0,
                'current_page' => 1,
                'total_pages' => 0,
                'has_posts' => false,
                'error' => 'Terjadi kesalahan saat memuat data'
            ]);
        }
    }
}