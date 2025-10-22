<?php

namespace App\Models\Master;

use CodeIgniter\Model;

class CabangModel extends Model
{
    protected $table = 'cabang';
    protected $primaryKey = 'id_cabang';
    protected $allowedFields = [
        'nama_cabang',
        'alamat',
        'keterangan'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
    
    protected $validationRules = [
        'nama_cabang' => 'required|max_length[100]',
        'alamat' => 'permit_empty',
        'keterangan' => 'permit_empty'
    ];
    
    protected $validationMessages = [
        'nama_cabang' => [
            'required' => 'Nama cabang harus diisi',
            'max_length' => 'Nama cabang maksimal 100 karakter'
        ]
    ];

    /**
     * Get jumlah universitas per cabang
     */
    public function getCabangWithUniversitasCount()
    {
        return $this->select('cabang.*, COUNT(universitas.id_universitas) as jumlah_universitas')
            ->join('universitas', 'universitas.id_cabang = cabang.id_cabang', 'left')
            ->groupBy('cabang.id_cabang')
            ->findAll();
    }

    /**
     * Get cabang by ID dengan jumlah universitas
     */
    public function getCabangById($id)
    {
        return $this->select('cabang.*, COUNT(universitas.id_universitas) as jumlah_universitas')
            ->join('universitas', 'universitas.id_cabang = cabang.id_cabang', 'left')
            ->where('cabang.id_cabang', $id)
            ->groupBy('cabang.id_cabang')
            ->first();
    }
}
