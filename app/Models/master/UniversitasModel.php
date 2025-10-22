<?php

namespace App\Models\Master;

use CodeIgniter\Model;

class UniversitasModel extends Model
{
    protected $table = 'universitas';
    protected $primaryKey = 'id_universitas';
    protected $allowedFields = [
        'id_cabang',
        'nama_universitas',
        'singkatan',
        'alamat'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
    
    protected $validationRules = [
        'id_cabang' => 'required|integer',
        'nama_universitas' => 'required|max_length[150]',
        'singkatan' => 'permit_empty|max_length[50]',
        'alamat' => 'permit_empty'
    ];
    
    protected $validationMessages = [
        'id_cabang' => [
            'required' => 'Cabang harus dipilih',
            'integer' => 'Cabang tidak valid'
        ],
        'nama_universitas' => [
            'required' => 'Nama universitas harus diisi',
            'max_length' => 'Nama universitas maksimal 150 karakter'
        ],
        'singkatan' => [
            'max_length' => 'Singkatan maksimal 50 karakter'
        ]
    ];

    /**
     * Get universitas dengan data cabang
     */
    public function getUniversitasWithCabang()
    {
        return $this->select('universitas.*, cabang.nama_cabang, COUNT(fakultas.id_fakultas) as jumlah_fakultas')
            ->join('cabang', 'cabang.id_cabang = universitas.id_cabang')
            ->join('fakultas', 'fakultas.id_universitas = universitas.id_universitas', 'left')
            ->groupBy('universitas.id_universitas')
            ->findAll();
    }

    /**
     * Get universitas by ID dengan data cabang
     */
    public function getUniversitasById($id)
    {
        return $this->select('universitas.*, cabang.nama_cabang, COUNT(fakultas.id_fakultas) as jumlah_fakultas')
            ->join('cabang', 'cabang.id_cabang = universitas.id_cabang')
            ->join('fakultas', 'fakultas.id_universitas = universitas.id_universitas', 'left')
            ->where('universitas.id_universitas', $id)
            ->groupBy('universitas.id_universitas')
            ->first();
    }
}
