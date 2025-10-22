<?php

namespace App\Models;

use CodeIgniter\Model;

class PengurusModel extends Model
{
    // Pengaturan Model Dasar
    protected $table          = 'pengurus';
    protected $primaryKey     = 'id_pengurus';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields  = true;
    protected $allowedFields  = [
        'id_anggota',
        'id_jabatan',
        'nama_departemen',
        'tingkatan',
        'periode',
        'tanggal_mulai',
        'tanggal_selesai',
        'dokumen_sk',
        'status_jabatan',
        'keterangan'
    ];

    // Pengaturan Waktu (Timestamps)
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Pengaturan Validasi
    protected $validationRules = [
        'id_anggota'      => 'required|integer|is_not_unique[anggota.id_anggota]',
        'id_jabatan'      => 'required|integer|is_not_unique[jabatan.id_jabatan]',
        'tingkatan'       => 'required|in_list[Komisariat,Cabang,Pusat]',
        'periode'         => 'required|max_length[20]',
        'tanggal_mulai'   => 'required|valid_date',
        'tanggal_selesai' => 'permit_empty|valid_date',
        'dokumen_sk'      => 'permit_empty|string|max_length[255]',
        'status_jabatan'  => 'required|in_list[Aktif,Demisioner,Mengundurkan Diri,PAW]',
        'nama_departemen' => 'permit_empty|string|max_length[100]',
        'keterangan'      => 'permit_empty|string'
    ];
    
    protected $validationMessages = [
        'id_anggota' => [
            'required' => 'ID Anggota harus diisi.',
            'integer'  => 'ID Anggota harus berupa angka.',
            'is_not_unique' => 'Anggota tidak ditemukan.'
        ],
        'id_jabatan' => [
            'required' => 'ID Jabatan harus diisi.',
            'integer'  => 'ID Jabatan harus berupa angka.',
            'is_not_unique' => 'Jabatan tidak ditemukan.'
        ],
        'tingkatan' => [
            'required' => 'Tingkatan harus diisi.',
            'in_list'  => 'Tingkatan tidak valid.'
        ],
        'periode' => [
            'required'   => 'Periode harus diisi.',
            'max_length' => 'Periode maksimal 20 karakter.'
        ],
        'tanggal_mulai' => [
            'required'   => 'Tanggal mulai harus diisi.',
            'valid_date' => 'Format tanggal mulai tidak valid.'
        ],
        'tanggal_selesai' => [
            'valid_date' => 'Format tanggal selesai tidak valid.'
        ],
        'status_jabatan' => [
            'required' => 'Status jabatan harus diisi.',
            'in_list'  => 'Status jabatan tidak valid.'
        ]
    ];
    
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Mengambil data pengurus beserta data anggota terkait.
     */
    public function getPengurusWithAnggota()
{
    try {
        $db = \Config\Database::connect();

        if (!$db->tableExists('pengurus')) {
            log_message('error', 'Tabel pengurus tidak ditemukan');
            return [];
        }

        if (!$db->tableExists('anggota')) {
            log_message('error', 'Tabel anggota tidak ditemukan');
            return $this->getAllPengurus();
        }

        // Pakai query builder
        $builder = $db->table('pengurus');
        // tambahkan anggota.foto
        $builder->select('pengurus.*, anggota.nama_lengkap, anggota.id_anggota, anggota.nik, anggota.foto, jabatan.nama_jabatan, pengurus.id_jabatan');
        $builder->join('anggota', 'anggota.id_anggota = pengurus.id_anggota', 'left');
        $builder->join('jabatan', 'jabatan.id_jabatan = pengurus.id_jabatan', 'left');
        $builder->orderBy('pengurus.periode', 'DESC');
        $builder->orderBy('pengurus.tanggal_mulai', 'DESC');

        $query = $builder->get();
        $result = $query->getResultArray();

        log_message('debug', 'SQL Query: ' . $db->getLastQuery());
        log_message('debug', 'Query result count: ' . count($result));

        return $result;

    } catch (\Exception $e) {
        log_message('error', 'Error in getPengurusWithAnggota: ' . $e->getMessage());
        log_message('error', 'Error trace: ' . $e->getTraceAsString());

        try {
            $fallback = $this->getAllPengurus();
            foreach ($fallback as &$item) {
                $item['nama_lengkap'] = 'Data anggota tidak tersedia';
                $item['nik'] = '-';
            }
            return $fallback;
        } catch (\Exception $fallbackError) {
            log_message('error', 'Fallback also failed: ' . $fallbackError->getMessage());
            return [];
        }
    }
}

    /**
     * Mengambil data pengurus berdasarkan ID dengan data anggota.
     */
    public function getPengurusWithAnggotaById($id)
    {
        try {
            // tambahkan anggota.foto
            return $this->select('pengurus.*, anggota.nama_lengkap, anggota.nik, anggota.email, anggota.foto, jabatan.nama_jabatan, pengurus.id_jabatan')
                        ->join('anggota', 'anggota.id_anggota = pengurus.id_anggota', 'left')
                        ->join('jabatan', 'jabatan.id_jabatan = pengurus.id_jabatan', 'left')
                        ->where('pengurus.id_pengurus', $id)
                        ->first();
        } catch (\Exception $e) {
            log_message('error', 'Error in getPengurusWithAnggotaById: ' . $e->getMessage());
            return $this->find($id);
        }
    }

    /**
     * Mengambil pengurus aktif berdasarkan periode.
     */
    public function getPengurusAktif($periode = null)
    {
        try {
            // tambahkan anggota.foto
            $builder = $this->select('pengurus.*, anggota.nama_lengkap, anggota.nik, anggota.foto, jabatan.nama_jabatan, pengurus.id_jabatan')
                            ->join('anggota', 'anggota.id_anggota = pengurus.id_anggota', 'left')
                            ->join('jabatan', 'jabatan.id_jabatan = pengurus.id_jabatan', 'left')
                            ->where('pengurus.status_jabatan', 'Aktif');
            
            if ($periode) {
                $builder->where('pengurus.periode', $periode);
            }
            
            return $builder->findAll();
        } catch (\Exception $e) {
            log_message('error', 'Error in getPengurusAktif: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Mengambil semua data pengurus tanpa JOIN untuk testing.
     */
    public function getAllPengurus()
    {
        try {
            $result = $this->findAll();
            log_message('debug', 'getAllPengurus result count: ' . count($result));
            return $result;
        } catch (\Exception $e) {
            log_message('error', 'Error in getAllPengurus: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Test database connection dan struktur tabel.
     */
    public function testDatabase()
    {
        $db = \Config\Database::connect();
        $result = [];
        
        // Test koneksi
        try {
            $db->query('SELECT 1');
            $result['connection'] = 'OK';
        } catch (\Exception $e) {
            $result['connection'] = 'FAILED: ' . $e->getMessage();
            return $result;
        }
        
        // Test tabel pengurus
        try {
            $pengurus_count = $this->countAll();
            $result['pengurus_table'] = "OK - {$pengurus_count} records";
        } catch (\Exception $e) {
            $result['pengurus_table'] = 'FAILED: ' . $e->getMessage();
        }
        
        // Test tabel anggota
        try {
            $anggota_count = $db->table('anggota')->countAll();
            $result['anggota_table'] = "OK - {$anggota_count} records";
        } catch (\Exception $e) {
            $result['anggota_table'] = 'FAILED: ' . $e->getMessage();
        }
        
        // Test JOIN
        try {
            $join_count = $this->select('pengurus.*, anggota.nama_lengkap')
                                ->join('anggota', 'anggota.id_anggota = pengurus.id_anggota', 'left')
                                ->countAllResults();
            $result['join_test'] = "OK - {$join_count} records";
        } catch (\Exception $e) {
            $result['join_test'] = 'FAILED: ' . $e->getMessage();
        }
        
        return $result;
    }
    
    /**
     * Mengambil pengurus dengan informasi lengkap termasuk data kaderisasi
     */
    public function getPengurusWithFullInfo($id)
    {
        $db = \Config\Database::connect();
        // tambahkan anggota.foto
        $pengurus = $this->select('pengurus.*, anggota.nama_lengkap, anggota.nik, anggota.email, anggota.no_hp, anggota.foto, jabatan.nama_jabatan, pengurus.id_jabatan')
                         ->join('anggota', 'anggota.id_anggota = pengurus.id_anggota', 'left')
                         ->join('jabatan', 'jabatan.id_jabatan = pengurus.id_jabatan', 'left')
                         ->where('pengurus.id_pengurus', $id)
                         ->first();
        
        if ($pengurus) {
            // Ambil data kaderisasi terkait
            $kaderisasi = $db->table('kaderisasi')
                            ->where('id_anggota', $pengurus['id_anggota'])
                            ->get()
                            ->getResultArray();
            
            $pengurus['kaderisasi'] = $kaderisasi;
        }
        
        return $pengurus;
    }
    
    /**
     * Cek apakah anggota masih menjabat sebagai pengurus
     */
    public function isAnggotaActivePengurus($id_anggota)
    {
        return $this->where('id_anggota', $id_anggota)
                   ->where('status_jabatan', 'Aktif')
                   ->countAllResults() > 0;
    }
}