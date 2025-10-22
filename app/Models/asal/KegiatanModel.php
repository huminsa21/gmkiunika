<?php

namespace App\Models;

use CodeIgniter\Model;

class KegiatanModel extends Model
{
    protected $table = 'kegiatan';            // Nama tabel di database
    protected $primaryKey = 'id';             // Primary key tabel
    protected $returnType = 'array';          // Format return data
    protected $useTimestamps = false;          // Menggunakan timestamp untuk created_at dan updated_at
    protected $createdField = 'created_at';   // Kolom created_at
    protected $updatedField = 'updated_at';   // Kolom updated_at

    // Kolom yang diizinkan untuk disimpan
    protected $allowedFields = [
        'dokumen_id', 
        'bentuk_kegiatan', 
        'nilai_kontrak', 
        'sasaran', 
        'indikator_kinerja', 
        'keterangan', 
        'created_at', 
        'updated_at'
    ];

    // Validasi input data (opsional, bisa disesuaikan dengan kebutuhan)
    protected $validationRules = [
        'dokumen_id' => 'required|integer',
        'bentuk_kegiatan' => 'required|max_length[100]',
        'nilai_kontrak' => 'permit_empty',
        'sasaran' => 'permit_empty',
        'indikator_kinerja' => 'permit_empty',
        'keterangan' => 'permit_empty'
    ];

    protected $validationMessages = [];
}
