<?php

namespace App\Models\Master;

use CodeIgniter\Model;

class KomisariatModel extends Model
{
    protected $table = 'komisariat';
    protected $primaryKey = 'id_komisariat';
    protected $allowedFields = [
        'id_universitas',
        'nama_komisariat',
        'singkatan'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
    
    protected $validationRules = [
        'id_universitas' => 'required|integer',
        'nama_komisariat' => 'required|max_length[150]',
        'singkatan' => 'permit_empty|max_length[50]'
    ];
    
    protected $validationMessages = [
        'id_universitas' => [
            'required' => 'Universitas harus dipilih',
            'integer' => 'Universitas tidak valid'
        ],
        'nama_komisariat' => [
            'required' => 'Nama komisariat harus diisi',
            'max_length' => 'Nama komisariat maksimal 150 karakter'
        ],
        'singkatan' => [
            'max_length' => 'Singkatan maksimal 50 karakter'
        ]
    ];

    /**
     * Get komisariat dengan data universitas
     */
    public function getKomisariatWithUniversitas()
    {
        return $this->select('komisariat.*, universitas.nama_universitas, universitas.singkatan as singkatan_univ, cabang.nama_cabang')
            ->join('universitas', 'universitas.id_universitas = komisariat.id_universitas')
            ->join('cabang', 'cabang.id_cabang = universitas.id_cabang')
            ->findAll();
    }

    /**
     * Get komisariat by ID dengan data universitas
     */
    public function getKomisariatById($id)
    {
        return $this->select('komisariat.*, universitas.nama_universitas, universitas.singkatan as singkatan_univ, cabang.nama_cabang')
            ->join('universitas', 'universitas.id_universitas = komisariat.id_universitas')
            ->join('cabang', 'cabang.id_cabang = universitas.id_cabang')
            ->find($id);
    }
}