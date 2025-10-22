<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PengurusModel;
use Exception;

class Pengurus extends BaseController
{
    protected $pengurusModel;

    public function __construct()
    {
        $this->pengurusModel = new PengurusModel();
    }

    /**
     * Menampilkan daftar semua pengurus dengan data anggota.
     *
     * @return string
     */
    public function index()
    {
        $data = [
            'title'       => 'Daftar Pengurus',
            'pengurus'    => [],
            'anggotaList' => [],
        ];

        try {
            // Coba ambil data dengan JOIN terlebih dahulu
            $pengurus = $this->pengurusModel->getPengurusWithAnggota();
            log_message('debug', 'Pengurus with anggota count: ' . count($pengurus));

            // Jika hasil join kosong, ambil semua data pengurus dan lengkapi manual
            if (empty($pengurus)) {
                $pengurus = $this->pengurusModel->getAllPengurus();
                log_message('debug', 'All pengurus count: ' . count($pengurus));

                foreach ($pengurus as &$item) {
                    if (!isset($item['nama_lengkap'])) {
                        $item['nama_lengkap'] = 'Data anggota tidak ditemukan';
                    }
                    if (!isset($item['id_anggota'])) {
                        $item['id_anggota'] = '-';
                    }
                    if (!isset($item['nik'])) {
                        $item['nik'] = '-';
                    }
                }
            }

            // Siapkan list anggota untuk form Tambah/Edit (auto-fill)
            $db = \Config\Database::connect();
            $data['anggotaList'] = $db->table('anggota')
                ->select('id_anggota, nama_lengkap, id_anggota, nik')
                ->orderBy('nama_lengkap', 'ASC')
                ->get()
                ->getResultArray();

            // Tambah: daftar jabatan untuk select
            $data['jabatanList'] = $db->table('jabatan')
                ->select('id_jabatan, nama_jabatan')
                ->orderBy('nama_jabatan', 'ASC')
                ->get()
                ->getResultArray();

            $data['pengurus'] = $pengurus;

            if (empty($pengurus)) {
                session()->setFlashdata('info', 'Belum ada data pengurus dalam sistem.');
            }
        } catch (Exception $e) {
            log_message('error', 'Error in Pengurus::index: ' . $e->getMessage());
            log_message('error', 'Error trace: ' . $e->getTraceAsString());
            session()->setFlashdata('error', 'Terjadi kesalahan sistem. Silakan hubungi administrator.');
        }

        return view('Pengurus/index', $data);
    }

    /**
     * Menampilkan form tambah pengurus baru.
     *
     * @return string
     */
    public function new()
    {
        $data = [
            'title' => 'Tambah Pengurus Baru',
        ];

        return view('Pengurus/new', $data);
    }

    /**
     * Menampilkan form edit pengurus.
     *
     * @param int $id
     * @return string|\CodeIgniter\HTTP\RedirectResponse
     */
    public function edit($id)
    {
        $pengurus = $this->pengurusModel->find($id);
        if (!$pengurus) {
            session()->setFlashdata('error', 'Data pengurus tidak ditemukan.');
            return redirect()->to('/pengurus');
        }

        $data = [
            'title'    => 'Edit Pengurus',
            'pengurus' => $pengurus,
        ];

        return view('Pengurus/edit', $data);
    }

    /**
     * Menampilkan detail pengurus berdasarkan ID (untuk API/AJAX).
     *
     * @param int $id
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function show($id)
    {
        $data = $this->pengurusModel->find($id);
        if (!$data) {
            return $this->failNotFound('Data pengurus tidak ditemukan.');
        }

        return $this->response->setJSON($data);
    }

    /**
     * Menyimpan data pengurus baru.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function create()
    {
        if (! $this->request->is('post')) {
            return redirect()->to('/pengurus')->with('error', 'Metode tidak diizinkan.');
        }

        $data = $this->request->getPost();

        $rules = $this->getValidationRules();

        $file = $this->request->getFile('dokumen_sk');
        $hasFile = $file && $file->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasFile) {
            $rules['dokumen_sk'] = 'uploaded[dokumen_sk]|max_size[dokumen_sk,4096]|mime_in[dokumen_sk,application/pdf]|ext_in[dokumen_sk,pdf]';
        }

        $validation = \Config\Services::validation();
        $validation->setRules($rules);
        if (!$validation->withRequest($this->request)->run($data)) {
            session()->setFlashdata('error', 'Data tidak valid: ' . implode(', ', $validation->getErrors()));
            return redirect()->back()->withInput();
        }

        // Handle file PDF (opsional)
        if ($hasFile && $file->isValid() && $file->getError() === UPLOAD_ERR_OK) {
            $uploadDir = FCPATH . 'uploads/dokumen_pengurus/';
            if (!is_dir($uploadDir)) @mkdir($uploadDir, 0775, true);
            $newName = $file->getRandomName();
            if (!$file->move($uploadDir, $newName)) {
                session()->setFlashdata('error', 'Gagal mengunggah dokumen SK.');
                return redirect()->back()->withInput();
            }
            $data['dokumen_sk'] = $newName;
        } else {
            // Kolom NOT NULL: simpan string kosong jika tidak ada file
            $data['dokumen_sk'] = '';
        }

        if ($this->pengurusModel->save($data)) {
            session()->setFlashdata('success', 'Data pengurus berhasil ditambahkan.');
            return redirect()->to('/pengurus');
        }

        session()->setFlashdata('error', 'Gagal menyimpan data pengurus.');
        return redirect()->back()->withInput();
    }

    /**
     * Mengupdate data pengurus berdasarkan ID.
     * PERBAIKAN: Hanya menggunakan POST method
     */
    public function update($id = null)
    {
        // Hanya izinkan POST
        if (!$this->request->is('post')) {
            session()->setFlashdata('error', 'Metode tidak diizinkan.');
            return redirect()->to('/pengurus');
        }

        // Ambil ID dari parameter URL atau dari POST
        $idPengurus = $id ?? $this->request->getPost('id_pengurus');
        
        if (empty($idPengurus)) {
            session()->setFlashdata('error', 'ID Pengurus tidak ditemukan.');
            return redirect()->to('/pengurus');
        }

        // Cari data pengurus
        $pengurus = $this->pengurusModel->find($idPengurus);
        if (!$pengurus) {
            session()->setFlashdata('error', 'Data pengurus tidak ditemukan.');
            return redirect()->to('/pengurus');
        }

        // Ambil semua data dari POST
        $postData = $this->request->getPost();
        
        // Siapkan data untuk update (hapus bidang)
        $dataToUpdate = [
            'id_anggota'      => $postData['id_anggota'] ?? $pengurus['id_anggota'],
            'id_jabatan'      => $postData['id_jabatan'] ?? $pengurus['id_jabatan'],
            'nama_departemen' => $postData['nama_departemen'] ?? '',
            'tingkatan'       => $postData['tingkatan'] ?? $pengurus['tingkatan'],
            'periode'         => $postData['periode'] ?? $pengurus['periode'],
            'tanggal_mulai'   => $postData['tanggal_mulai'] ?? $pengurus['tanggal_mulai'],
            'tanggal_selesai' => $postData['tanggal_selesai'] ?? '',
            'status_jabatan'  => $postData['status_jabatan'] ?? $pengurus['status_jabatan'],
            'keterangan'      => $postData['keterangan'] ?? ''
        ];

        // Aturan validasi
        $rules = $this->getValidationRules();

        // Cek file upload
        $file = $this->request->getFile('dokumen_sk');
        $hasFile = $file && $file->isValid() && $file->getError() !== UPLOAD_ERR_NO_FILE;
        
        if ($hasFile) {
            $rules['dokumen_sk'] = 'uploaded[dokumen_sk]|max_size[dokumen_sk,4096]|mime_in[dokumen_sk,application/pdf]|ext_in[dokumen_sk,pdf]';
        }

        // Validasi
        $validation = \Config\Services::validation();
        $validation->setRules($rules);
        
        if (!$validation->run($dataToUpdate)) {
            $errors = $validation->getErrors();
            session()->setFlashdata('error', 'Data tidak valid: ' . implode(', ', $errors));
            log_message('error', 'Validation errors: ' . json_encode($errors));
            return redirect()->back()->withInput();
        }

        // Handle upload file dokumen
        if ($hasFile) {
            try {
                $uploadDir = FCPATH . 'uploads/dokumen_pengurus/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }

                // Hapus file lama jika ada
                if (!empty($pengurus['dokumen_sk']) && file_exists($uploadDir . $pengurus['dokumen_sk'])) {
                    unlink($uploadDir . $pengurus['dokumen_sk']);
                }

                // Upload file baru
                $newName = $file->getRandomName();
                $file->move($uploadDir, $newName);
                $dataToUpdate['dokumen_sk'] = $newName;
                
                log_message('info', "File dokumen SK berhasil diupload: {$newName}");
            } catch (Exception $e) {
                log_message('error', 'Error uploading file: ' . $e->getMessage());
                session()->setFlashdata('error', 'Gagal mengunggah dokumen SK: ' . $e->getMessage());
                return redirect()->back()->withInput();
            }
        } else {
            // Pertahankan file lama jika tidak ada upload baru
            $dataToUpdate['dokumen_sk'] = $pengurus['dokumen_sk'];
        }

        // Update data ke database
        try {
            if ($this->pengurusModel->update($idPengurus, $dataToUpdate)) {
                log_message('info', "Data pengurus ID {$idPengurus} berhasil diupdate");
                session()->setFlashdata('success', 'Data pengurus berhasil diperbarui.');
                return redirect()->to('/pengurus');
            } else {
                log_message('error', "Gagal update pengurus ID {$idPengurus}");
                session()->setFlashdata('error', 'Gagal memperbarui data pengurus.');
                return redirect()->back()->withInput();
            }
        } catch (Exception $e) {
            log_message('error', 'Exception saat update: ' . $e->getMessage());
            session()->setFlashdata('error', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Menghapus data pengurus berdasarkan ID.
     *
     * @param int|null $id
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete($id = null)
    {
        // Terima spoofed DELETE maupun POST
        if (!$this->request->is('delete') && !$this->request->is('post')) {
            session()->setFlashdata('error', 'Metode tidak diizinkan.');
            return redirect()->to('/pengurus');
        }

        if (empty($id)) {
            session()->setFlashdata('error', 'ID Pengurus tidak ditemukan.');
            return redirect()->to('/pengurus');
        }

        $row = $this->pengurusModel->find($id);
        if (!$row) {
            session()->setFlashdata('error', 'Data pengurus tidak ditemukan.');
            return redirect()->to('/pengurus');
        }

        try {
            // Hapus dokumen jika ada
            if (!empty($row['dokumen_sk'])) {
                $path = FCPATH . 'uploads/dokumen_pengurus/' . $row['dokumen_sk'];
                if (is_file($path)) @unlink($path);
            }

            if ($this->pengurusModel->delete($id)) {
                session()->setFlashdata('success', 'Pengurus berhasil dihapus.');
            } else {
                session()->setFlashdata('error', 'Gagal menghapus pengurus.');
            }
        } catch (\Throwable $e) {
            log_message('error', 'Delete pengurus error: ' . $e->getMessage());
            session()->setFlashdata('error', 'Terjadi kesalahan saat menghapus data.');
        }

        return redirect()->to('/pengurus');
    }

    /**
     * Aturan validasi untuk data pengurus.
     *
     * @return array
     */
    private function getValidationRules(): array
    {
        return [
            'id_anggota'      => 'required|integer|is_not_unique[anggota.id_anggota]',
            'id_jabatan'      => 'required|integer|is_not_unique[jabatan.id_jabatan]',
            'tingkatan'       => 'required|in_list[Komisariat,Cabang,Pusat]',
            'periode'         => 'required|max_length[20]',
            'tanggal_mulai'   => 'required|valid_date',
            'tanggal_selesai' => 'permit_empty|valid_date',
            'status_jabatan'  => 'required|in_list[Aktif,Demisioner,Mengundurkan Diri,PAW]',
            'nama_departemen' => 'permit_empty|max_length[100]',
            'dokumen_sk'      => 'permit_empty|max_length[255]',
            'keterangan'      => 'permit_empty',
        ];
    }

    /**
     * Method untuk debugging - hapus setelah masalah teratasi.
     */
    public function test()
    {
        $testResult = $this->pengurusModel->testDatabase();

        echo "<h2>Database Test Results:</h2>";
        echo "<pre>";
        print_r($testResult);
        echo "</pre>";

        echo "<h2>Sample Data:</h2>";
        $pengurus = $this->pengurusModel->getAllPengurus();
        echo "<pre>";
        print_r($pengurus);
        echo "</pre>";
    }
}