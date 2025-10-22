<?php
namespace App\Controllers\Land;

use App\Controllers\BaseController;
use App\Models\Land\PostModel;
use App\Models\AnggotaModel;

class Author extends BaseController
{
    protected $postModel;
    protected $anggotaModel;
    
    public function __construct()
    {
        $this->postModel = new PostModel();
        $this->anggotaModel = new AnggotaModel();
    }
    
    /**
     * Author profile page with all posts
     */
    public function index($id_anggota)
    {
        try {
            // Get author info dengan join ke program_studi
            $author = $this->anggotaModel
                ->select('anggota.id_anggota, anggota.nama_lengkap, anggota.foto, anggota.email, anggota.no_telepon, prodi.nama_prodi, fakultas.nama_fakultas')
                ->join('program_studi as prodi', 'prodi.id_prodi = anggota.id_program_studi', 'left')
                ->join('fakultas', 'fakultas.id_fakultas = prodi.id_fakultas', 'left')
                ->where('anggota.id_anggota', $id_anggota)
                ->first();
            
            if (!$author) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Penulis tidak ditemukan');
            }
            
            // Get author's published posts
            $posts = $this->postModel
                ->where('id_penulis', $id_anggota)
                ->where('status', 'published')
                ->orderBy('published_at', 'DESC')
                ->findAll();
            
            // Get author stats
            $totalPosts = count($posts);
            $totalViews = array_sum(array_column($posts, 'view_count'));
            
            // Get posts by category for author
            $postsByCategory = [];
            foreach ($posts as $post) {
                $kategori = $post['kategori'];
                if (!isset($postsByCategory[$kategori])) {
                    $postsByCategory[$kategori] = 0;
                }
                $postsByCategory[$kategori]++;
            }
            
            $data = [
                'title' => esc($author['nama_lengkap']) . ' - Portal Kreatif GMKI UNIKA SU',
                'meta_description' => 'Semua karya dari ' . esc($author['nama_lengkap']),
                'author' => $author,
                'posts' => $posts,
                'total_posts' => $totalPosts,
                'total_views' => $totalViews,
                'posts_by_category' => $postsByCategory
            ];
            
            return view('land/author/profile', $data);
            
        } catch (\Exception $e) {
            log_message('error', 'Author::index Error: ' . $e->getMessage());
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Penulis tidak ditemukan');
        }
    }
}
