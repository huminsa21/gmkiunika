<?php

namespace App\Models\Master;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table            = 'absensi_kegiatan';
    protected $primaryKey       = 'id_absensi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_kegiatan',
        'id_anggota',
        'status_hadir',
        'waktu_absen',
        'keterangan',
        'created_by'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Callback untuk isi otomatis created_by
    protected $beforeInsert = ['setCreatedBy'];

    protected function setCreatedBy(array $data)
    {
        if (!isset($data['data']['created_by'])) {
            $session = session();
            if ($session->has('id_anggota')) {
                $data['data']['created_by'] = $session->get('id_anggota');
            }
        }
        return $data;
    }

    /**
     * Ambil semua data absensi lengkap dengan relasi ke anggota dan kegiatan
     */
    public function getAllWithRelations()
    {
        return $this->select('
                absensi_kegiatan.*,
                anggota.nama_lengkap,
                kegiatan.nama_kegiatan
            ')
            ->join('anggota', 'anggota.id_anggota = absensi_kegiatan.id_anggota', 'left')
            ->join('kegiatan', 'kegiatan.id_kegiatan = absensi_kegiatan.id_kegiatan', 'left')
            ->orderBy('waktu_absen', 'DESC')
            ->findAll();
    }

    /**
     * Ambil absensi_kegiatan berdasarkan anggota tertentu
     */
    public function getAttendanceByMember($id_anggota)
    {
        return $this->select('
                absensi_kegiatan.*,
                anggota.nama_lengkap,
                kegiatan.nama_kegiatan
            ')
            ->join('anggota', 'anggota.id_anggota = absensi_kegiatan.id_anggota', 'left')
            ->join('kegiatan', 'kegiatan.id_kegiatan = absensi_kegiatan.id_kegiatan', 'left')
            ->where('absensi_kegiatan.id_anggota', $id_anggota)
            ->orderBy('waktu_absen', 'DESC')
            ->findAll();
    }

    /**
     * Cek apakah anggota sudah absen untuk kegiatan tertentu
     */
    public function isAlreadyAbsen($id_kegiatan, $id_anggota)
    {
        return $this->where('id_kegiatan', $id_kegiatan)
                    ->where('id_anggota', $id_anggota)
                    ->countAllResults() > 0;
    }

    /**
     * Ambil satu data absensi_kegiatan (detail)
     */
    public function getWithRelations($id)
    {
        return $this->select('
                absensi_kegiatan.*,
                anggota.nama_lengkap,
                kegiatan.nama_kegiatan
            ')
            ->join('anggota', 'anggota.id_anggota = absensi_kegiatan.id_anggota', 'left')
            ->join('kegiatan', 'kegiatan.id_kegiatan = absensi_kegiatan.id_kegiatan', 'left')
            ->find($id);
    }
}