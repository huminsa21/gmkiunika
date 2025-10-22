<?php

namespace App\Models;

use CodeIgniter\Model;

class UploadModel extends Model
{
    protected $table = 'uploads';            // Nama tabel di database
    protected $primaryKey = 'id';            // Primary key
    protected $allowedFields = ['filename', 'filepath', 'uploaded_at'];  // Kolom yang diizinkan untuk diisi

    // Jika perlu validasi otomatis
    protected $validationRules = [
        'filename' => 'required|max_length[255]',
        'filepath' => 'required|max_length[255]',
    ];
}
