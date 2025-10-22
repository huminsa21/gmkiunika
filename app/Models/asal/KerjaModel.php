<?php

namespace App\Models;

use CodeIgniter\Model;

class KerjaModel extends Model
{
  protected $table = 'tbl_mitra'; // Pastikan nama tabel benar

  protected $allowedFields = [
      'id', 
      'kode_klasifikasi', 
      'nm_institusi', 
      'id_country',
      'alamat', 
      'telp', 
      'website', 
      'status'
  ]; // Pastikan kolom ini sesuai

  public function getData()
  {
      return $this->findAll(); // Mengambil semua data dari tabel
  }

  public function getKlasifikasiMitra()
  {
      return $this->db->table('tbl_klasifikasimitra')
                      ->get()
                      ->getResultArray();
  }

  public function getNegara()
  {
      return $this->db->table('tbl_negara')
                      ->get()
                      ->getResultArray();
  }

  public function getMitraData()
{
    return $this->db->table('tbl_mitra')
                    ->select('tbl_mitra.*, tbl_klasifikasimitra.nm_klasifikasi, tbl_negara.country_name')
                    ->join('tbl_klasifikasimitra', 'tbl_klasifikasimitra.kode_klasifikasi = tbl_mitra.kode_klasifikasi', 'left')
                    ->join('tbl_negara', 'tbl_negara.id_country = tbl_mitra.id_country', 'left')
                    ->orderBy('tbl_mitra.nm_institusi', 'ASC')
                    ->get()
                    ->getResultArray();
}
public function getMitraCountByStatus()
{
    $aktif = $this->where('status', 'Aktif')->countAllResults();
    $nonAktif = $this->where('status', 'Non Aktif')->countAllResults();

    return [
        'Aktif' => $aktif,
        'Non Aktif' => $nonAktif,
    ];
}
}
