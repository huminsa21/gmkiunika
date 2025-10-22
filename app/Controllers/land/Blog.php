<?php
namespace App\Controllers\Land;

use App\Controllers\BaseController;
use App\Models\Land\PostModel;

class Blog extends BaseController
{
    protected $postModel;
    
    public function __construct()
    {
        $this->postModel = new PostModel();
        // Load poetry helper
        helper('poetry');
    }
    
    /**
     * Blog archive page
     */
    public function index()
    {
        try {
            $page = (int)($this->request->getGet('page') ?? 1);
            $perPage = 12;
            $offset = ($page - 1) * $perPage;
            
            $posts = $this->postModel->getPublishedPosts($perPage, $offset); // ✅ FIXED
            $total = $this->postModel->getTotalPublished();
            
            $data = [
                'title' => 'Blog - Portal Kreatif GMKI UNIKA SU',
                'meta_description' => 'Kumpulan artikel, puisi, cerpen, dan renungan',
                'posts' => $posts,
                'total_posts' => $total,
                'current_page' => $page,
                'total_pages' => ceil($total / $perPage),
                'per_page' => $perPage,
                'has_posts' => !empty($posts)
            ];
            
            return view('land/blog/index', $data);
            
        } catch (\Exception $e) {
            log_message('error', 'Blog::index Error: ' . $e->getMessage());
            
            return view('land/blog/index', [
                'title' => 'Blog - Portal Kreatif GMKI UNIKA SU',
                'posts' => [],
                'total_posts' => 0,
                'current_page' => 1,
                'total_pages' => 0,
                'has_posts' => false,
                'error' => 'Terjadi kesalahan saat memuat data'
            ]);
        }
    }
    
    /**
     * Single post page
     */
    public function read($slug)
    {
        try {
            $post = $this->postModel->getPostBySlugWithAuthor($slug);
            
            if (!$post) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Post tidak ditemukan');
            }
            
            // Special handling based on kategori
            if ($post['kategori'] === 'puisi') {
                $post['konten'] = nl2br($post['konten']);
            } elseif ($post['kategori'] === 'cerpen') {
                $post['konten'] = str_replace(["\r\n", "\r"], "\n", $post['konten']);
            }
            
            // Get related posts (same category)
            $related_posts = $this->postModel
                ->select('posts.judul, posts.slug, posts.published_at, COALESCE(anggota.nama_lengkap, "Anggota GMKI") as penulis_nama')
                ->join('anggota', 'anggota.id_anggota = posts.id_penulis', 'left')
                ->where('posts.kategori', $post['kategori'])
                ->where('posts.id_post !=', $post['id_post'])
                ->where('posts.status', 'published')
                ->orderBy('posts.published_at', 'DESC')
                ->findAll(3);
            
            // Get popular posts
            $popular_posts = $this->postModel->getPopularPosts(5); // ✅ FIXED
            
            $data = [
                'title' => esc($post['judul']) . ' - Portal Kreatif GMKI UNIKA SU',
                'meta_description' => esc($post['excerpt'] ?? substr(strip_tags($post['konten']), 0, 160)),
                'post' => $post,
                'related_posts' => $related_posts ?? [],
                'popular_posts' => $popular_posts ?? []
            ];
            
            return view('land/blog/single', $data);
            
        } catch (\Exception $e) {
            log_message('error', 'Blog::read Error: ' . $e->getMessage());
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Post tidak ditemukan');
        }
    }
}