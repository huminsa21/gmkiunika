<?php

namespace App\Controllers;

use App\Models\KerjaModel;
use App\Models\DokumenModel;
use App\Models\TestModel;

class Menu extends BaseController
{
    protected $model;
    protected $dokumenModel;
    protected $testModel;

    public function __construct()
    {
        $this->model = new KerjaModel(); // Inisialisasi model Kerja
        $this->dokumenModel = new DokumenModel(); // Inisialisasi model Dokumen
        $this->testModel = new TestModel(); // Inisialisasi model Test
    }

    public function index(): string
    {
        return view('menu/dashboard');
    }

    public function dashboard()
{
    // Mengambil jumlah mitra berdasarkan status
    $mitraStatusCount = $this->model->getMitraCountByStatus();
    
    // Siapkan data untuk chart mitra
    $chartData = [
        'labels' => array_keys($mitraStatusCount),
        'data'   => array_values($mitraStatusCount),
    ];

    // Ambil data per nm_kerjasama dari model
    $kerjasamaCounts = $this->dokumenModel->getKerjasamaCounts();
    
    // Ambil data untuk Bar Chart
    $barChartData = $this->testModel->getBarChartData(); // Ubah $model menjadi $this->testModel
    $barLabels = [];
    $barSeries = [[], [], []]; // MoA, MoU, IA

    foreach ($barChartData as $row) {
        $barLabels[] = $row['status'];
        $barSeries[0][] = (int) $row['MoA'];
        $barSeries[1][] = (int) $row['MoU'];
        $barSeries[2][] = (int) $row['IA'];
    }

    // Ambil data untuk Pie Chart
    $pieChartData = $this->testModel->getPieChartData(); // Ubah $model menjadi $this->testModel
    $institusiAktif = [];
    $institusiTidakAktif = [];
    $totalAktif = 0;
    $totalTidakAktif = 0;

     // Memproses data dari query untuk institusi aktif dan tidak aktif
     foreach ($pieChartData as $row) {
        if ((int) $row['aktif'] > 0) {
            $institusiAktif[] = [
                'nama' => $row['nm_institusi'],
                'jumlah' => (int) $row['aktif']
            ];
            $totalAktif += (int) $row['aktif'];
        }
        if ((int) $row['tidak_aktif'] > 0) {
            $institusiTidakAktif[] = [
                'nama' => $row['nm_institusi'],
                'jumlah' => (int) $row['tidak_aktif']
            ];
            $totalTidakAktif += (int) $row['tidak_aktif'];
        }
    }

    // Labels untuk pie chart
    $pieLabels = ['Aktif', 'Tidak Aktif'];
    $pieSeries = [$totalAktif, $totalTidakAktif]; // Total data aktif dan tidak aktif

    // Siapkan data untuk view
    return view('menu/dashboard', [
        'chartData' => $chartData,
        // 'kerjasamaCounts' => $kerjasamaCounts,
        'barLabels' => json_encode($barLabels),
        'barSeries' => json_encode($barSeries),
        'pieLabels' => json_encode($pieLabels),
        'pieSeries' => json_encode($pieSeries),
        'institusiAktif' => json_encode($institusiAktif),
        'institusiTidakAktif' => json_encode($institusiTidakAktif),
    ]);
}

    public function mitra()
    {
        return view('kerjasama/mitra'); 
    }

    public function getMitraData()
    {
        $data = $this->model->getMitraData(); // Gunakan fungsi getData() dari model
        return $this->response->setJSON(['data' => $data]);
    }

    public function getKlasifikasiMitra()
    {
        $data = $this->model->getKlasifikasiMitra(); // Tanpa "$"
        return $this->response->setJSON($data);
    }

    public function getNegara()
    {
        $data = $this->model->getNegara(); // Tanpa "$"
        return $this->response->setJSON($data);
    }

    public function getMitraDataById($id)
{
    $data = $this->model->find($id);
    return $this->response->setJSON($data);
}



    public function saveMitra()
    {
        $data = [
            'kode_klasifikasi' => $this->request->getPost('kode_klasifikasi'),
            'nm_institusi'     => $this->request->getPost('nm_institusi'),
            'id_country'       => $this->request->getPost('id_country'),
            'alamat'           => $this->request->getPost('alamat'),
            'telp'             => $this->request->getPost('telp') ?: null, // Atur ke null jika tidak diisi
            'website'          => $this->request->getPost('website') ?: null, // Atur ke null jika tidak diisi
            'status'           => 'Aktif'  // Default status
        ];
    
        // Validasi input
        if (!$this->validate([
            'kode_klasifikasi' => 'required',
            'nm_institusi'     => 'required',
            'id_country'       => 'required',
            'alamat'           => 'required',
            'telp'             => 'permit_empty|numeric', // Ubah di sini
            'website'          => 'permit_empty|valid_url' // Ubah di sini
        ])) {
            return $this->response->setJSON([
                'status' => ResponseInterface::HTTP_BAD_REQUEST,
                'errors' => $this->validator->getErrors()
            ])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
        }
    
        // Cek hasil insert data
        try {
            if ($this->model->insert($data)) {
                return $this->response->setJSON([
                    'status'  => 200,
                    'message' => 'Data mitra berhasil ditambahkan'
                ])->setStatusCode(200);
            } else {
                return $this->response->setJSON([
                    'status'  => 500,
                    'message' => 'Gagal menyimpan data mitra'
                ])->setStatusCode(500);
            }
        } catch (\Exception $e) {
            log_message('error', $e->getMessage()); // Log error jika ada exception
            return $this->response->setJSON([
                'status'  => 500,
                'message' => 'Terjadi kesalahan saat menyimpan data.'
            ])->setStatusCode(500);
        }
    }

    public function updateMitra()
{
    $data = [
        'id'                => $this->request->getPost('id'),
        'kode_klasifikasi'  => $this->request->getPost('kode_klasifikasi'),
        'nm_institusi'      => $this->request->getPost('nm_institusi'),
        'id_country'        => $this->request->getPost('id_country'),
        'alamat'           => $this->request->getPost('alamat'),
       'telp'              => $this->request->getPost('telp') ?: null, // Atur ke null jika tidak diisi
        'website'           => $this->request->getPost('website') ?: null, // Atur ke null jika tidak diisi
    ];

    // Validasi input
    if (!$this->validate([
        'kode_klasifikasi' => 'required',
        'nm_institusi'     => 'required',
        'id_country'       => 'required',
        'alamat'           => 'required',
        'telp'             => 'permit_empty|numeric', // Ubah di sini
        'website'          => 'permit_empty|valid_url' // Ubah di sini
    ])) {
        return $this->response->setJSON([
            'status' => ResponseInterface::HTTP_BAD_REQUEST,
            'errors' => $this->validator->getErrors()
        ])->setStatusCode(ResponseInterface::HTTP_BAD_REQUEST);
    }

    try {
        if ($this->model->update($data['id'], $data)) {
            return $this->response->setJSON([
                'status'  => 200,
                'message' => 'Data mitra berhasil diperbarui'
            ])->setStatusCode(200);
        } else {
            return $this->response->setJSON([
                'status'  => 500,
                'message' => 'Gagal memperbarui data mitra'
            ])->setStatusCode(500);
        }
    } catch (\Exception $e) {
        log_message('error', $e->getMessage());
        return $this->response->setJSON([
            'status'  => 500,
            'message' => 'Terjadi kesalahan saat memperbarui data.'
        ])->setStatusCode(500);
    }
}

public function deleteMitra($id)
{
    try {
        if ($this->model->delete($id)) {
            return $this->response->setJSON([
                'status'  => 200,
                'message' => 'Data mitra berhasil dihapus'
            ])->setStatusCode(200);
        } else {
            return $this->response->setJSON([
                'status'  => 500,
                'message' => 'Gagal menghapus data mitra'
            ])->setStatusCode(500);
        }
    } catch (\Exception $e) {
        log_message('error', $e->getMessage());
        return $this->response->setJSON([
            'status'  => 500,
            'message' => 'Terjadi kesalahan saat menghapus data.'
        ])->setStatusCode(500);
    }
}

    
}
