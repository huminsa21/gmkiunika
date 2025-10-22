<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\Master\KomisariatModel;
use App\Models\Master\UniversitasModel;

class Komisariat extends BaseController
{
    protected $komisariatModel;
    protected $universitasModel;

    public function __construct()
    {
        $this->komisariatModel = new KomisariatModel();
        $this->universitasModel = new UniversitasModel();
    }

    /**
     * Menampilkan daftar komisariat
     */
    public function index()
    {
        $data = [
            'title' => 'Data Komisariat',
            'komisariat' => $this->komisariatModel->getKomisariatWithUniversitas(),
            'universitas' => $this->universitasModel->getUniversitasWithCabang()
        ];

        return view('master/komisariat/index', $data);
    }

    /**
     * Menampilkan form tambah komisariat
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Komisariat',
            'universitas' => $this->universitasModel->getUniversitasWithCabang(),
            'validation' => \Config\Services::validation()
        ];

        return view('master/komisariat/create', $data);
    }

    /**
     * Menyimpan data komisariat baru
     */
    public function store()
    {
        $rules = [
            'id_universitas' => 'required|integer',
            'nama_komisariat' => 'required|max_length[150]',
            'singkatan' => 'permit_empty|max_length[50]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_universitas' => $this->request->getPost('id_universitas'),
            'nama_komisariat' => $this->request->getPost('nama_komisariat'),
            'singkatan' => $this->request->getPost('singkatan')
        ];

        if ($this->komisariatModel->insert($data)) {
            return redirect()->to('/master/komisariat')->with('success', 'Data komisariat berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data komisariat');
    }

    /**
     * Menampilkan form edit komisariat
     */
    public function edit($id)
    {
        $komisariat = $this->komisariatModel->find($id);

        if (!$komisariat) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ]);
            }
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data komisariat tidak ditemukan');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $komisariat
            ]);
        }

        $data = [
            'title' => 'Edit Komisariat',
            'komisariat' => $komisariat,
            'universitas' => $this->universitasModel->getUniversitasWithCabang(),
            'validation' => \Config\Services::validation()
        ];

        return view('master/komisariat/edit', $data);
    }

    /**
     * Update data komisariat
     */
    public function update($id)
    {
        $rules = [
            'id_universitas' => 'required|integer',
            'nama_komisariat' => 'required|max_length[150]',
            'singkatan' => 'permit_empty|max_length[50]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_universitas' => $this->request->getPost('id_universitas'),
            'nama_komisariat' => $this->request->getPost('nama_komisariat'),
            'singkatan' => $this->request->getPost('singkatan')
        ];

        if ($this->komisariatModel->update($id, $data)) {
            return redirect()->to('/master/komisariat')->with('success', 'Data komisariat berhasil diupdate');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data komisariat');
    }

    /**
     * Menghapus data komisariat
     */
    public function delete($id)
    {
        if ($this->komisariatModel->delete($id)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Data komisariat berhasil dihapus'
                ]);
            }
            return redirect()->to('/master/komisariat')->with('success', 'Data komisariat berhasil dihapus');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menghapus data komisariat'
            ]);
        }
        return redirect()->back()->with('error', 'Gagal menghapus data komisariat');
    }

    /**
     * Menampilkan detail komisariat
     */
    public function show($id)
    {
        $komisariat = $this->komisariatModel->getKomisariatById($id);

        if (!$komisariat) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ]);
            }
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data komisariat tidak ditemukan');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $komisariat
            ]);
        }

        $data = [
            'title' => 'Detail Komisariat',
            'komisariat' => $komisariat
        ];

        return view('master/komisariat/show', $data);
    }
}