<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\Master\JabatanModel;

class Jabatan extends BaseController
{
    protected $jabatanModel;
    protected $helpers = ['form'];

    public function __construct()
    {
        $this->jabatanModel = new JabatanModel();
    }

    /**
     * Menampilkan daftar semua jabatan.
     */
    public function index()
    {
        $data = [
            'title'   => 'Daftar Jabatan',
            'jabatan' => $this->jabatanModel->getAllWithRelations(),
            'parent_options' => $this->jabatanModel->getForDropdown(),
        ];
        return view('master/jabatan/index', $data);
    }
    
    /**
     * Menampilkan form untuk membuat jabatan baru.
     */
    public function new()
    {
        $data = [
            'title' => 'Tambah Jabatan Baru',
            'parent_options' => $this->jabatanModel->getForDropdown(),
        ];
        return view('master/jabatan/new', $data);
    }

    /**
     * Menyimpan data jabatan baru dari form.
     */
    public function create()
    {
        $rules = [
            'nama_jabatan' => 'required|min_length[3]|max_length[100]|is_unique[jabatan.nama_jabatan]',
            'tingkatan' => 'required|in_list[Pusat,Cabang,Komisariat]',
            'kategori' => 'required|in_list[Struktural,Panitia,Lainnya]',
            'level' => 'required|integer|greater_than[0]',
            'parent_id' => 'permit_empty|integer',
            'keterangan' => 'permit_empty|max_length[500]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Terdapat kesalahan pada input data.')->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();
        
        // Convert empty strings to null for foreign keys
        if (isset($data['parent_id']) && $data['parent_id'] === '') {
            $data['parent_id'] = null;
        }

        try {
            if ($this->jabatanModel->save($data)) {
                return redirect()->to(site_url('master/jabatan'))->with('success', 'Jabatan baru berhasil ditambahkan.');
            } else {
                $errors = $this->jabatanModel->errors();
                return redirect()->back()->withInput()->with('error', 'Gagal menambahkan jabatan.')->with('errors', $errors);
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan form untuk mengedit jabatan.
     */
    public function edit($id)
    {
        $jabatanData = $this->jabatanModel->find($id);
        if (!$jabatanData) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Jabatan dengan ID ' . $id . ' tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Data Jabatan',
            'jabatan' => $jabatanData,
            'parent_options' => $this->jabatanModel->getForDropdown($id), // Exclude current jabatan from parent options
        ];

        return view('master/jabatan/edit', $data);
    }

    /**
     * Mengupdate data jabatan berdasarkan ID.
     */
    public function update($id)
    {
        // Cek apakah jabatan ada
        $existing = $this->jabatanModel->find($id);
        if (!$existing) {
            return redirect()->to(site_url('master/jabatan'))->with('error', 'Data jabatan tidak ditemukan.');
        }

        $rules = [
            'nama_jabatan' => "required|min_length[3]|max_length[100]|is_unique[jabatan.nama_jabatan,id_jabatan,{$id}]",
            'tingkatan' => 'required|in_list[Pusat,Cabang,Komisariat]',
            'kategori' => 'required|in_list[Struktural,Panitia,Lainnya]',
            'level' => 'required|integer|greater_than[0]',
            'parent_id' => 'permit_empty|integer',
            'keterangan' => 'permit_empty|max_length[500]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Terdapat kesalahan pada input data.')->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost(); // Gunakan getPost() bukan getVar()
        
        // Convert empty strings to null for foreign keys
        if (isset($data['parent_id']) && $data['parent_id'] === '') {
            $data['parent_id'] = null;
        }
        
        // Prevent setting self as parent
        if (isset($data['parent_id']) && $data['parent_id'] == $id) {
            return redirect()->back()->withInput()->with('error', 'Jabatan tidak boleh menjadi parent dari dirinya sendiri.');
        }
        
        // Remove method field if exists
        unset($data['_method']);
        
        try {
            if ($this->jabatanModel->update($id, $data)) {
                return redirect()->to(site_url('master/jabatan'))->with('success', 'Data jabatan berhasil diperbarui.');
            } else {
                $errors = $this->jabatanModel->errors();
                return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data jabatan.')->with('errors', $errors);
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus jabatan berdasarkan ID.
     */
    public function delete($id)
    {
        // Debug: log ID yang diterima
        log_message('debug', 'Delete jabatan called with ID: ' . $id);
        
        $jabatan = $this->jabatanModel->find($id);
        if (!$jabatan) {
            log_message('debug', 'Jabatan not found with ID: ' . $id);
            return redirect()->to(site_url('master/jabatan'))->with('error', 'Data jabatan tidak ditemukan.');
        }
        
        // Check if this jabatan is used as parent by other jabatan
        $hasChildren = $this->jabatanModel->where('parent_id', $id)->countAllResults();
        if ($hasChildren > 0) {
            return redirect()->to(site_url('master/jabatan'))->with('error', 'Tidak dapat menghapus jabatan karena masih digunakan sebagai parent oleh jabatan lain.');
        }

        try {
            if ($this->jabatanModel->delete($id)) {
                return redirect()->to(site_url('master/jabatan'))->with('success', 'Jabatan berhasil dihapus.');
            } else {
                return redirect()->to(site_url('master/jabatan'))->with('error', 'Gagal menghapus jabatan.');
            }
        } catch (\Exception $e) {
            log_message('error', 'Error deleting jabatan: ' . $e->getMessage());
            return redirect()->to(site_url('master/jabatan'))->with('error', 'Terjadi kesalahan saat menghapus jabatan: ' . $e->getMessage());
        }
    }

    /**
     * Endpoint JSON untuk modal detail.
     */
    public function detail($id)
    {
        $row = $this->jabatanModel->getWithRelations($id);
        if (!$row) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Data jabatan tidak ditemukan'
            ]);
        }
        return $this->response->setJSON([
            'success' => true,
            'data' => $row
        ]);
    }

    /**
     * Fallback untuk resource route.
     */
    public function show($id = null)
    {
        if ($id === null) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'ID tidak valid'
            ]);
        }

        $row = $this->jabatanModel->getWithRelations($id);
        if (!$row) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Data jabatan tidak ditemukan'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => $row
        ]);
    }
}
