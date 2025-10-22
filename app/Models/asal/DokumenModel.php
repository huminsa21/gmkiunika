<?php

namespace App\Models;

use CodeIgniter\Model;

class DokumenModel extends Model
{
    protected $table = 'dokumen';            // Nama tabel di database
    protected $primaryKey = 'id';            // Primary key tabel
    protected $returnType = 'array';         // Format return data
    protected $useTimestamps = true;         // Menggunakan timestamp untuk created_at dan updated_at
    protected $createdField = 'created_at';  // Kolom created_at
    protected $updatedField = 'updated_at';  // Kolom updated_at

    // Kolom yang diizinkan untuk disimpan
    protected $allowedFields = [
        'nm_kerjasama',
        'nomor_dokumen', 
        'judul_kerjasama', 
        'deskripsi', 
        'status', 
        'tanggal_awal', 
        'tanggal_akhir', 
        'alokasi_anggaran', 
        'nilai_pendapatan', 
        'dokumen', 
        'created_at',
        'updated_at'
    ];

    // Validasi input data (opsional, bisa disesuaikan dengan kebutuhan)
    protected $validationRules = [
    'nm_kerjasama' => 'required|max_length[255]',
      'nomor_dokumen' => 'required|max_length[100]',
      'judul_kerjasama' => 'required|max_length[255]',
      'deskripsi' => 'permit_empty',
      'status' => 'required|max_length[50]',
      'tanggal_awal' => 'required|valid_date',
      'tanggal_akhir' => 'required|valid_date',
      'alokasi_anggaran' => 'permit_empty',
      'nilai_pendapatan' => 'permit_empty',
      'dokumen' => 'required|max_length[255]'
  ];

  public function getDokumenWithPenggiat()
    {
        return $this->select('dokumen.*, penggiat_kerjasama.nama_instansi')
                    ->join('penggiat_kerjasama', 'dokumen.id = penggiat_kerjasama.dokumen_id', 'left')
                    ->groupBy('dokumen.id')
                    ->findAll();
    }
    public function getKerjasamaCounts()
    {
        $query = $this->db->query("
              SELECT s.nm_kerjasama, COUNT(d.nm_kerjasama) AS total
        FROM tbl_bentukkerjasasama s
        LEFT JOIN dokumen d ON s.nm_kerjasama = d.nm_kerjasama
        GROUP BY s.nm_kerjasama
        ");
    
        return $query->getResultArray(); // Mengembalikan hasil dalam format array asosiatif
    }
    
    protected $validationMessages = [];
}
