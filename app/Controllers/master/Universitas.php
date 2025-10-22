<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\Master\UniversitasModel;
use App\Models\Master\CabangModel;

class Universitas extends BaseController
{
    protected $universitasModel;
    protected $cabangModel;

    public function __construct()
    {
        $this->universitasModel = new UniversitasModel();
        $this->cabangModel = new CabangModel();
    }

    /**
     * Menampilkan daftar universitas
     */
    public function index()
    {
        $data = [
            'title' => 'Data Universitas',
            'universitas' => $this->universitasModel->getUniversitasWithCabang(),
            'cabang' => $this->cabangModel->findAll()
        ];

        return view('master/universitas/index', $data);
    }

    /**
     * Menampilkan form tambah universitas
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Universitas',
            'cabang' => $this->cabangModel->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('master/universitas/create', $data);
    }

    /**
     * Menyimpan data universitas baru
     */
    public function store()
    {
        $rules = [
            'id_cabang' => 'required|integer',
            'nama_universitas' => 'required|max_length[150]',
            'singkatan' => 'permit_empty|max_length[50]',
            'alamat' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_cabang' => $this->request->getPost('id_cabang'),
            'nama_universitas' => $this->request->getPost('nama_universitas'),
            'singkatan' => $this->request->getPost('singkatan'),
            'alamat' => $this->request->getPost('alamat')
        ];

        if ($this->universitasModel->insert($data)) {
            return redirect()->to('/master/universitas')->with('success', 'Data universitas berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data universitas');
    }

    /**
     * Menampilkan form edit universitas
     */
    public function edit($id)
    {
        $universitas = $this->universitasModel->find($id);

        if (!$universitas) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ]);
            }
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data universitas tidak ditemukan');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $universitas
            ]);
        }

        $data = [
            'title' => 'Edit Universitas',
            'universitas' => $universitas,
            'cabang' => $this->cabangModel->findAll(),
            'validation' => \Config\Services::validation()
        ];

        return view('master/universitas/edit', $data);
    }

    /**
     * Update data universitas
     */
    public function update($id)
    {
        $rules = [
            'id_cabang' => 'required|integer',
            'nama_universitas' => 'required|max_length[150]',
            'singkatan' => 'permit_empty|max_length[50]',
            'alamat' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_cabang' => $this->request->getPost('id_cabang'),
            'nama_universitas' => $this->request->getPost('nama_universitas'),
            'singkatan' => $this->request->getPost('singkatan'),
            'alamat' => $this->request->getPost('alamat')
        ];

        if ($this->universitasModel->update($id, $data)) {
            return redirect()->to('/master/universitas')->with('success', 'Data universitas berhasil diupdate');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data universitas');
    }

    /**
     * Menghapus data universitas
     */
    public function delete($id)
    {
        // Check if universitas has fakultas
        $db = \Config\Database::connect();
        $builder = $db->table('fakultas');
        $count = $builder->where('id_universitas', $id)->countAllResults();

        if ($count > 0) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Universitas tidak dapat dihapus karena masih memiliki ' . $count . ' fakultas terkait'
                ]);
            }
            return redirect()->back()->with('error', 'Universitas tidak dapat dihapus karena masih memiliki ' . $count . ' fakultas terkait');
        }

        if ($this->universitasModel->delete($id)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Data universitas berhasil dihapus'
                ]);
            }
            return redirect()->to('/master/universitas')->with('success', 'Data universitas berhasil dihapus');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menghapus data universitas'
            ]);
        }
        return redirect()->back()->with('error', 'Gagal menghapus data universitas');
    }

    /**
     * Menampilkan detail universitas (opsional)
     */
    public function show($id)
    {
        $universitas = $this->universitasModel->getUniversitasById($id);

        if (!$universitas) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ]);
            }
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data universitas tidak ditemukan');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $universitas
            ]);
        }

        $data = [
            'title' => 'Detail Universitas',
            'universitas' => $universitas
        ];

        return view('master/universitas/show', $data);
    }
}
