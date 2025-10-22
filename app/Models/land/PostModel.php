<?php
namespace App\Models\Land;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'id_post';
    protected $allowedFields = [
        'judul', 'slug', 'konten', 'excerpt', 'kategori', 
        'featured_image', 'status', 'id_penulis', 'view_count', 'published_at'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    /**
     * Get published posts dengan author information
     * Menggunakan 'nama' bukan 'nama_lengkap' sesuai struktur tabel anggota
     */
    public function getPublishedPosts($limit = 10, $offset = 0)
    {
        try {
            return $this->select('posts.*, COALESCE(anggota.nama_lengkap, "Anggota GMKI") as penulis_nama, anggota.foto as penulis_foto')
                        ->join('anggota', 'anggota.id_anggota = posts.id_penulis', 'left')
                        ->where('posts.status', 'published')
                        ->orderBy('posts.published_at', 'DESC')
                        ->findAll($limit, $offset);
        } catch (\Exception $e) {
            log_message('error', 'PostModel::getPublishedPosts Error: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get posts by kategori dengan author
     */
    public function getPostsByKategori($kategori, $limit = 10, $offset = 0)
    {
        try {
            return $this->select('posts.*, COALESCE(anggota.nama_lengkap, "Anggota GMKI") as penulis_nama, anggota.foto as penulis_foto')
                        ->join('anggota', 'anggota.id_anggota = posts.id_penulis', 'left')
                        ->where('posts.kategori', $kategori)
                        ->where('posts.status', 'published')
                        ->orderBy('posts.published_at', 'DESC')
                        ->findAll($limit, $offset);
        } catch (\Exception $e) {
            log_message('error', 'PostModel::getPostsByKategori Error: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get featured posts (most viewed)
     */
    public function getFeaturedPosts($limit = 3)
    {
        try {
            return $this->select('posts.*, COALESCE(anggota.nama_lengkap, "Anggota GMKI") as penulis_nama, anggota.foto as penulis_foto')
                        ->join('anggota', 'anggota.id_anggota = posts.id_penulis', 'left')
                        ->where('posts.status', 'published')
                        ->orderBy('posts.view_count', 'DESC')
                        ->orderBy('posts.published_at', 'DESC')
                        ->findAll($limit);
        } catch (\Exception $e) {
            log_message('error', 'PostModel::getFeaturedPosts Error: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get single post dengan detail author (NO BIO - field tidak ada di tabel)
     */
    public function getPostBySlug($slug)
    {
        try {
            $post = $this->select('posts.*, COALESCE(anggota.nama_lengkap, "Anggota GMKI") as penulis_nama, anggota.foto as penulis_foto, anggota.email, anggota.no_telepon')
                         ->join('anggota', 'anggota.id_anggota = posts.id_penulis', 'left')
                         ->where('posts.slug', $slug)
                         ->where('posts.status', 'published')
                         ->first();
            
            // Increment view count
            if ($post) {
                $this->set('view_count', 'view_count + 1', false)
                     ->where('id_post', $post['id_post'])
                     ->update();
            }
            
            return $post;
        } catch (\Exception $e) {
            log_message('error', 'PostModel::getPostBySlug Error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get popular posts dengan author
     */
    public function getPopularPosts($limit = 5)
    {
        try {
            return $this->select('posts.judul, posts.slug, posts.view_count, COALESCE(anggota.nama_lengkap, "Anggota GMKI") as penulis_nama, anggota.foto as penulis_foto')
                        ->join('anggota', 'anggota.id_anggota = posts.id_penulis', 'left')
                        ->where('posts.status', 'published')
                        ->orderBy('posts.view_count', 'DESC')
                        ->orderBy('posts.published_at', 'DESC')
                        ->findAll($limit);
        } catch (\Exception $e) {
            log_message('error', 'PostModel::getPopularPosts Error: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get statistics by kategori
     */
    public function getStats()
    {
        $stats = [];
        $kategories = ['puisi', 'cerpen', 'renungan', 'artikel', 'berita'];
        
        try {
            foreach ($kategories as $kategori) {
                $count = $this->where('kategori', $kategori)
                             ->where('status', 'published')
                             ->countAllResults(false);
                $stats[$kategori] = $count;
            }
            
            $stats['total'] = $this->where('status', 'published')->countAllResults();
            
        } catch (\Exception $e) {
            log_message('error', 'PostModel::getStats Error: ' . $e->getMessage());
            $stats = [
                'puisi' => 0,
                'cerpen' => 0,
                'renungan' => 0,
                'artikel' => 0,
                'berita' => 0,
                'total' => 0
            ];
        }
        
        return $stats;
    }
    
    /**
     * Get total published count
     */
    public function getTotalPublished()
    {
        try {
            return $this->where('status', 'published')->countAllResults();
        } catch (\Exception $e) {
            log_message('error', 'PostModel::getTotalPublished Error: ' . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get single post dengan detail author lengkap termasuk prodi
     */
    public function getPostBySlugWithAuthor($slug)
    {
        try {
            $post = $this->select('posts.*, 
                COALESCE(anggota.nama_lengkap, "Anggota GMKI") as penulis_nama, 
                anggota.foto as penulis_foto, 
                anggota.email, 
                anggota.no_telepon,
                anggota.id_anggota as id_penulis,
                prodi.nama_prodi,
                fakultas.nama_fakultas')
                         ->join('anggota', 'anggota.id_anggota = posts.id_penulis', 'left')
                         ->join('program_studi as prodi', 'prodi.id_prodi = anggota.id_program_studi', 'left')
                         ->join('fakultas', 'fakultas.id_fakultas = prodi.id_fakultas', 'left')
                         ->where('posts.slug', $slug)
                         ->where('posts.status', 'published')
                         ->first();
            
            // Increment view count
            if ($post) {
                $this->set('view_count', 'view_count + 1', false)
                     ->where('id_post', $post['id_post'])
                     ->update();
            }
            
            return $post;
        } catch (\Exception $e) {
            log_message('error', 'PostModel::getPostBySlugWithAuthor Error: ' . $e->getMessage());
            return null;
        }
    }
}