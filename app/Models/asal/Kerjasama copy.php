<?php

namespace App\Models;

use CodeIgniter\Model;

class Kerjasama extends Model
{
    protected $table      = 'tbl_bentukkegiatan';  // Default ke tbl_bentukkegiatan
    protected $primaryKey = 'id';

    protected $returnType     = 'array';
    protected $allowedFields  = ['kd_kegiatan', 'nm_bentukkegiatan', 'keterangan', 'status'];

    // Mendapatkan semua data kegiatan
    public function getAllKegiatan()
    {
        return $this->findAll();
    }

    // Mendapatkan semua data dari tabel tbl_statuskerjasama
    public function getAllKerjasama()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tbl_statuskerjasama');
        $query = $builder->get();

        return $query->getResultArray();
    }
    public function deleteKerjasama($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tbl_statuskerjasama');

        return $builder->delete(['id' => $id]);  // Hapus data berdasarkan ID
    }
    public function getKerjasamaById($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tbl_statuskerjasama');
        return $builder->getWhere(['id' => $id])->getRowArray();  // Ambil data berdasarkan ID
    }

    public function updateKerjasama($id, $data)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tbl_statuskerjasama');
        return $builder->where('id', $id)->update($data);  // Update data berdasarkan ID
    }
        //tambah kan kerjasama 
        public function insertKerjasama($data)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tbl_statuskerjasama');

        return $builder->insert($data);  // Simpan data ke database
    }
    
    // ini Tentang MNitra Kriteria*****
    public function getAllKriteria()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tbl_klasifikasimitra');
        $query = $builder->get();
        
        // Tambahkan log untuk melihat hasilnya
        log_message('info', 'Kriteria: ' . print_r($query->getResultArray(), true));
    
        return $query->getResultArray();
    }
    public function insertKriteria($data)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tbl_klasifikasimitra');

        return $builder->insert($data);  // Simpan data ke database
    }


    //sumberdana
    public function getAllSumberdana()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tbl_sumberdana');
        $query = $builder->get();
        
        // Tambahkan log untuk melihat hasilnya
        log_message('info', 'Sumberdana: ' . print_r($query->getResultArray(), true));
    
        return $query->getResultArray();
    }
    public function insertSumberdana($data)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tbl_sumberdana');

        return $builder->insert($data);  // Simpan data ke database
    }
    public function deleteSumberdana($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tbl_sumberdana');

        return $builder->delete(['id' => $id]);  // Hapus data berdasarkan ID
    }
    public function updateSumberdana($id, $data)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tbl_sumberdana');
        return $builder->where('id', $id)->update($data);  // Update data berdasarkan ID
    }
    public function getSumberdanaById($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tbl_sumberdana');
        return $builder->getWhere(['id' => $id])->getRowArray(); // Ambil data berdasarkan ID
    }
    

    public function getChartData()
    {
        $query = $this->db->query("
            SELECT 
                SUM(CASE WHEN kode_kerjasama LIKE 'IA-%' THEN 1 ELSE 0 END) AS jumlah_IA,
                SUM(CASE WHEN kode_kerjasama LIKE 'MOU-%' THEN 1 ELSE 0 END) AS jumlah_MOU,
                SUM(CASE WHEN kode_kerjasama LIKE 'MOA-%' THEN 1 ELSE 0 END) AS jumlah_MOA
            FROM tbl_kerjasama
        ");

        $result = $query->getRow();

        return [
            'categories' => ['IA', 'MOU', 'MOA'],
            'series' => [
                'name' => 'Jumlah Kerjasama',
                'data' => [
                    (int) $result->jumlah_IA,
                    (int) $result->jumlah_MOU,
                    (int) $result->jumlah_MOA
                ]
            ]
        ];
    }



    // ini tentang  *****kerjasama*****repositori****
    
}
 