<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AuthModel;
use App\Models\AnggotaModel;
use CodeIgniter\Database\ConnectionInterface;

class Auth extends BaseController
{
    protected $db;
    protected $session;
    protected $authModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->session = \Config\Services::session();
        $this->authModel = new \App\Models\AuthModel();
    }

    public function index()
    {
        $data['session'] = \Config\Services::session();

        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return view('login', $data);
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // 1) Cek ke tb_user (admin/pengurus/anggota) via AuthModel
        $auth = $this->authModel->cekLogin($username, $password);

        if ($auth) {
            // Set session data for tb_user
            $sessionData = [
                'username'  => $auth['username'],
                'level'     => $auth['level'],
                'id'        => $auth['id'],
                'foto'      => $auth['foto'] ?? null,
                'logged_in' => true
            ];
            $this->session->set($sessionData);

            switch ($auth['level']) {
                case 'admin':
                    return redirect()->to('/monitorG/dashboard');
                case 'pengurus':
                    return redirect()->to('/monitorG/dashboard');
                case 'anggota':
                    // perbaiki redirect ke halaman yang tersedia
                    return redirect()->to('/monitorG/dashboard');
                default:
                    $data['session']->setFlashdata('pesan', '<div class="col-md mb-4 mb-md-0"> <div class="alert alert-danger alert-dismissible" role="alert"> <h4 class="alert-heading d-flex align-items-center"> <i class="mdi mdi-alert-circle-outline mdi-24px me-2"></i>Error!! </h4> <p> Level pengguna tidak dikenali !!!! </p> <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> </div> </div>');
                    return redirect()->to('/auth/index');
            }
        }

        // 2) Fallback: Login anggota menggunakan nik sebagai username dan nama_lengkap sebagai password
        $anggotaModel = new AnggotaModel();
        $anggota = $anggotaModel->where('nik', $username)->first();

        // validasi: password harus sama dengan nama_lengkap (case-insensitive, trim)
        $isValidAnggota = $anggota && strcasecmp(trim($password), trim($anggota['nama_lengkap'])) === 0;

        if ($isValidAnggota) {
            // Auto-sync ke tb_user agar bisa pakai mekanisme AuthModel ke depan
            try {
                $userModel = new AuthModel();
                $existingUser = $userModel->where('username', $anggota['nik'])->first();

                if (!$existingUser) {
                    $userModel->insert([
                        'username'      => $anggota['nik'],
                        'password'      => md5($anggota['nama_lengkap'] ?? ''),
                        'level'         => 'anggota',
                        'id_anggota'    => $anggota['id_anggota'] ?? null,
                        'id_komisariat' => $anggota['id_komisariat'] ?? null,
                    ]);
                } else {
                    // Akun sudah ada
                    $toUpdate = [];
                    $current_level = $existingUser['level'] ?? '';
                    if ($current_level !== 'anggota') {
                        if ($current_level !== 'admin') {
                            $toUpdate['level'] = 'anggota';
                        }
                    }
                    if (($existingUser['id_anggota'] ?? null) !== ($anggota['id_anggota'] ?? null)) {
                        $toUpdate['id_anggota'] = $anggota['id_anggota'] ?? null;
                    }
                    if (($existingUser['id_komisariat'] ?? null) !== ($anggota['id_komisariat'] ?? null)) {
                        $toUpdate['id_komisariat'] = $anggota['id_komisariat'] ?? null;
                    }
                    if (!empty($toUpdate)) {
                        $userModel->update($existingUser['id'], $toUpdate);
                    }
                }
            } catch (\Throwable $e) {
                log_message('error', 'Auto-sync anggota->tb_user gagal: ' . $e->getMessage());
            }

            $finalUser = $userModel->where('username', $anggota['nik'])->first();

            if ($finalUser) {
                $sessionData = [
                    'username'     => $finalUser['username'],
                    'level'        => $finalUser['level'],
                    'id'           => $finalUser['id'],
                    'id_anggota'   => $anggota['id_anggota'],
                    'id_komisariat'=> $anggota['id_komisariat'] ?? null, 
                    'foto'         => $anggota['foto'] ?? null,
                    'nama'         => $anggota['nama_lengkap'] ?? null,
                    'logged_in'    => true
                ];
                $this->session->set($sessionData);
                
                // Tentukan redirect berdasarkan level yang benar dari tb_user
                switch ($finalUser['level']) {
                    case 'admin':
                        return redirect()->to('/monitorG/dashboard');
                    case 'pengurus':
                        return redirect()->to('/monitorG/dashboard');
                    case 'anggota':
                        return redirect()->to('/anggota');
                    default:
                        // Level tidak dikenal
                        return redirect()->to('/anggota');
                }
            }
        }

        // Jika keduanya gagal
        $data['session']->setFlashdata('pesan', '<div class="col-md mb-4 mb-md-0"> <div class="alert alert-danger alert-dismissible" role="alert"> <h4 class="alert-heading d-flex align-items-center"> <i class="mdi mdi-alert-circle-outline mdi-24px me-2"></i>Error!! </h4> <p> Username atau Password Anda Salah !!!! </p> <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> </div> </div>');
        return redirect()->to('/auth/index');
    }

    // app/Controllers/Auth.php
public function logout()
{
    // hapus semua jejak sesi terkait user
    $this->session->remove([
        'username', 
        'level', 
        'id', 
        'foto', 
        'logged_in', 
        'id_anggota', 
        'id_komisariat', 
        'nama'
    ]);
    
    // Atau cara yang lebih pasti untuk menghancurkan semua data sesi:
    // $this->session->destroy();

    return redirect()->to('/auth/index');
}
}

