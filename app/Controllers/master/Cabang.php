<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\Master\CabangModel;

class Cabang extends BaseController
{
    protected $cabangModel;

    public function __construct()
    {
        $this->cabangModel = new CabangModel();
    }

    /**
     * Menampilkan daftar cabang
     */
    public function index()
    {
        $data = [
            'title' => 'Data Cabang',
            'cabang' => $this->cabangModel->getCabangWithUniversitasCount()
        ];

        return view('master/cabang/index', $data);
    }

    /**
     * Menampilkan form tambah cabang
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Cabang',
            'validation' => \Config\Services::validation()
        ];

        return view('master/cabang/create', $data);
    }

    /**
     * Menyimpan data cabang baru
     */
    public function store()
    {
        $rules = [
            'nama_cabang' => 'required|max_length[100]',
            'alamat' => 'permit_empty',
            'keterangan' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_cabang' => $this->request->getPost('nama_cabang'),
            'alamat' => $this->request->getPost('alamat'),
            'keterangan' => $this->request->getPost('keterangan')
        ];

        if ($this->cabangModel->insert($data)) {
            return redirect()->to('/master/cabang')->with('success', 'Data cabang berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data cabang');
    }

    /**
     * Menampilkan form edit cabang
     */
    public function edit($id)
    {
        $cabang = $this->cabangModel->find($id);

        if (!$cabang) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ]);
            }
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data cabang tidak ditemukan');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $cabang
            ]);
        }

        $data = [
            'title' => 'Edit Cabang',
            'cabang' => $cabang,
            'validation' => \Config\Services::validation()
        ];

        return view('master/cabang/edit', $data);
    }

    /**
     * Update data cabang
     */
    public function update($id)
    {
        $rules = [
            'nama_cabang' => 'required|max_length[100]',
            'alamat' => 'permit_empty',
            'keterangan' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_cabang' => $this->request->getPost('nama_cabang'),
            'alamat' => $this->request->getPost('alamat'),
            'keterangan' => $this->request->getPost('keterangan')
        ];

        if ($this->cabangModel->update($id, $data)) {
            return redirect()->to('/master/cabang')->with('success', 'Data cabang berhasil diupdate');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data cabang');
    }

    /**
     * Menghapus data cabang
     */
    public function delete($id)
    {
        // Check if cabang has universitas
        $db = \Config\Database::connect();
        $builder = $db->table('universitas');
        $count = $builder->where('id_cabang', $id)->countAllResults();

        if ($count > 0) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Cabang tidak dapat dihapus karena masih memiliki ' . $count . ' universitas terkait'
                ]);
            }
            return redirect()->back()->with('error', 'Cabang tidak dapat dihapus karena masih memiliki ' . $count . ' universitas terkait');
        }

        if ($this->cabangModel->delete($id)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Data cabang berhasil dihapus'
                ]);
            }
            return redirect()->to('/master/cabang')->with('success', 'Data cabang berhasil dihapus');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menghapus data cabang'
            ]);
        }
        return redirect()->back()->with('error', 'Gagal menghapus data cabang');
    }

    /**
     * Menampilkan detail cabang
     */
    public function show($id)
    {
        $cabang = $this->cabangModel->getCabangById($id);

        if (!$cabang) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ]);
            }
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data cabang tidak ditemukan');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $cabang
            ]);
        }

        $data = [
            'title' => 'Detail Cabang',
            'cabang' => $cabang
        ];

        return view('master/cabang/show', $data);
    }
}
