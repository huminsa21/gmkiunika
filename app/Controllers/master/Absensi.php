<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\Master\AbsensiModel;
use App\Models\Master\KegiatanModel;
use App\Models\AnggotaModel;

class Absensi extends BaseController
{
    protected $absensiModel;
    protected $kegiatanModel;
    protected $anggotaModel;
    protected $db;

    public function __construct()
    {
        $this->absensiModel  = new AbsensiModel();
        $this->kegiatanModel = new KegiatanModel();
        $this->anggotaModel  = new AnggotaModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        // Cek level user, hanya admin yang bisa melihat semua daftar
        if (session()->get('level') != 'admin') {
            return redirect()->to('/master/absensi/myAttendance')->with('info', 'Anda dialihkan ke halaman absensi pribadi.');
        }

        $data['title'] = 'Daftar Absensi';
        $data['absensi'] = $this->absensiModel->getAllWithRelations();
        
        // Ambil daftar kegiatan untuk filter
        $data['kegiatan_list'] = $this->kegiatanModel->findAll();
        
        return view('master/absensi/absensi', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Isi Absensi',
            'kegiatan' => $this->kegiatanModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        return view('master/absensi/create', $data);
    }

    public function store()
    {
        // Validasi input form
        $validationRules = [
            'id_kegiatan'   => 'required|numeric',
            'status_hadir'  => 'required|in_list[hadir,izin,alfa]',
            'keterangan'    => 'max_length[500]'
        ];

        if (!$this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = session()->get('username');
        $id_kegiatan = $this->request->getPost('id_kegiatan');

        // VALIDASI 1: Gunakan JOIN query untuk mendapatkan data lengkap user + anggota
        $userAnggota = $this->db->query("
            SELECT u.id_anggota, u.username, u.level, 
                   a.nama_lengkap, a.email, a.status_keanggotaan
            FROM tb_user u 
            JOIN anggota a ON u.id_anggota = a.id_anggota
            WHERE u.username = ?
        ", [$username])->getRowArray();

        if (!$userAnggota) {
            return redirect()->back()->withInput()
                ->with('error', 'Akun Anda tidak terhubung dengan data anggota. Silakan hubungi administrator.');
        }

        $id_anggota = $userAnggota['id_anggota'];

        // VALIDASI 2: Cek apakah kegiatan exists
        $kegiatan = $this->kegiatanModel->find($id_kegiatan);
        if (!$kegiatan) {
            return redirect()->back()->withInput()->with('error', 'Kegiatan tidak ditemukan.');
        }

        // VALIDASI 3: Cek duplikasi absensi menggunakan query
        $sudahAbsen = $this->db->query("
            SELECT COUNT(*) as total
            FROM absensi_kegiatan 
            WHERE id_kegiatan = ? AND id_anggota = ?
        ", [$id_kegiatan, $id_anggota])->getRow()->total;

        if ($sudahAbsen > 0) {
            return redirect()->back()->withInput()
                ->with('error', 'Anda sudah melakukan absensi untuk kegiatan ini.');
        }

        // Simpan data absensi
        try {
            $this->db->table('absensi_kegiatan')->insert([
                'id_kegiatan'   => $id_kegiatan,
                'id_anggota'    => $id_anggota,
                'status_hadir'  => $this->request->getPost('status_hadir'),
                'waktu_absen'   => date('Y-m-d H:i:s'),
                'keterangan'    => $this->request->getPost('keterangan'),
                'created_at'    => date('Y-m-d H:i:s')
            ]);

            if ($this->db->affectedRows() > 0) {
                return redirect()->to('/master/absensi/myAttendance')
                    ->with('success', "Absensi berhasil dicatat! Terima kasih {$userAnggota['nama_lengkap']}");
            } else {
                throw new \Exception('Gagal menyimpan data absensi');
            }
        } catch (\Exception $e) {
            log_message('error', 'Exception saat menyimpan absensi: ' . $e->getMessage());
            return redirect()->back()->withInput()
                ->with('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
        }
    }

    // Method untuk anggota melihat absensi mereka sendiri
    public function myAttendance()
    {
        $username = session()->get('username');

        // Gunakan JOIN query untuk mendapatkan id_anggota
        $userAnggota = $this->db->query("
            SELECT u.id_anggota, u.username, u.level, 
                   a.nama_lengkap, a.email, a.status_keanggotaan
            FROM tb_user u 
            JOIN anggota a ON u.id_anggota = a.id_anggota
            WHERE u.username = ?
        ", [$username])->getRowArray();

        if (!$userAnggota) {
            return redirect()->to('/monitorG/dashboard')
                ->with('error', 'Akun Anda tidak terhubung dengan data anggota. Silakan hubungi administrator.');
        }

        $id_anggota = $userAnggota['id_anggota'];
        session()->set('id_anggota', $id_anggota);

        $data = [
            'title' => 'Absensi Saya',
            'absensi' => $this->absensiModel->getAttendanceByMember($id_anggota),
            'nama_anggota' => $userAnggota['nama_lengkap'],
            'user_data' => $userAnggota
        ];

        return view('master/absensi/absensi_anggota', $data);
    }
}