<?php

namespace App\Models;

use CodeIgniter\Model;

class RepositoriModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    // Fungsi untuk mendapatkan data dari join ketiga tabel (Umum untuk semua kerjasama)
    public function getAllKerjasama()
    {
        $builder = $this->db->table('tbl_kerjasama');
        $builder->select(
            'tbl_kerjasama.id_kerjasama, tbl_kerjasama.kode_kerjasama, tbl_kerjasama.judul_kerjasama, 
             tbl_kerjasama.tgl_mulai, tbl_kerjasama.tgl_akhir, tbl_kerjasama.filename, 
             tbl_kerjasama.upload_at, tbl_mitra.nm_institusi, tbl_mitra.status, 
             tbl_kegiatan.nama_kegiatan, tbl_kegiatan.sasaran'
        );
        $builder->join('tbl_mitra', 'tbl_kerjasama.id_kerjasama = tbl_mitra.id_mitra', 'left');
        $builder->join('tbl_kegiatan', 'tbl_kerjasama.id_kerjasama = tbl_kegiatan.id_kegiatan', 'left');
        
        return $builder->get()->getResultArray();
    }

    // Fungsi untuk mendapatkan data MoU
    public function getAllMou()
    {
        $builder = $this->db->table('tbl_kerjasama');
        $builder->select(
            'tbl_kerjasama.id_kerjasama, tbl_kerjasama.kode_kerjasama, tbl_kerjasama.judul_kerjasama, 
             tbl_kerjasama.tgl_mulai, tbl_kerjasama.tgl_akhir, tbl_kerjasama.filename, 
             tbl_kerjasama.upload_at, tbl_mitra.nm_institusi, tbl_mitra.status, 
             tbl_kegiatan.nama_kegiatan, tbl_kegiatan.sasaran'
        );
        $builder->join('tbl_mitra', 'tbl_kerjasama.id_kerjasama = tbl_mitra.id_mitra', 'left');
        $builder->join('tbl_kegiatan', 'tbl_kerjasama.id_kerjasama = tbl_kegiatan.id_kegiatan', 'left');
        
        // Filter untuk mendapatkan data yang dimulai dengan 'MoU-' pada kode_kerjasama
        $builder->like('tbl_kerjasama.kode_kerjasama', 'MoU-', 'after');
        
        return $builder->get()->getResultArray();
    }

    // Fungsi untuk mendapatkan data MoA
    public function getAllMoa()
    {
        $builder = $this->db->table('tbl_kerjasama');
        $builder->select(
            'tbl_kerjasama.id_kerjasama, tbl_kerjasama.kode_kerjasama, tbl_kerjasama.judul_kerjasama, 
             tbl_kerjasama.tgl_mulai, tbl_kerjasama.tgl_akhir, tbl_kerjasama.filename, 
             tbl_kerjasama.upload_at, tbl_mitra.nm_institusi, tbl_mitra.status, 
             tbl_kegiatan.nama_kegiatan, tbl_kegiatan.sasaran'
        );
        $builder->join('tbl_mitra', 'tbl_kerjasama.id_kerjasama = tbl_mitra.id_mitra', 'left');
        $builder->join('tbl_kegiatan', 'tbl_kerjasama.id_kerjasama = tbl_kegiatan.id_kegiatan', 'left');
        
        // Filter untuk mendapatkan data yang dimulai dengan 'MoA-' pada kode_kerjasama
        $builder->like('tbl_kerjasama.kode_kerjasama', 'MoA-', 'after');
        
        return $builder->get()->getResultArray();
    }
    // Fungsi untuk mendapatkan data IA
    public function getAllIA()
    {
        $builder = $this->db->table('tbl_kerjasama');
        $builder->select(
            'tbl_kerjasama.id_kerjasama, tbl_kerjasama.kode_kerjasama, tbl_kerjasama.judul_kerjasama, 
             tbl_kerjasama.tgl_mulai, tbl_kerjasama.tgl_akhir, tbl_kerjasama.filename, 
             tbl_kerjasama.upload_at, tbl_mitra.nm_institusi, tbl_mitra.status, 
             tbl_kegiatan.nama_kegiatan, tbl_kegiatan.sasaran'
        );
        $builder->join('tbl_mitra', 'tbl_kerjasama.id_kerjasama = tbl_mitra.id_mitra', 'left');
        $builder->join('tbl_kegiatan', 'tbl_kerjasama.id_kerjasama = tbl_kegiatan.id_kegiatan', 'left');
        
        // Filter untuk mendapatkan data yang dimulai dengan 'MoA-' pada kode_kerjasama
        $builder->like('tbl_kerjasama.kode_kerjasama', 'IA-', 'after');
        
        return $builder->get()->getResultArray();
    }
    

    // Fungsi untuk mendapatkan data dropdown dari beberapa tabel
    public function getDropdownData()
    {
        // Ambil data status
        $builderStatus = $this->db->table('tbl_statuskerjasama');
        $status = $builderStatus->select('id, nm_status')->get()->getResultArray();
    
        // Ambil data bentuk kegiatan
        $builderBentuk = $this->db->table('tbl_bentukkegiatan');
        $bentukKegiatan = $builderBentuk->select('kd_kegiatan, nm_bentukkegiatan')->get()->getResultArray();
    
        // Ambil data indikator kinerja
        $builderIndikator = $this->db->table('tbl_indikatorkerja');
        $indikator = $builderIndikator->select('id, nm_indikatorkerja')->get()->getResultArray();
    
        // Ambil data kode kerjasama
        $builderKerjasama = $this->db->table('tbl_bentukkerjasasama');
        $kode_kerjasama = $builderKerjasama->select('id, kode_kerjasama')->get()->getResultArray();
    
        // Ambil data sasaran
        $builderSasaran = $this->db->table('tbl_sasaran');
        $sasaran = $builderSasaran->select('id, nm_sasaran')->get()->getResultArray();
    
        return [
            'status' => $status,
            'bentuk_kegiatan' => $bentukKegiatan,
            'sasaran' => $sasaran,
            'kode_kerjasama' => $kode_kerjasama,
            'indikator' => $indikator
        ];
    }

    // Fungsi untuk menyimpan data ke tbl_kerjasama
    public function insertKerjasama($dataKerjasama)
    {
        return $this->db->table('tbl_kerjasama')->insert($dataKerjasama);
    }

    // Fungsi untuk menyimpan data ke tbl_mitra
    public function insertMitra($dataMitra)
    {
        return $this->db->table('tbl_mitra')->insert($dataMitra);
    }

    // Fungsi untuk menyimpan data ke tbl_kegiatan
    public function insertKegiatan($dataKegiatan)
    {
        return $this->db->table('tbl_kegiatan')->insert($dataKegiatan);
    }

    // Fungsi untuk menyimpan data ke tabel penggiat_kerjasama
    public function insertPenggiat($dataPenggiat)
    {
        return $this->db->table('penggiat_kerjasama')->insert($dataPenggiat);
    }

    // Fungsi untuk mendapatkan data MoU berdasarkan kode kerjasama
    public function getMoUKerjasama()
    {
        $builder = $this->db->table('tbl_kerjasama');
        $builder->select('tbl_kerjasama.*, tbl_mitra.nm_institusi, tbl_kegiatan.nama_kegiatan, tbl_kegiatan.sasaran');
        $builder->join('tbl_mitra', 'tbl_kerjasama.id_kerjasama = tbl_mitra.id_mitra', 'left');
        $builder->join('tbl_kegiatan', 'tbl_kerjasama.id_kerjasama = tbl_kegiatan.id_kegiatan', 'left');
        
        // Filter berdasarkan awalan 'MoU-' di kode_kerjasama
        $builder->like('tbl_kerjasama.kode_kerjasama', 'MoU-', 'after');
        
        return $builder->get()->getResultArray();
    }
     // Fungsi untuk mendapatkan data MoA berdasarkan kode kerjasama
    public function getMoAKerjasama()
    {
        $builder = $this->db->table('tbl_kerjasama');
        $builder->select('tbl_kerjasama.*, tbl_mitra.nm_institusi, tbl_kegiatan.nama_kegiatan, tbl_kegiatan.sasaran');
        $builder->join('tbl_mitra', 'tbl_kerjasama.id_kerjasama = tbl_mitra.id_mitra', 'left');
        $builder->join('tbl_kegiatan', 'tbl_kerjasama.id_kerjasama = tbl_kegiatan.id_kegiatan', 'left');
        
        // Filter berdasarkan awalan 'MoA-' di kode_kerjasama
        $builder->like('tbl_kerjasama.kode_kerjasama', 'MoA-', 'after');
        
        return $builder->get()->getResultArray();
    }
     // Fungsi untuk mendapatkan data MoA berdasarkan kode kerjasama
    public function getIAKerjasama()
    {
        $builder = $this->db->table('tbl_kerjasama');
        $builder->select('tbl_kerjasama.*, tbl_mitra.nm_institusi, tbl_kegiatan.nama_kegiatan, tbl_kegiatan.sasaran');
        $builder->join('tbl_mitra', 'tbl_kerjasama.id_kerjasama = tbl_mitra.id_mitra', 'left');
        $builder->join('tbl_kegiatan', 'tbl_kerjasama.id_kerjasama = tbl_kegiatan.id_kegiatan', 'left');
        
        // Filter berdasarkan awalan 'MoA-' di kode_kerjasama
        $builder->like('tbl_kerjasama.kode_kerjasama', 'IA-', 'after');
        
        return $builder->get()->getResultArray();
    }

        public function getIADetail($id_kerjasama)
        {
            
            $builder = $this->db->table('tbl_kerjasama');
            $builder->select(
                'tbl_kerjasama.*, tbl_mitra.nm_institusi, tbl_mitra.alamat AS alamat_pegiat, 
                tbl_mitra.status, tbl_kegiatan.nama_kegiatan, tbl_kegiatan.sasaran'
            );
            $builder->join('tbl_mitra', 'tbl_kerjasama.id_kerjasama = tbl_mitra.id_mitra', 'left');
            $builder->join('tbl_kegiatan', 'tbl_kerjasama.id_kerjasama = tbl_kegiatan.id_kegiatan', 'left');
            $builder->where('tbl_kerjasama.id_kerjasama', $id_kerjasama);

            return $builder->get()->getRowArray();
        }

    public function updateIA($id_kerjasama, $dataKerjasama, $dataMitra, $dataPenggiat)
    {
        // Update tabel tbl_kerjasama
        $this->db->table('tbl_kerjasama')->where('id_kerjasama', $id_kerjasama)->update($dataKerjasama);

        // Update tabel tbl_mitra
        $this->db->table('tbl_mitra')->where('id_mitra', $id_kerjasama)->update($dataMitra);

        // Update tabel penggiat_kerjasama
        $this->db->table('penggiat_kerjasama')->where('id', $id_kerjasama)->update($dataPenggiat);
    }

    public function updateMoA($id_kerjasama, $dataKerjasama, $dataMitra, $dataPenggiat)
    {
        // Update tabel tbl_kerjasama
        $this->db->table('tbl_kerjasama')->where('id_kerjasama', $id_kerjasama)->update($dataKerjasama);

        // Update tabel tbl_mitra
        $this->db->table('tbl_mitra')->where('id_mitra', $id_kerjasama)->update($dataMitra);

        // Update tabel penggiat_kerjasama
        $this->db->table('penggiat_kerjasama')->where('id', $id_kerjasama)->update($dataPenggiat);
    }
    
    public function updateMoU($id_kerjasama, $dataKerjasama, $dataMitra, $dataPenggiat, $dataKegiatan)
    {
        // Update tabel tbl_kerjasama
        $this->db->table('tbl_kerjasama')->where('id_kerjasama', $id_kerjasama)->update($dataKerjasama);
    
        // Update tabel tbl_mitra
        $this->db->table('tbl_mitra')->where('id_mitra', $id_kerjasama)->update($dataMitra);
    
        // Update tabel penggiat_kerjasama
        $this->db->table('penggiat_kerjasama')->where('id', $id_kerjasama)->update($dataPenggiat);
    
        // Update tabel tbl_kegiatan
        $this->db->table('tbl_kegiatan')->where('id_kegiatan', $id_kerjasama)->update($dataKegiatan);
    }
    

    public function getMoUDetail($id_kerjasama)
    {
        
        $builder = $this->db->table('tbl_kerjasama');
        $builder->select(
            'tbl_kerjasama.*, tbl_mitra.nm_institusi, tbl_mitra.alamat AS alamat_pegiat, 
            tbl_mitra.status, tbl_kegiatan.nama_kegiatan, tbl_kegiatan.sasaran'
        );
        $builder->join('tbl_mitra', 'tbl_kerjasama.id_kerjasama = tbl_mitra.id_mitra', 'left');
        $builder->join('tbl_kegiatan', 'tbl_kerjasama.id_kerjasama = tbl_kegiatan.id_kegiatan', 'left');
        $builder->where('tbl_kerjasama.id_kerjasama', $id_kerjasama);

        return $builder->get()->getRowArray();
    }

      //FUNGSI UNTUK HAPUS MOU,MAO IA****************************************************
      public function deleteKerjasama($id_kerjasama)
      {
          return $this->db->table('tbl_kerjasama')->where('id_kerjasama', $id_kerjasama)->delete();
      }
      
      public function deleteMitra($id_kerjasama)
      {
          return $this->db->table('tbl_mitra')->where('id_mitra', $id_kerjasama)->delete();
      }
      
      public function deleteKegiatan($id_kerjasama)
      {
          return $this->db->table('tbl_kegiatan')->where('id_kegiatan', $id_kerjasama)->delete();
      }
      
      public function deletePenggiat($id_kerjasama)
      {
          return $this->db->table('penggiat_kerjasama')->where('id', $id_kerjasama)->delete();
      }
      
}
