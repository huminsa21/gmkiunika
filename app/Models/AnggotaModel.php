<?php

namespace App\Models;

use CodeIgniter\Model;

class AnggotaModel extends Model
{
    protected $table            = 'anggota';
    protected $primaryKey       = 'id_anggota';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_lengkap',
        'nama_panggilan',
        'jenis_kelamin',
        'tempat_lahir', 
        'tanggal_lahir',
        'alamat',
        'no_telepon',
        'email',
        'foto',
        'nik',
        'angkatan',
        'id_program_studi',
        'id_fakultas',
        'id_universitas',
        'id_komisariat',
        'id_cabang',
        'status_keanggotaan',
        'keterangan',
        'created_by'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['setCreatedBy'];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Get all anggota with related data (JOIN)
     */
    public function getAllWithRelations()
    {
        return $this->select('anggota.*, 
                              program_studi.nama_prodi as program_studi,
                              fakultas.nama_fakultas as fakultas,
                              universitas.nama_universitas as universitas,
                              komisariat.nama_komisariat as komisariat,
                              cabang.nama_cabang as cabang')
                    ->join('program_studi', 'program_studi.id_prodi = anggota.id_program_studi', 'left')
                    ->join('fakultas', 'fakultas.id_fakultas = anggota.id_fakultas', 'left')
                    ->join('universitas', 'universitas.id_universitas = anggota.id_universitas', 'left')
                    ->join('komisariat', 'komisariat.id_komisariat = anggota.id_komisariat', 'left')
                    ->join('cabang', 'cabang.id_cabang = anggota.id_cabang', 'left')
                    ->findAll();
    }

    /**
     * Get single anggota with related data
     */
    public function getWithRelations($id)
    {
        return $this->select('anggota.*, 
                              program_studi.nama_prodi as program_studi,
                              fakultas.nama_fakultas as fakultas,
                              universitas.nama_universitas as universitas,
                              komisariat.nama_komisariat as komisariat,
                              cabang.nama_cabang as cabang')
                    ->join('program_studi', 'program_studi.id_prodi = anggota.id_program_studi', 'left')
                    ->join('fakultas', 'fakultas.id_fakultas = anggota.id_fakultas', 'left')
                    ->join('universitas', 'universitas.id_universitas = anggota.id_universitas', 'left')
                    ->join('komisariat', 'komisariat.id_komisariat = anggota.id_komisariat', 'left')
                    ->join('cabang', 'cabang.id_cabang = anggota.id_cabang', 'left')
                    ->find($id);
    }

    /**
     * Set created_by from session before insert
     */
    protected function setCreatedBy(array $data)
    {
        if (!isset($data['data']['created_by'])) {
            $session = session();
            if ($session->has('id_anggota')) {
                $data['data']['created_by'] = $session->get('id_anggota');
            }
        }
        return $data;
    }
}
