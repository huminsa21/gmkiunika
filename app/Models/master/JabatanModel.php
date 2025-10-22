<?php

namespace App\Models\Master;

use CodeIgniter\Model;

class JabatanModel extends Model
{
    protected $table            = 'jabatan';
    protected $primaryKey       = 'id_jabatan';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nama_jabatan',
        'tingkatan',
        'kategori',
        'level',
        'parent_id',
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
     * Get all jabatan with parent relationship
     */
    public function getAllWithRelations()
    {
        return $this->select('jabatan.*, 
                              parent.nama_jabatan as parent_jabatan')
                    ->join('jabatan as parent', 'parent.id_jabatan = jabatan.parent_id', 'left')
                    ->orderBy('jabatan.tingkatan', 'ASC')
                    ->orderBy('jabatan.level', 'ASC')
                    ->orderBy('jabatan.nama_jabatan', 'ASC')
                    ->findAll();
    }

    /**
     * Get single jabatan with parent relationship
     */
    public function getWithRelations($id)
    {
        return $this->select('jabatan.*, 
                              parent.nama_jabatan as parent_jabatan')
                    ->join('jabatan as parent', 'parent.id_jabatan = jabatan.parent_id', 'left')
                    ->find($id);
    }

    /**
     * Get jabatan for dropdown options
     */
    public function getForDropdown($excludeId = null)
    {
        $builder = $this->select('id_jabatan, nama_jabatan, tingkatan, level')
                        ->orderBy('tingkatan', 'ASC')
                        ->orderBy('level', 'ASC')
                        ->orderBy('nama_jabatan', 'ASC');
        
        if ($excludeId) {
            $builder->where('id_jabatan !=', $excludeId);
        }
        
        return $builder->findAll();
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