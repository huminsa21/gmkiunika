<?php

namespace App\Models\Master;

use CodeIgniter\Model; 

class KegiatanModel extends Model
{
    protected $table            = 'kegiatan';
    protected $primaryKey       = 'id_kegiatan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_kegiatan',
        'deskripsi',
        'jenis_kegiatan',      // ✅ Field ini HARUS ada
        'lokasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'anggaran_diajukan',
        'anggaran_disahkan',
        'id_penanggung_jawab',
        'status',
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
     * Get all kegiatan with ordering + penanggung jawab
     */
    public function getAllWithRelations()
    {
        return $this->select(
                        'kegiatan.*,
                         anggota.nama_lengkap AS penanggung_jawab_nama,
                         anggota.nik AS penanggung_jawab_nik,
                         jabatan.nama_jabatan AS penanggung_jawab_jabatan'
                    )
                    ->join('pengurus', 'pengurus.id_pengurus = kegiatan.id_penanggung_jawab', 'left')
                    ->join('anggota', 'anggota.id_anggota = pengurus.id_anggota', 'left')
                    ->join('jabatan', 'jabatan.id_jabatan = pengurus.id_jabatan', 'left')
                    ->orderBy('tanggal_mulai', 'DESC')
                    ->orderBy('nama_kegiatan', 'ASC')
                    ->findAll();
    }

    /**
     * Get single kegiatan + penanggung jawab
     */
    public function getWithRelations($id)
    {
        return $this->select(
                        'kegiatan.*,
                         anggota.nama_lengkap AS penanggung_jawab_nama,
                         anggota.nik AS penanggung_jawab_nik,
                         jabatan.nama_jabatan AS penanggung_jawab_jabatan'
                    )
                    ->join('pengurus', 'pengurus.id_pengurus = kegiatan.id_penanggung_jawab', 'left')
                    ->join('anggota', 'anggota.id_anggota = pengurus.id_anggota', 'left')
                    ->join('jabatan', 'jabatan.id_jabatan = pengurus.id_jabatan', 'left')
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
