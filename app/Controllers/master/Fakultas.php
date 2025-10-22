<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\Master\FakultasModel;
use App\Models\Master\UniversitasModel;

class Fakultas extends BaseController
{
    protected $fakultasModel;
    protected $universitasModel;

    public function __construct()
    {
        $this->fakultasModel = new FakultasModel();
        $this->universitasModel = new UniversitasModel();
    }

    /**
     * Menampilkan daftar fakultas
     */
    public function index()
    {
        $data = [
            'title' => 'Data Fakultas',
            'fakultas' => $this->fakultasModel->getFakultasWithUniversitas(),
            'universitas' => $this->universitasModel->getUniversitasWithCabang()
        ];

        return view('master/fakultas/index', $data);
    }

    /**
     * Menampilkan form tambah fakultas
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Fakultas',
            'universitas' => $this->universitasModel->getUniversitasWithCabang(),
            'validation' => \Config\Services::validation()
        ];

        return view('master/fakultas/create', $data);
    }

    /**
     * Menyimpan data fakultas baru
     */
    public function store()
    {
        $rules = [
            'id_universitas' => 'required|integer',
            'nama_fakultas' => 'required|max_length[150]',
            'singkatan' => 'permit_empty|max_length[50]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_universitas' => $this->request->getPost('id_universitas'),
            'nama_fakultas' => $this->request->getPost('nama_fakultas'),
            'singkatan' => $this->request->getPost('singkatan')
        ];

        if ($this->fakultasModel->insert($data)) {
            return redirect()->to('/master/fakultas')->with('success', 'Data fakultas berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data fakultas');
    }

    /**
     * Menampilkan form edit fakultas
     */
    public function edit($id)
    {
        $fakultas = $this->fakultasModel->find($id);

        if (!$fakultas) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ]);
            }
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data fakultas tidak ditemukan');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $fakultas
            ]);
        }

        $data = [
            'title' => 'Edit Fakultas',
            'fakultas' => $fakultas,
            'universitas' => $this->universitasModel->getUniversitasWithCabang(),
            'validation' => \Config\Services::validation()
        ];

        return view('master/fakultas/edit', $data);
    }

    /**
     * Update data fakultas
     */
    public function update($id)
    {
        $rules = [
            'id_universitas' => 'required|integer',
            'nama_fakultas' => 'required|max_length[150]',
            'singkatan' => 'permit_empty|max_length[50]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_universitas' => $this->request->getPost('id_universitas'),
            'nama_fakultas' => $this->request->getPost('nama_fakultas'),
            'singkatan' => $this->request->getPost('singkatan')
        ];

        if ($this->fakultasModel->update($id, $data)) {
            return redirect()->to('/master/fakultas')->with('success', 'Data fakultas berhasil diupdate');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data fakultas');
    }

    /**
     * Menghapus data fakultas
     */
    public function delete($id)
    {
        if ($this->fakultasModel->delete($id)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Data fakultas berhasil dihapus'
                ]);
            }
            return redirect()->to('/master/fakultas')->with('success', 'Data fakultas berhasil dihapus');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menghapus data fakultas'
            ]);
        }
        return redirect()->back()->with('error', 'Gagal menghapus data fakultas');
    }

    /**
     * Menampilkan detail fakultas
     */
    public function show($id)
    {
        $fakultas = $this->fakultasModel->getFakultasById($id);

        if (!$fakultas) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ]);
            }
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data fakultas tidak ditemukan');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $fakultas
            ]);
        }

        $data = [
            'title' => 'Detail Fakultas',
            'fakultas' => $fakultas
        ];

        return view('master/fakultas/show', $data);
    }
}