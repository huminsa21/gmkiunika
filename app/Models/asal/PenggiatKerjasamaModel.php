<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggiatKerjasamaModel extends Model
{
    protected $table = 'penggiat_kerjasama';  // Nama tabel di database
    protected $primaryKey = 'id';             // Primary key tabel
    protected $returnType = 'array';          // Format return data
    protected $useTimestamps = false;          // Menggunakan timestamp untuk created_at dan updated_at
    protected $createdField = 'created_at';   // Kolom created_at
    protected $updatedField = 'updated_at';   // Kolom updated_at

    // Kolom yang diizinkan untuk disimpan
    protected $allowedFields = [
        'dokumen_id', 
        'nama_instansi', 
        'alamat', 
        'nama', 
        'jabatan', 
        'nama_penanggung_jawab', 
        'jabatan_penanggung_jawab', 
        'created_at', 
        'updated_at'
    ];

    // Validasi input data (opsional, bisa disesuaikan dengan kebutuhan)
    protected $validationRules = [
        'nama_instansi' => 'required|max_length[255]',
        'alamat' => 'required|max_length[255]',
        'nama' => 'required|max_length[255]',
        'jabatan' => 'required|max_length[100]',
        'nama_penanggung_jawab' => 'permit_empty',
        'jabatan_penanggung_jawab' => 'permit_empty',
        'dokumen_id' => 'required|integer'
    ];

    protected $validationMessages = [];
}
