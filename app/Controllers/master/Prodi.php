<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\Master\ProdiModel;
use App\Models\Master\FakultasModel;

class Prodi extends BaseController
{
    protected $prodiModel;
    protected $fakultasModel;

    public function __construct()
    {
        $this->prodiModel = new ProdiModel();
        $this->fakultasModel = new FakultasModel();
    }

    /**
     * Menampilkan daftar program studi
     */
    public function index()
    {
        $data = [
            'title' => 'Data Program Studi',
            'program_studi' => $this->prodiModel->getProdiWithFakultas(),
            'fakultas' => $this->fakultasModel->getFakultasWithUniversitas()
        ];

        return view('master/program_studi/index', $data);
    }

    /**
     * Menampilkan form tambah program studi
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Program Studi',
            'fakultas' => $this->fakultasModel->getFakultasWithUniversitas(),
            'validation' => \Config\Services::validation()
        ];

        return view('master/program_studi/create', $data);
    }

    /**
     * Menyimpan data program studi baru
     */
    public function store()
    {
        $rules = [
            'id_fakultas' => 'required|integer',
            'nama_prodi' => 'required|max_length[150]',
            'jenjang' => 'required|in_list[S1,S2,S3,D3,D4]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_fakultas' => $this->request->getPost('id_fakultas'),
            'nama_prodi' => $this->request->getPost('nama_prodi'),
            'jenjang' => $this->request->getPost('jenjang')
        ];

        if ($this->prodiModel->insert($data)) {
            return redirect()->to('/master/program-studi')->with('success', 'Data program studi berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan data program studi');
    }

    /**
     * Menampilkan form edit program studi
     */
    public function edit($id)
    {
        $prodi = $this->prodiModel->find($id);

        if (!$prodi) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ]);
            }
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data program studi tidak ditemukan');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $prodi
            ]);
        }

        $data = [
            'title' => 'Edit Program Studi',
            'prodi' => $prodi,
            'fakultas' => $this->fakultasModel->getFakultasWithUniversitas(),
            'validation' => \Config\Services::validation()
        ];

        return view('master/program_studi/edit', $data);
    }

    /**
     * Update data program studi
     */
    public function update($id)
    {
        $rules = [
            'id_fakultas' => 'required|integer',
            'nama_prodi' => 'required|max_length[150]',
            'jenjang' => 'required|in_list[S1,S2,S3,D3,D4]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'id_fakultas' => $this->request->getPost('id_fakultas'),
            'nama_prodi' => $this->request->getPost('nama_prodi'),
            'jenjang' => $this->request->getPost('jenjang')
        ];

        if ($this->prodiModel->update($id, $data)) {
            return redirect()->to('/master/program-studi')->with('success', 'Data program studi berhasil diupdate');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data program studi');
    }

    /**
     * Menghapus data program studi
     */
    public function delete($id)
    {
        if ($this->prodiModel->delete($id)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Data program studi berhasil dihapus'
                ]);
            }
            return redirect()->to('/master/program-studi')->with('success', 'Data program studi berhasil dihapus');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menghapus data program studi'
            ]);
        }
        return redirect()->back()->with('error', 'Gagal menghapus data program studi');
    }

    /**
     * Menampilkan detail program studi
     */
    public function show($id)
    {
        $prodi = $this->prodiModel->getProdiById($id);

        if (!$prodi) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data tidak ditemukan'
                ]);
            }
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data program studi tidak ditemukan');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $prodi
            ]);
        }

        $data = [
            'title' => 'Detail Program Studi',
            'prodi' => $prodi
        ];

        return view('master/program_studi/show', $data);
    }
}
