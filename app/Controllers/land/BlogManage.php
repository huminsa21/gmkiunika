<?php
namespace App\Controllers\Land;

use App\Controllers\BaseController;
use App\Models\Land\PostModel;

class BlogManage extends BaseController
{
    protected $postModel;
    protected $session;
    
    public function __construct()
    {
        $this->postModel = new PostModel();
        $this->session = \Config\Services::session();
        helper(['text', 'url']);
    }
    
    /**
     * List semua post milik user
     */
    public function myPosts()
    {
        // Get logged in user ID
        $user_id = $this->session->get('id_anggota');
        
        if (!$user_id) {
            return redirect()->to('auth')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        $posts = $this->postModel->where('id_penulis', $user_id)
                                ->orderBy('created_at', 'DESC')
                                ->findAll();
        
        $data = [
            'title' => 'Postingan Saya - Portal Kreatif',
            'posts' => $posts
        ];
        
        return view('land/blog_manage/my_posts', $data);
    }
    
    /**
     * Form create new post
     */
    public function create()
    {
        $data = [
            'title' => 'Tulis Post Baru - Portal Kreatif',
            'validation' => \Config\Services::validation(),
            'session' => $this->session
        ];
        
        return view('land/blog_manage/create', $data);
    }
    
    /**
     * Save new post (JSON response untuk AJAX)
     */
    public function save()
    {
        // Get logged in user ID
        $user_id = $this->session->get('id_anggota');
        
        if (!$user_id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.'
            ]);
        }
        
        // Validation rules
        $rules = [
            'judul' => 'required|min_length[3]|max_length[255]',
            'konten' => 'required|min_length[10]',
            'kategori' => 'required|in_list[puisi,cerpen,renungan,artikel,berita]'
        ];
        
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $this->validator->getErrors()
            ]);
        }
        
        try {
            // Generate slug from judul
            $slug = url_title($this->request->getPost('judul'), '-', true);
            
            // Check if slug exists
            $existing = $this->postModel->where('slug', $slug)->first();
            if ($existing) {
                $slug .= '-' . time();
            }
            
            // Prepare data
            $postData = [
                'judul' => $this->request->getPost('judul'),
                'slug' => $slug,
                'konten' => $this->request->getPost('konten'),
                'excerpt' => $this->request->getPost('excerpt') ?: substr(strip_tags($this->request->getPost('konten')), 0, 150),
                'kategori' => $this->request->getPost('kategori'),
                'status' => $this->request->getPost('status') ?? 'draft',
                'id_penulis' => $user_id,
                'published_at' => $this->request->getPost('status') == 'published' ? date('Y-m-d H:i:s') : null
            ];
            
            // Handle featured image upload (optional)
            $featuredImage = $this->request->getFile('featured_image');
            if ($featuredImage && $featuredImage->isValid() && !$featuredImage->hasMoved()) {
                $newName = $featuredImage->getRandomName();
                $featuredImage->move(ROOTPATH . 'public/uploads/posts', $newName);
                $postData['featured_image'] = $newName;
            }
            
            // Save to database
            if ($this->postModel->save($postData)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Post berhasil disimpan!'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal menyimpan post.'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'BlogManage::save Error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Form edit post
     */
    public function edit($id)
    {
        $user_id = $this->session->get('user_id') ?? 1;
        $post = $this->postModel->where('id_post', $id)
                               ->where('id_penulis', $user_id)
                               ->first();
        
        if (!$post) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        $data = [
            'title' => 'Edit Post - Portal Kreatif',
            'post' => $post,
            'validation' => \Config\Services::validation(),
            'session' => $this->session
        ];
        
        return view('land/blog_manage/edit', $data);
    }
    
    /**
     * Update post (JSON response untuk AJAX)
     */
    public function update($id)
    {
        $user_id = $this->session->get('id_anggota');
        
        if (!$user_id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.'
            ]);
        }
        
        // Check ownership
        $post = $this->postModel->where('id_post', $id)
                               ->where('id_penulis', $user_id)
                               ->first();
        
        if (!$post) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Post tidak ditemukan atau Anda tidak memiliki akses.'
            ]);
        }
        
        // Validation rules
        $rules = [
            'judul' => 'required|min_length[3]|max_length[255]',
            'konten' => 'required|min_length[10]',
            'kategori' => 'required|in_list[puisi,cerpen,renungan,artikel,berita]'
        ];
        
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $this->validator->getErrors()
            ]);
        }
        
        try {
            // Generate new slug if judul changed
            $newSlug = $post['slug'];
            if ($post['judul'] != $this->request->getPost('judul')) {
                $newSlug = url_title($this->request->getPost('judul'), '-', true);
                
                // Check if new slug exists
                $existing = $this->postModel->where('slug', $newSlug)
                                           ->where('id_post !=', $id)
                                           ->first();
                if ($existing) {
                    $newSlug .= '-' . time();
                }
            }
            
            // Prepare data
            $postData = [
                'id_post' => $id,
                'judul' => $this->request->getPost('judul'),
                'slug' => $newSlug,
                'konten' => $this->request->getPost('konten'),
                'excerpt' => $this->request->getPost('excerpt') ?: substr(strip_tags($this->request->getPost('konten')), 0, 150),
                'kategori' => $this->request->getPost('kategori'),
                'status' => $this->request->getPost('status') ?? 'draft',
                'published_at' => $this->request->getPost('status') == 'published' ? ($post['published_at'] ?? date('Y-m-d H:i:s')) : null
            ];
            
            // Handle featured image upload
            $featuredImage = $this->request->getFile('featured_image');
            if ($featuredImage && $featuredImage->isValid() && !$featuredImage->hasMoved()) {
                // Delete old image if exists
                if ($post['featured_image']) {
                    $oldImagePath = ROOTPATH . 'public/uploads/posts/' . $post['featured_image'];
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }
                
                $newName = $featuredImage->getRandomName();
                $featuredImage->move(ROOTPATH . 'public/uploads/posts', $newName);
                $postData['featured_image'] = $newName;
            }
            
            // Update database
            if ($this->postModel->save($postData)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Post berhasil diupdate!'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal mengupdate post.'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'BlogManage::update Error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Delete post
     */
    public function delete($id)
    {
        $user_id = $this->session->get('id_anggota');
        
        if (!$user_id) {
            return redirect()->to('auth')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        // Check ownership
        $post = $this->postModel->where('id_post', $id)
                               ->where('id_penulis', $user_id)
                               ->first();
        
        if (!$post) {
            return redirect()->to('blog-manage/posts')->with('error', 'Post tidak ditemukan.');
        }
        
        try {
            // Delete featured image if exists
            if ($post['featured_image']) {
                $imagePath = ROOTPATH . 'public/uploads/posts/' . $post['featured_image'];
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }
            }
            
            // Delete from database
            if ($this->postModel->delete($id)) {
                return redirect()->to('blog-manage/posts')->with('success', 'Post berhasil dihapus!');
            } else {
                return redirect()->to('blog-manage/posts')->with('error', 'Gagal menghapus post.');
            }
        } catch (\Exception $e) {
            log_message('error', 'BlogManage::delete Error: ' . $e->getMessage());
            return redirect()->to('blog-manage/posts')->with('error', 'Terjadi kesalahan saat menghapus post.');
        }
    }
}