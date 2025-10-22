<?php

namespace App\Models\Laporan;

use CodeIgniter\Model;
use CodeIgniter\Database\ConnectionInterface;

class LaporanModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    /**
     * Laporan Keanggotaan
     */
    public function getLaporanKeanggotaan()
    {
        $builder = $this->db->table('anggota as a');
        $builder->select('
            k.nama_komisariat,
            COUNT(a.id_anggota) as total_anggota,
            SUM(CASE WHEN a.jenis_kelamin = "L" THEN 1 ELSE 0 END) as pria,
            SUM(CASE WHEN a.jenis_kelamin = "P" THEN 1 ELSE 0 END) as wanita,
            a.status_keanggotaan
        ');
        $builder->join('komisariat as k', 'a.id_komisariat = k.id_komisariat', 'left');
        $builder->groupBy('k.nama_komisariat, a.status_keanggotaan');
        $builder->orderBy('k.nama_komisariat', 'ASC');
        
        return $builder->get()->getResultArray();
    }

    /**
     * Laporan Kepengurusan
     */
    public function getLaporanKepengurusan()
    {
        $builder = $this->db->table('pengurus as p');
        $builder->select('
            a.nama_lengkap,
            j.nama_jabatan,
            p.tanggal_mulai,
            p.tanggal_selesai,
            p.status_jabatan
        ');
        $builder->join('anggota as a', 'p.id_anggota = a.id_anggota', 'left');
        $builder->join('jabatan as j', 'p.id_jabatan = j.id_jabatan', 'left');
        $builder->where('p.status_jabatan', 'Aktif');
        $builder->orderBy('j.id_jabatan', 'ASC');
        
        return $builder->get()->getResultArray();
    }

    /**
     * Laporan Kegiatan (Tanpa anggaran_disahkan)
     */
    public function getLaporanKegiatan()
    {
        $builder = $this->db->table('kegiatan');
        $builder->select('
            id_kegiatan,
            nama_kegiatan,
            jenis_kegiatan,
            status,
            anggaran_diajukan,
            tanggal_mulai,
            tanggal_selesai
        ');
        $builder->orderBy('tanggal_mulai', 'DESC');
        
        return $builder->get()->getResultArray();
    }

    /**
     * Laporan Keuangan (PERBAIKAN: Ambil laporan terakhir yang disetujui per kegiatan)
     * Rencana dari kegiatan.anggaran_diajukan
     * Realisasi dari laporan_kegiatan.anggaran_realisasi (laporan terakhir yang disetujui)
     */
    public function getLaporanKeuangan()
    {
        // Subquery untuk mendapatkan id_laporan terakhir yang disetujui per id_kegiatan
        $subquery = $this->db->table('laporan_kegiatan')
            ->select('id_kegiatan, MAX(id_laporan) as id_laporan_terakhir')
            ->where('status_laporan', 'Disetujui')
            ->where('anggaran_realisasi IS NOT NULL')
            ->groupBy('id_kegiatan')
            ->getCompiledSelect();

        $builder = $this->db->table('laporan_kegiatan as lk');
        $builder->select('
            k.nama_kegiatan,
            k.anggaran_diajukan,
            lk.anggaran_realisasi,
            lk.sumber_dana,
            lk.keterangan_keuangan
        ');
        $builder->join('kegiatan as k', 'lk.id_kegiatan = k.id_kegiatan', 'left');
        $builder->join("($subquery) as latest", 'lk.id_laporan = latest.id_laporan_terakhir', 'inner');
        $builder->orderBy('k.nama_kegiatan', 'ASC');
        
        return $builder->get()->getResultArray();
    }

    /**
     * Laporan Evaluasi (PERBAIKAN: Ambil laporan terakhir yang disetujui per kegiatan)
     */
    public function getLaporanEvaluasi()
    {
        // Subquery untuk mendapatkan id_laporan terakhir yang disetujui per id_kegiatan
        $subquery = $this->db->table('laporan_kegiatan')
            ->select('id_kegiatan, MAX(id_laporan) as id_laporan_terakhir')
            ->where('status_laporan', 'Disetujui')
            ->where('kendala_hambatan IS NOT NULL')
            ->groupBy('id_kegiatan')
            ->getCompiledSelect();

        $builder = $this->db->table('laporan_kegiatan as lk');
        $builder->select('
            k.nama_kegiatan,
            lk.kendala_hambatan,
            lk.rekomendasi,
            lk.rating_kepuasan_panitia,
            lk.rating_kepuasan_peserta
        ');
        $builder->join('kegiatan as k', 'lk.id_kegiatan = k.id_kegiatan', 'left');
        $builder->join("($subquery) as latest", 'lk.id_laporan = latest.id_laporan_terakhir', 'inner');
        $builder->orderBy('k.nama_kegiatan', 'ASC');
        
        return $builder->get()->getResultArray();
    }

    /**
     * Laporan Partisipasi
     */
    public function getLaporanPartisipasi()
    {
        $builder = $this->db->table('panitia_kegiatan as pk');
        $builder->select('
            a.nama_lengkap,
            COUNT(pk.id_panitia_kegiatan) as jumlah_kepanitiaan,
            pk.peran
        ');
        $builder->join('anggota as a', 'pk.id_anggota = a.id_anggota', 'left');
        $builder->groupBy('a.nama_lengkap, pk.peran');
        $builder->orderBy('jumlah_kepanitiaan', 'DESC');
        
        return $builder->get()->getResultArray();
    }
}