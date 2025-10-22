<?php

namespace App\Models;

use CodeIgniter\Model;

class KaderisasiModel extends Model
{
    protected $table            = 'kaderisasi';
    protected $primaryKey       = 'id_kaderisasi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_anggota',
        'jenis_kaderisasi',
        'tahun',
        'sertifikat'
    ];

    // Dates
    protected $useTimestamps = false;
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
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Mengambil riwayat kaderisasi beserta data anggota.
     * @param int|null $id_anggota
     * @return array
     */
    public function getKaderisasiByAnggota($id_anggota = null)
    {
        $builder = $this->select('kaderisasi.*, anggota.nama_lengkap, anggota.nim')
                        ->join('anggota', 'anggota.id_anggota = kaderisasi.id_anggota');

        if ($id_anggota) {
            return $builder->where('kaderisasi.id_anggota', $id_anggota)->findAll();
        }

        return $builder->findAll();
    }
}
