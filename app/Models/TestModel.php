<?php

namespace App\Models;

use CodeIgniter\Model;

class TestModel extends Model
{
    protected $table = 'tbl_mitra'; // Nama tabel

    // Fungsi untuk mendapatkan data Bar Chart
    public function getBarChartData()
    {
        $query = $this->db->query("
            SELECT status,
                SUM(CASE WHEN nm_kerjasama LIKE 'Memorandum of Aggreement%' THEN 1 ELSE 0 END) AS MoA,
                SUM(CASE WHEN nm_kerjasama LIKE 'Memorandum of Understanding%' THEN 1 ELSE 0 END) AS MoU,
                SUM(CASE WHEN nm_kerjasama LIKE 'Implementation Arrangement%' THEN 1 ELSE 0 END) AS IA
            FROM dokumen
            GROUP BY status
        ");
        return $query->getResultArray();
    }

    // Fungsi untuk mendapatkan data Pie Chart
    public function getPieChartData()
    {
        $query = $this->db->query("
            SELECT nm_institusi,
                SUM(CASE WHEN status = 'Aktif' THEN 1 ELSE 0 END) AS aktif,
                SUM(CASE WHEN status = 'Tidak Aktif' THEN 1 ELSE 0 END) AS tidak_aktif
            FROM tbl_mitra
            GROUP BY nm_institusi
        ");
        return $query->getResultArray();
    }
}
