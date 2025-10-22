<?php
namespace App\Controllers\Land;

use App\Controllers\BaseController;
use App\Models\Land\PostModel;
use App\Models\AnggotaModel;

class Home extends BaseController
{
    protected $postModel;
    protected $anggotaModel;
    
    public function __construct()
    {
        $this->postModel = new PostModel();
        $this->anggotaModel = new AnggotaModel();
        helper('poetry');
    }
    
    public function index()
    {
        // DEBUG MODE - Aktifkan ini untuk troubleshooting
        $debug = $this->request->getGet('debug');
        
        if ($debug === 'true') {
            $db = \Config\Database::connect();
            
            echo "<h2>🔍 DATABASE DEBUG INFO</h2>";
            
            // 1. Cek tabel yang ada
            $tables = $db->listTables();
            echo "<h3>📋 Tables in Database:</h3>";
            echo "<pre>";
            print_r($tables);
            echo "</pre>";
            
            // 2. Cek struktur tabel posts
            if (in_array('posts', $tables)) {
                $fields = $db->getFieldNames('posts');
                echo "<h3>📊 Posts Table Structure:</h3>";
                echo "<pre>";
                print_r($fields);
                echo "</pre>";
                
                // 3. Cek semua data posts
                $allPosts = $db->table('posts')->get()->getResultArray();
                echo "<h3>📝 All Posts (Total: " . count($allPosts) . "):</h3>";
                echo "<pre>";
                print_r($allPosts);
                echo "</pre>";
                
                // 4. Cek published posts
                $publishedPosts = $db->table('posts')
                                    ->where('status', 'published')
                                    ->get()
                                    ->getResultArray();
                echo "<h3>✅ Published Posts (Total: " . count($publishedPosts) . "):</h3>";
                echo "<pre>";
                print_r($publishedPosts);
                echo "</pre>";
                
                // 5. Cek relasi dengan anggota
                if (in_array('anggota', $tables)) {
                    $postsWithAuthors = $db->table('posts')
                                          ->select('posts.*, anggota.nama_lengkap')
                                          ->join('anggota', 'anggota.id_anggota = posts.id_penulis', 'left')
                                          ->where('posts.status', 'published')
                                          ->get()
                                          ->getResultArray();
                    echo "<h3>👥 Posts with Authors (Total: " . count($postsWithAuthors) . "):</h3>";
                    echo "<pre>";
                    print_r($postsWithAuthors);
                    echo "</pre>";
                }
            } else {
                echo "<h3 style='color:red'>❌ Table 'posts' NOT FOUND!</h3>";
            }
            
            die(); // Stop di sini untuk debug
        }
        
        // NORMAL MODE - Production code
        try {
            $stats = $this->postModel->getStats();
            $recent_posts = $this->postModel->getPublishedPosts(6); // ✅ FIXED
            $featured_posts = $this->postModel->getFeaturedPosts(3); // ✅ FIXED
            
            $data = [
                'title' => 'Beranda - Portal Kreatif GMKI UNIKA SU',
                'meta_description' => 'Wadah berkarya dan berbagi inspirasi',
                'stats' => $stats,
                'recent_posts' => $recent_posts,
                'featured_posts' => $featured_posts,
                'has_posts' => !empty($recent_posts)
            ];
            
            return view('land/home/landing_page', $data);
            
        } catch (\Exception $e) {
            log_message('error', 'Home::index Error: ' . $e->getMessage());
            
            return view('land/home/landing_page', [
                'title' => 'Beranda - Portal Kreatif GMKI UNIKA SU',
                'stats' => [
                    'puisi' => 0,
                    'cerpen' => 0,
                    'renungan' => 0,
                    'artikel' => 0,
                    'berita' => 0,
                    'total' => 0
                ],
                'recent_posts' => [],
                'featured_posts' => [],
                'has_posts' => false,
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * About page dengan statistik real dari database
     */
    public function about()
    {
        try {
            // Get real statistics - FIXED: Use status_keanggotaan
            // Hitung anggota yang statusnya bukan 'Masa-Perkenalan'
            $totalAnggota = $this->anggotaModel
                ->whereIn('status_keanggotaan', ['Anggota-Biasa', 'Anggota-Luar-Biasa'])
                ->countAllResults();
            
            $totalPosts = $this->postModel
                ->where('status', 'published')
                ->countAllResults();
            
            $totalCategories = $this->postModel
                ->select('kategori')
                ->where('status', 'published')
                ->distinct()
                ->countAllResults();
            
            $totalViews = $this->postModel
                ->selectSum('view_count')
                ->where('status', 'published')
                ->first();
            
            // Get posts per category
            $postsByCategory = $this->postModel->getStats();
            
            $data = [
                'title' => 'Tentang Kami',
                'meta_description' => 'Tentang Portal Kreatif GMKI UNIKA ST - Platform berbagi karya kreatif',
                'stats' => [
                    'total_anggota' => $totalAnggota,
                    'total_posts' => $totalPosts,
                    'total_categories' => $totalCategories,
                    'total_views' => $totalViews['view_count'] ?? 0,
                    'by_category' => $postsByCategory
                ]
            ];
            
        } catch (\Exception $e) {
            log_message('error', 'Home::about Error: ' . $e->getMessage());
            
            // Fallback data jika error
            $data = [
                'title' => 'Tentang Kami',
                'meta_description' => 'Tentang Portal Kreatif GMKI UNIKA ST',
                'stats' => [
                    'total_anggota' => 0,
                    'total_posts' => 0,
                    'total_categories' => 0,
                    'total_views' => 0,
                    'by_category' => []
                ]
            ];
        }
        
        return view('land/home/about', $data);
    }
    
    /**
     * Contact page
     */
    public function contact()
    {
        $data = [
            'title' => 'Hubungi Kami',
            'meta_description' => 'Hubungi tim Portal Kreatif GMKI UNIKA SU untuk pertanyaan dan kolaborasi'
        ];
        
        return view('land/home/contact', $data);
    }
}