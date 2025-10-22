<?php

namespace App\Models\Master;

use CodeIgniter\Model;

class ProdiModel extends Model
{
    protected $table = 'program_studi';
    protected $primaryKey = 'id_prodi';
    protected $allowedFields = [
        'id_fakultas',
        'nama_prodi',
        'jenjang'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';

    protected $validationRules = [
        'id_fakultas' => 'required|integer',
        'nama_prodi' => 'required|max_length[150]',
        'jenjang' => 'required|in_list[S1,S2,S3,D3,D4]'
    ];

    protected $validationMessages = [
        'id_fakultas' => [
            'required' => 'Fakultas harus dipilih',
            'integer' => 'Fakultas tidak valid'
        ],
        'nama_prodi' => [
            'required' => 'Nama program studi harus diisi',
            'max_length' => 'Nama program studi maksimal 150 karakter'
        ],
        'jenjang' => [
            'required' => 'Jenjang harus dipilih',
            'in_list' => 'Jenjang harus salah satu dari: S1, S2, S3, D3, D4'
        ]
    ];

    /**
     * Get program studi dengan data fakultas, universitas, dan cabang
     * 
     * @return array
     */
    public function getProdiWithFakultas()
    {
        return $this->select('program_studi.*, fakultas.nama_fakultas, fakultas.singkatan as singkatan_fakultas, universitas.nama_universitas, universitas.singkatan as singkatan_univ, cabang.nama_cabang')
            ->join('fakultas', 'fakultas.id_fakultas = program_studi.id_fakultas')
            ->join('universitas', 'universitas.id_universitas = fakultas.id_universitas')
            ->join('cabang', 'cabang.id_cabang = universitas.id_cabang')
            ->findAll();
    }

    /**
     * Get program studi by ID dengan data relasi lengkap
     * 
     * @param int $id
     * @return array|null
     */
    public function getProdiById($id)
    {
        return $this->select('program_studi.*, fakultas.nama_fakultas, fakultas.singkatan as singkatan_fakultas, universitas.nama_universitas, universitas.singkatan as singkatan_univ, cabang.nama_cabang')
            ->join('fakultas', 'fakultas.id_fakultas = program_studi.id_fakultas')
            ->join('universitas', 'universitas.id_universitas = fakultas.id_universitas')
            ->join('cabang', 'cabang.id_cabang = universitas.id_cabang')
            ->find($id);
    }

    /**
     * Get program studi by fakultas ID
     * 
     * @param int $id_fakultas
     * @return array
     */
    public function getProdiByFakultas($id_fakultas)
    {
        return $this->where('id_fakultas', $id_fakultas)->findAll();
    }
}