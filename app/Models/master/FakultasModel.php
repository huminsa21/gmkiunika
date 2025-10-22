<?php

namespace App\Models\Master;

use CodeIgniter\Model;

class FakultasModel extends Model
{
    protected $table = 'fakultas';
    protected $primaryKey = 'id_fakultas';
    protected $allowedFields = [
        'id_universitas',
        'nama_fakultas',
        'singkatan'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
    
    protected $validationRules = [
        'id_universitas' => 'required|integer',
        'nama_fakultas' => 'required|max_length[150]',
        'singkatan' => 'permit_empty|max_length[50]'
    ];
    
    protected $validationMessages = [
        'id_universitas' => [
            'required' => 'Universitas harus dipilih',
            'integer' => 'Universitas tidak valid'
        ],
        'nama_fakultas' => [
            'required' => 'Nama fakultas harus diisi',
            'max_length' => 'Nama fakultas maksimal 150 karakter'
        ],
        'singkatan' => [
            'max_length' => 'Singkatan maksimal 50 karakter'
        ]
    ];

    /**
     * Get fakultas dengan data universitas dan cabang
     */
    public function getFakultasWithUniversitas()
    {
        return $this->select('fakultas.*, universitas.nama_universitas, universitas.singkatan as singkatan_univ, cabang.nama_cabang')
            ->join('universitas', 'universitas.id_universitas = fakultas.id_universitas')
            ->join('cabang', 'cabang.id_cabang = universitas.id_cabang')
            ->findAll();
    }

    /**
     * Get fakultas by ID dengan data universitas dan cabang
     */
    public function getFakultasById($id)
    {
        return $this->select('fakultas.*, universitas.nama_universitas, universitas.singkatan as singkatan_univ, cabang.nama_cabang')
            ->join('universitas', 'universitas.id_universitas = fakultas.id_universitas')
            ->join('cabang', 'cabang.id_cabang = universitas.id_cabang')
            ->find($id);
    }
}
