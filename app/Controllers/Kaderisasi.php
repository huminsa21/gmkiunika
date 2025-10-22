<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KaderisasiModel;

class Kaderisasi extends BaseController
{
    protected $kaderisasiModel;

    public function __construct()
    {
        $this->kaderisasiModel = new KaderisasiModel();
    }

    /**
     * Menampilkan semua riwayat kaderisasi.
     */
    public function index()
    {
        $data = [
            'title' => 'Riwayat Kaderisasi',
            'kaderisasi' => $this->kaderisasiModel->getKaderisasiByAnggota()
        ];
        return $this->response->setJSON($data);
    }
    
    /**
     * Menampilkan riwayat kaderisasi untuk anggota tertentu.
     */
    public function showByAnggota($id_anggota)
    {
        $data = $this->kaderisasiModel->getKaderisasiByAnggota($id_anggota);
        if (empty($data)) {
             return $this->failNotFound('Tidak ada riwayat kaderisasi untuk anggota ini.');
        }
        return $this->response->setJSON($data);
    }


    /**
     * Menyimpan data kaderisasi baru.
     */
    public function create()
    {
        $data = $this->request->getPost();
        
        // TODO: Validasi data input.
        
        // Handle upload file sertifikat
        $sertifikat = $this->request->getFile('sertifikat');
        if ($sertifikat && $sertifikat->isValid() && !$sertifikat->hasMoved()) {
            $newName = $sertifikat->getRandomName();
            $sertifikat->move(WRITEPATH . 'uploads/sertifikat', $newName);
            $data['sertifikat'] = $newName;
        }

        if ($this->kaderisasiModel->save($data)) {
            return $this->respondCreated(['message' => 'Riwayat kaderisasi berhasil ditambahkan.']);
        } else {
            return $this->fail($this->kaderisasiModel->errors());
        }
    }

    /**
     * Mengupdate data kaderisasi.
     */
    public function update($id)
    {
        if (!$this->kaderisasiModel->find($id)) {
            return $this->failNotFound('Data kaderisasi tidak ditemukan.');
        }

        $data = $this->request->getRawInput();
        
        // TODO: Validasi data input.

        if ($this->kaderisasiModel->update($id, $data)) {
            return $this->respond(['message' => 'Data kaderisasi berhasil diperbarui.']);
        } else {
            return $this->fail($this->kaderisasiModel->errors());
        }
    }

    /**
     * Menghapus data kaderisasi.
     */
    public function delete($id)
    {
        if (!$this->kaderisasiModel->find($id)) {
            return $this->failNotFound('Data kaderisasi tidak ditemukan.');
        }

        if ($this->kaderisasiModel->delete($id)) {
            return $this->respondDeleted(['message' => 'Data kaderisasi berhasil dihapus.']);
        } else {
            return $this->fail('Gagal menghapus data kaderisasi.');
        }
    }
}
