<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\Master\KegiatanModel;

class Kegiatan extends BaseController
{
    protected $kegiatanModel;
    protected $helpers = ['form'];
    protected $db;

    public function __construct()
    {
        $this->kegiatanModel = new KegiatanModel();
        $this->db = \Config\Database::connect();
    }

    /**
     * Menampilkan daftar semua kegiatan.
     */
    public function index()
    {
        $pengurusList = $this->db->table('pengurus')
            ->select('pengurus.id_pengurus, anggota.nama_lengkap, jabatan.nama_jabatan')
            ->join('anggota', 'anggota.id_anggota = pengurus.id_anggota', 'left')
            ->join('jabatan', 'jabatan.id_jabatan = pengurus.id_jabatan', 'left')
            ->where('pengurus.status_jabatan', 'Aktif') // hanya pengurus aktif
            ->orderBy('anggota.nama_lengkap', 'ASC')
            ->get()->getResultArray();

        $data = [
            'title'        => 'Daftar Kegiatan',
            'kegiatan'     => $this->kegiatanModel->getAllWithRelations(),
            'pengurusList' => $pengurusList,
        ];
        return view('master/kegiatan/index', $data);
    }
    
    /**
     * Menampilkan form untuk membuat kegiatan baru.
     * Hanya Admin dan Pengurus
     */
    public function new()
    {
        if (!$this->checkAccess(['superadmin', 'admin', 'pengurus'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menambah kegiatan.');
        }

        $data = [
            'title' => 'Tambah Kegiatan Baru',
        ];
        return view('master/kegiatan/new', $data);
    }

    /**
     * Menyimpan data kegiatan baru dari form.
     * Hanya Admin dan Pengurus
     */
    public function create()
    {
        if (!$this->checkAccess(['superadmin', 'admin', 'pengurus'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menambah kegiatan.');
        }

        $rules = [
            'nama_kegiatan'       => 'required|min_length[3]|max_length[150]',
            'deskripsi'           => 'permit_empty|max_length[1000]',
            'jenis_kegiatan'      => 'permit_empty|max_length[100]',
            'lokasi'              => 'permit_empty|max_length[150]',
            'tanggal_mulai'       => 'permit_empty|valid_date',
            'tanggal_selesai'     => 'permit_empty|valid_date',
            'anggaran_diajukan'   => 'permit_empty|decimal|greater_than_equal_to[0]',
            'anggaran_disahkan'   => 'permit_empty|decimal|greater_than_equal_to[0]',
            'id_penanggung_jawab' => 'permit_empty|is_not_unique[pengurus.id_pengurus]',
            'status'              => 'required|in_list[Perencanaan,Berjalan,Selesai]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Terdapat kesalahan pada input data.')->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();
        
        // DEBUG: Log data yang diterima
        log_message('debug', 'Data POST create: ' . json_encode($data));
        log_message('debug', 'Jenis kegiatan value: ' . ($data['jenis_kegiatan'] ?? 'NULL'));

        // Normalisasi angka anggaran
        $data['anggaran_diajukan']  = $this->normalizeCurrency($data['anggaran_diajukan'] ?? null);
        $data['anggaran_disahkan']  = $this->normalizeCurrency($data['anggaran_disahkan'] ?? null);

        // Konversi string kosong ke null untuk tanggal
        if (($data['tanggal_mulai'] ?? '') === '') $data['tanggal_mulai'] = null;
        if (($data['tanggal_selesai'] ?? '') === '') $data['tanggal_selesai'] = null;
        
        

        // Validasi tanggal selesai >= tanggal mulai
        if (!empty($data['tanggal_mulai']) && !empty($data['tanggal_selesai']) && $data['tanggal_selesai'] < $data['tanggal_mulai']) {
            return redirect()->back()->withInput()->with('error', 'Tanggal selesai tidak boleh lebih kecil dari tanggal mulai.');
        }

        try {
            if ($this->kegiatanModel->save($data)) {
                return redirect()->to(site_url('master/kegiatan'))->with('success', 'Kegiatan baru berhasil ditambahkan.');
            } else {
                $errors = $this->kegiatanModel->errors();
                log_message('error', 'Model errors: ' . json_encode($errors));
                return redirect()->back()->withInput()->with('error', 'Gagal menambahkan kegiatan.')->with('errors', $errors);
            }
        } catch (\Exception $e) {
            log_message('error', 'Exception create: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan form untuk mengedit kegiatan.
     */
    public function edit($id)
    {
        $kegiatanData = $this->kegiatanModel->find($id);
        if (!$kegiatanData) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kegiatan dengan ID ' . $id . ' tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Data Kegiatan',
            'kegiatan' => $kegiatanData,
        ];

        return view('master/kegiatan/edit', $data);
    }

    /**
     * Mengupdate data kegiatan berdasarkan ID.
     */
    public function update($id)
    {
        // Cek apakah kegiatan ada
        $existing = $this->kegiatanModel->find($id);
        if (!$existing) {
            return redirect()->to(site_url('master/kegiatan'))->with('error', 'Data kegiatan tidak ditemukan.');
        }

        $rules = [
            'nama_kegiatan'       => 'required|min_length[3]|max_length[150]',
            'deskripsi'           => 'permit_empty|max_length[1000]',
            'jenis_kegiatan'      => 'permit_empty|max_length[100]',
            'lokasi'              => 'permit_empty|max_length[150]',
            'tanggal_mulai'       => 'permit_empty|valid_date',
            'tanggal_selesai'     => 'permit_empty|valid_date',
            'anggaran_diajukan'   => 'permit_empty|decimal|greater_than_equal_to[0]',
            'anggaran_disahkan'   => 'permit_empty|decimal|greater_than_equal_to[0]',
            'id_penanggung_jawab' => 'permit_empty|is_not_unique[pengurus.id_pengurus]',
            'status'              => 'required|in_list[Perencanaan,Berjalan,Selesai]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Terdapat kesalahan pada input data.')->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();
        
        // DEBUG: Log data yang diterima
        log_message('debug', 'Data POST update ID ' . $id . ': ' . json_encode($data));
        log_message('debug', 'Jenis kegiatan value: ' . ($data['jenis_kegiatan'] ?? 'NULL'));

        // Normalisasi angka anggaran
        $data['anggaran_diajukan']  = $this->normalizeCurrency($data['anggaran_diajukan'] ?? null);
        $data['anggaran_disahkan']  = $this->normalizeCurrency($data['anggaran_disahkan'] ?? null);

        // String kosong -> null
        if (($data['tanggal_mulai'] ?? '') === '') $data['tanggal_mulai'] = null;
        if (($data['tanggal_selesai'] ?? '') === '') $data['tanggal_selesai'] = null;

        // Validasi tanggal
        if (!empty($data['tanggal_mulai']) && !empty($data['tanggal_selesai']) && $data['tanggal_selesai'] < $data['tanggal_mulai']) {
            return redirect()->back()->withInput()->with('error', 'Tanggal selesai tidak boleh lebih kecil dari tanggal mulai.');
        }

        unset($data['_method']);

        try {
            if ($this->kegiatanModel->update($id, $data)) {
                return redirect()->to(site_url('master/kegiatan'))->with('success', 'Data kegiatan berhasil diperbarui.');
            } else {
                $errors = $this->kegiatanModel->errors();
                log_message('error', 'Model errors update: ' . json_encode($errors));
                return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data kegiatan.')->with('errors', $errors);
            }
        } catch (\Exception $e) {
            log_message('error', 'Exception update: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus kegiatan berdasarkan ID.
     */
    public function delete($id)
    {
        log_message('debug', 'Delete kegiatan called with ID: ' . $id);
        
        $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            log_message('debug', 'Kegiatan not found with ID: ' . $id);
            return redirect()->to(site_url('master/kegiatan'))->with('error', 'Data kegiatan tidak ditemukan.');
        }

        try {
            if ($this->kegiatanModel->delete($id)) {
                return redirect()->to(site_url('master/kegiatan'))->with('success', 'Kegiatan berhasil dihapus.');
            } else {
                return redirect()->to(site_url('master/kegiatan'))->with('error', 'Gagal menghapus kegiatan.');
            }
        } catch (\Exception $e) {
            log_message('error', 'Error deleting kegiatan: ' . $e->getMessage());
            return redirect()->to(site_url('master/kegiatan'))->with('error', 'Terjadi kesalahan saat menghapus kegiatan: ' . $e->getMessage());
        }
    }

    /**
     * Endpoint JSON untuk modal detail.
     */
    public function detail($id)
    {
        $row = $this->kegiatanModel->getWithRelations($id);
        if (!$row) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Data kegiatan tidak ditemukan'
            ]);
        }
        return $this->response->setJSON([
            'success' => true,
            'data' => $row
        ]);
    }

    /**
     * Fallback untuk resource route.
     */
    public function show($id = null)
    {
        if ($id === null) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'ID tidak valid'
            ]);
        }

        $row = $this->kegiatanModel->getWithRelations($id);
        if (!$row) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Data kegiatan tidak ditemukan'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => $row
        ]);
    }

    /**
     * Manajemen Panitia untuk Kegiatan
     * Hanya Admin dan Pengurus
     */
    public function panitia($id_kegiatan)
    {
        if (!$this->checkAccess(['superadmin', 'admin', 'pengurus'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengelola panitia.');
        }

        // Cek kegiatan
        $kegiatan = $this->kegiatanModel->find($id_kegiatan);
        if (!$kegiatan) {
            return redirect()->to(site_url('master/kegiatan'))->with('error', 'Kegiatan tidak ditemukan.');
        }

        // Data panitia (berbasis anggota)
        $panitia = $this->db->table('panitia_kegiatan pk')
            ->select('pk.*, a.nama_lengkap, a.id_anggota, p.nama_prodi, j.nama_jabatan as jabatan_panitia')
            ->join('anggota a', 'pk.id_anggota = a.id_anggota')
            ->join('program_studi p', 'p.id_prodi = a.id_program_studi', 'left')
            ->join('jabatan j', 'pk.id_jabatan_panitia = j.id_jabatan', 'left')
            ->where('pk.id_kegiatan', $id_kegiatan)
            ->orderBy('a.nama_lengkap', 'ASC')
            ->get()->getResultArray();

        // Anggota aktif yang belum jadi panitia aktif dalam kegiatan ini
        $anggotaAvailable = $this->db->query(
            "SELECT a.id_anggota, a.nama_lengkap, p.nama_prodi, f.nama_fakultas
             FROM anggota a
             LEFT JOIN program_studi p ON a.id_program_studi = p.id_prodi
             LEFT JOIN fakultas f ON a.id_fakultas = f.id_fakultas
             WHERE a.status_keanggotaan IN ('Anggota-Biasa', 'Anggota-Luar-Biasa')
               AND a.id_anggota NOT IN (
                 SELECT id_anggota FROM panitia_kegiatan
                 WHERE id_kegiatan = ? AND status = 'Aktif'
               )
             ORDER BY a.nama_lengkap ASC",
            [$id_kegiatan]
        )->getResultArray();

        // Daftar jabatan untuk panitia
        $jabatanPanitia = $this->db->table('jabatan')
            ->groupStart()
                ->where('kategori', 'Panitia')
                ->orLike('nama_jabatan', 'Panitia')
                ->orLike('nama_jabatan', 'Koordinator')
            ->groupEnd()
            ->orderBy('nama_jabatan', 'ASC')
            ->get()->getResultArray();

        $data = [
            'title'             => 'Manajemen Panitia',
            'kegiatan'          => $kegiatan,
            'panitia'           => $panitia,
            'anggotaAvailable'  => $anggotaAvailable,
            'jabatanPanitia'    => $jabatanPanitia,
        ];

        return view('Master/kegiatan/panitia', $data);
    }

    public function add_panitia()
    {
        if (!$this->checkAccess(['superadmin', 'admin', 'pengurus'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menambah panitia.');
        }

        $data = [
            'id_anggota'         => $this->request->getPost('id_anggota'),
            'id_kegiatan'        => $this->request->getPost('id_kegiatan'),
            'id_jabatan_panitia' => $this->request->getPost('id_jabatan_panitia'),
            'peran'              => $this->request->getPost('peran'),
            'status'             => 'Aktif',
        ];

        if (empty($data['id_anggota']) || empty($data['id_kegiatan']) || empty($data['id_jabatan_panitia'])) {
            return redirect()->back()->with('error', 'Data tidak lengkap.');
        }

        try {
            $this->db->table('panitia_kegiatan')->insert($data);
            return redirect()->back()->with('success', 'Panitia berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambah panitia: ' . $e->getMessage());
        }
    }

    public function delete_panitia($id_panitia_kegiatan)
    {
        if (!$this->checkAccess(['superadmin', 'admin', 'pengurus'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus panitia.');
        }

        try {
            $this->db->table('panitia_kegiatan')->delete(['id_panitia_kegiatan' => $id_panitia_kegiatan]);
            return redirect()->back()->with('success', 'Panitia berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus panitia: ' . $e->getMessage());
        }
    }

    /**
     * Endpoint JSON untuk daftar panitia per kegiatan.
     */
    public function panitiaList($id_kegiatan)
    {
        $rows = $this->db->table('panitia_kegiatan pk')
            ->select('pk.id_panitia_kegiatan, pk.peran, pk.status, a.id_anggota, a.nama_lengkap, p.nama_prodi, j.nama_jabatan as jabatan_panitia')
            ->join('anggota a', 'pk.id_anggota = a.id_anggota')
            ->join('program_studi p', 'p.id_prodi = a.id_program_studi', 'left')
            ->join('jabatan j', 'pk.id_jabatan_panitia = j.id_jabatan', 'left')
            ->where('pk.id_kegiatan', $id_kegiatan)
            ->orderBy('a.nama_lengkap', 'ASC')
            ->get()->getResultArray();

        return $this->response->setJSON([
            'success' => true,
            'data'    => $rows
        ]);
    }

    /**
     * MANAJEMEN LAPORAN & EVALUASI
     */

    // Tampilkan daftar laporan suatu kegiatan
    public function laporan($id_kegiatan)
    {
        $kegiatan = $this->kegiatanModel->find($id_kegiatan);
        if (!$kegiatan) {
            return redirect()->to(site_url('master/kegiatan'))->with('error', 'Kegiatan tidak ditemukan.');
        }

        $laporan = $this->db->table('laporan_kegiatan lk')
            ->select('lk.*, a.nama_lengkap as pembuat_laporan')
            ->join('anggota a', 'lk.created_by = a.id_anggota', 'left')
            ->where('lk.id_kegiatan', $id_kegiatan)
            ->orderBy('lk.versi_laporan', 'DESC')
            ->orderBy('lk.created_at', 'DESC')
            ->get()->getResultArray();

        $data = [
            'title'    => 'Manajemen Laporan Kegiatan',
            'kegiatan' => $kegiatan,
            'laporan'  => $laporan,
        ];

        return view('master/kegiatan/laporan', $data);
    }

    // Form buat laporan baru
    // Hanya Admin, Pengurus, atau Panitia dari kegiatan ini
    public function buat_laporan($id_kegiatan)
    {
        if (!$this->checkLaporanAccess($id_kegiatan)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk membuat laporan kegiatan ini.');
        }

        $kegiatan = $this->kegiatanModel->getWithRelations($id_kegiatan);
        if (!$kegiatan) {
            return redirect()->to(site_url('master/kegiatan'))->with('error', 'Kegiatan tidak ditemukan.');
        }

        // Hitung data otomatis
        $jumlah_panitia = $this->db->table('panitia_kegiatan')
            ->where('id_kegiatan', $id_kegiatan)
            ->where('status', 'Aktif')
            ->countAllResults();

        // default anggaran: rencana = anggaran_diajukan, realisasi = anggaran_disahkan
        $default_anggaran_rencana   = $kegiatan['anggaran_diajukan']  ?? null;
        $default_anggaran_realisasi = $kegiatan['anggaran_disahkan']  ?? null;

        $data = [
            'title'                  => 'Buat Laporan Kegiatan',
            'kegiatan'               => $kegiatan,
            'jumlah_panitia'         => $jumlah_panitia,
            'default_anggaran_rencana'   => $default_anggaran_rencana,
            'default_anggaran_realisasi' => $default_anggaran_realisasi,
        ];

        return view('master/kegiatan/buat_laporan', $data);
    }

    // Form edit laporan (mirip buat_laporan tapi dengan data existing)
    public function edit_laporan($id_laporan)
    {
        // Ambil data laporan
        $laporan = $this->db->table('laporan_kegiatan')->where('id_laporan', $id_laporan)->get()->getRowArray();
        if (!$laporan) {
            return redirect()->to(site_url('master/kegiatan'))->with('error', 'Laporan tidak ditemukan.');
        }

        // Ambil data kegiatan
        $kegiatan = $this->kegiatanModel->getWithRelations($laporan['id_kegiatan']);
        if (!$kegiatan) {
            return redirect()->to(site_url('master/kegiatan'))->with('error', 'Kegiatan tidak ditemukan.');
        }

        // Hitung jumlah panitia
        $jumlah_panitia = $this->db->table('panitia_kegiatan')
            ->where('id_kegiatan', $laporan['id_kegiatan'])
            ->where('status', 'Aktif')
            ->countAllResults();

        $data = [
            'title'                      => 'Edit Laporan Kegiatan',
            'kegiatan'                   => $kegiatan,
            'laporan'                    => $laporan,
            'jumlah_panitia'             => $jumlah_panitia,
            'default_anggaran_rencana'   => $laporan['anggaran_rencana'] ?? $kegiatan['anggaran_diajukan'],
            'default_anggaran_realisasi' => $laporan['anggaran_realisasi'] ?? $kegiatan['anggaran_disahkan'],
            'is_edit'                    => true,
        ];

        return view('Master/kegiatan/edit_laporan', $data);
    }

    // Simpan laporan
    public function simpan_laporan()
    {
        $data = $this->request->getPost();

        // Cek akses
        if (!$this->checkLaporanAccess($data['id_kegiatan'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk membuat laporan kegiatan ini.');
        }

        // Validasi
        $rules = [
            'id_kegiatan'              => 'required|is_not_unique[kegiatan.id_kegiatan]',
            'jenis_laporan'            => 'required|in_list[Laporan Awal,Laporan Akhir,Laporan Keuangan,Laporan Evaluasi]',
            'jumlah_peserta_target'    => 'permit_empty|integer',
            'jumlah_peserta_hadir'     => 'permit_empty|integer',
            'rating_kepuasan_peserta'  => 'permit_empty|decimal|less_than_equal_to[5.00]',
            'sumber_dana'              => 'permit_empty|max_length[255]',
            'keterangan_keuangan'      => 'permit_empty',
            'dokumen_laporan'          => 'permit_empty|uploaded[dokumen_laporan]|max_size[dokumen_laporan,5120]|ext_in[dokumen_laporan,pdf,doc,docx,xls,xlsx]',
            'dokumen_foto'             => 'permit_empty|uploaded[dokumen_foto]|max_size[dokumen_foto,10240]|ext_in[dokumen_foto,pdf]',
            'dokumen_absensi'          => 'permit_empty|uploaded[dokumen_absensi]|max_size[dokumen_absensi,3072]|ext_in[dokumen_absensi,pdf,doc,docx,xls,xlsx]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data['kendala_hambatan'] = $this->request->getPost('kendala_hambatan');
        $data['pembelajaran']     = $this->request->getPost('pembelajaran');
        $data['rekomendasi']      = $this->request->getPost('rekomendasi');
        $data['sumber_dana']      = $this->request->getPost('sumber_dana');
        $data['keterangan_keuangan'] = $this->request->getPost('keterangan_keuangan');

        // Jika anggaran tidak diisi, ambil dari kegiatan (rencana=diajukan, realisasi=disahkan)
        $kg = $this->kegiatanModel->select('anggaran_diajukan, anggaran_disahkan')->find($data['id_kegiatan']);
        if (!isset($data['anggaran_rencana']) || $data['anggaran_rencana'] === '' || $data['anggaran_rencana'] === null) {
            $data['anggaran_rencana'] = $kg['anggaran_diajukan'] ?? null;
        }
        if (!isset($data['anggaran_realisasi']) || $data['anggaran_realisasi'] === '' || $data['anggaran_realisasi'] === null) {
            $data['anggaran_realisasi'] = $kg['anggaran_disahkan'] ?? null;
        }

        // Hitung versi laporan
        $latest_version = $this->db->table('laporan_kegiatan')
            ->where('id_kegiatan', $data['id_kegiatan']) 
            ->where('jenis_laporan', $data['jenis_laporan'])
            ->countAllResults();

        $data['versi_laporan'] = $latest_version + 1;
        $data['created_by']    = session()->get('id_anggota');

        // Normalisasi angka
        $data['anggaran_rencana']   = $this->normalizeCurrency($data['anggaran_rencana'] ?? null);
        $data['anggaran_realisasi'] = $this->normalizeCurrency($data['anggaran_realisasi'] ?? null);

        try {
            $this->db->table('laporan_kegiatan')->insert($data);
            $id_laporan_baru = $this->db->insertID();

            // Upload folder ke root/uploads/laporan/
            $uploadPath = ROOTPATH . 'uploads/laporan/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Handle uploads
            $fileDokumenLaporan = $this->request->getFile('dokumen_laporan');
            if ($fileDokumenLaporan && $fileDokumenLaporan->isValid() && !$fileDokumenLaporan->hasMoved()) {
                $newName = 'laporan_' . $id_laporan_baru . '_' . time() . '.' . $fileDokumenLaporan->getExtension();
                $fileDokumenLaporan->move($uploadPath, $newName);
                $this->db->table('laporan_kegiatan')->where('id_laporan', $id_laporan_baru)->update(['dokumen_laporan' => $newName]);
            }

            $fileDokumenFoto = $this->request->getFile('dokumen_foto');
            if ($fileDokumenFoto && $fileDokumenFoto->isValid() && !$fileDokumenFoto->hasMoved()) {
                $newName = 'foto_' . $id_laporan_baru . '_' . time() . '.pdf';
                $fileDokumenFoto->move($uploadPath, $newName);
                $this->db->table('laporan_kegiatan')->where('id_laporan', $id_laporan_baru)->update(['dokumen_foto' => $newName]);
            }

            $fileDokumenAbsensi = $this->request->getFile('dokumen_absensi');
            if ($fileDokumenAbsensi && $fileDokumenAbsensi->isValid() && !$fileDokumenAbsensi->hasMoved()) {
                $newName = 'absensi_' . $id_laporan_baru . '_' . time() . '.' . $fileDokumenAbsensi->getExtension();
                $fileDokumenAbsensi->move($uploadPath, $newName);
                $this->db->table('laporan_kegiatan')->where('id_laporan', $id_laporan_baru)->update(['dokumen_absensi' => $newName]);
            }

            return redirect()->to(site_url('master/kegiatan/laporan/' . $data['id_kegiatan']))
                ->with('success', 'Laporan berhasil dibuat.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal membuat laporan: ' . $e->getMessage());
        }
    }

    // Detail laporan (JSON)
    public function detail_laporan($id_laporan)
    {
        $laporan = $this->db->table('laporan_kegiatan lk')
            ->select('lk.*, k.nama_kegiatan, k.tanggal_mulai, k.tanggal_selesai, a.nama_lengkap as pembuat_laporan')
            ->join('kegiatan k', 'lk.id_kegiatan = k.id_kegiatan')
            ->join('anggota a', 'lk.created_by = a.id_anggota', 'left')
            ->where('lk.id_laporan', $id_laporan)
            ->get()->getRowArray();

        if (!$laporan) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Laporan tidak ditemukan'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data'    => $laporan
        ]);
    }

    // Update status laporan (approval workflow)
    public function update_status_laporan($id_laporan)
    {
        $status  = $this->request->getPost('status');
        $catatan = $this->request->getPost('catatan_pemeriksa');

        $allowed_status = ['Draft', 'Diserahkan', 'Ditinjau', 'Revisi', 'Disetujui'];
        if (!in_array($status, $allowed_status, true)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $update_data = ['status_laporan' => $status];
        if ($catatan) {
            $update_data['catatan_pemeriksa'] = $catatan;
        }

        try {
            $this->db->table('laporan_kegiatan')
                ->where('id_laporan', $id_laporan)
                ->update($update_data);

            return redirect()->back()->with('success', 'Status laporan berhasil diupdate.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal update status: ' . $e->getMessage());
        }
    }

    // Update laporan (konten) via form edit
    public function update_laporan($id_laporan)
    {
        // Ambil laporan lama
        $laporan = $this->db->table('laporan_kegiatan')->where('id_laporan', $id_laporan)->get()->getRowArray();
        if (!$laporan) {
            return redirect()->back()->with('error', 'Laporan tidak ditemukan.');
        }

        // Cek akses
        if (!$this->checkLaporanAccess($laporan['id_kegiatan'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengedit laporan ini.');
        }

        $rules = [
            'jenis_laporan'            => 'required|in_list[Laporan Awal,Laporan Akhir,Laporan Keuangan,Laporan Evaluasi]',
            'jumlah_peserta_target'    => 'permit_empty|integer',
            'jumlah_peserta_hadir'     => 'permit_empty|integer',
            'rating_kepuasan_peserta'  => 'permit_empty|decimal|less_than_equal_to[5.00]',
            'sumber_dana'              => 'permit_empty|max_length[255]',
            'keterangan_keuangan'      => 'permit_empty',
            'dokumen_laporan'          => 'permit_empty|uploaded[dokumen_laporan]|max_size[dokumen_laporan,5120]|ext_in[dokumen_laporan,pdf,doc,docx,xls,xlsx]',
            'dokumen_foto'             => 'permit_empty|uploaded[dokumen_foto]|max_size[dokumen_foto,10240]|ext_in[dokumen_foto,pdf]',
            'dokumen_absensi'          => 'permit_empty|uploaded[dokumen_absensi]|max_size[dokumen_absensi,3072]|ext_in[dokumen_absensi,pdf,doc,docx,xls,xlsx]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal')->with('errors', $this->validator->getErrors());
        }

        $post = $this->request->getPost();

        // Backfill anggaran jika kosong dari data kegiatan
        $kg = $this->kegiatanModel->select('anggaran_diajukan, anggaran_disahkan')->find($laporan['id_kegiatan']);
        $anggaranRencana   = $post['anggaran_rencana']   ?? null;
        $anggaranRealisasi = $post['anggaran_realisasi'] ?? null;
        
        if ($anggaranRencana === '' || $anggaranRencana === null) {
            $anggaranRencana = $kg['anggaran_diajukan'] ?? null;
        }
        if ($anggaranRealisasi === '' || $anggaranRealisasi === null) {
            $anggaranRealisasi = $kg['anggaran_disahkan'] ?? null;
        }

        $updateData = [
            'jenis_laporan'            => $post['jenis_laporan'],
            'jumlah_peserta_target'    => $post['jumlah_peserta_target'] !== '' ? $post['jumlah_peserta_target'] : null,
            'jumlah_peserta_hadir'     => $post['jumlah_peserta_hadir'] !== '' ? $post['jumlah_peserta_hadir'] : null,
            'rating_kepuasan_peserta'  => $post['rating_kepuasan_peserta'] !== '' ? $post['rating_kepuasan_peserta'] : null,
            'ringkasan_kegiatan'       => $post['ringkasan_kegiatan'] ?? null,
            'pencapaian_target'        => $post['pencapaian_target'] ?? null,
            'kendala_hambatan'         => $post['kendala_hambatan'] ?? null,
            'pembelajaran'             => $post['pembelajaran'] ?? null,
            'rekomendasi'              => $post['rekomendasi'] ?? null,
            'anggaran_rencana'         => $this->normalizeCurrency($anggaranRencana),
            'anggaran_realisasi'       => $this->normalizeCurrency($anggaranRealisasi),
            'sumber_dana'              => $post['sumber_dana'] ?? null,
            'keterangan_keuangan'      => $post['keterangan_keuangan'] ?? null,
        ];

        // Upload folder ke root/uploads/laporan/
        $uploadPath = ROOTPATH . 'uploads/laporan/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // Handle dokumen_laporan
        $fileDokumenLaporan = $this->request->getFile('dokumen_laporan');
        if ($fileDokumenLaporan && $fileDokumenLaporan->isValid() && !$fileDokumenLaporan->hasMoved()) {
            // Hapus file lama jika ada
            if (!empty($laporan['dokumen_laporan']) && file_exists($uploadPath . $laporan['dokumen_laporan'])) {
                unlink($uploadPath . $laporan['dokumen_laporan']);
            }
            $newName = 'laporan_' . $id_laporan . '_' . time() . '.' . $fileDokumenLaporan->getExtension();
            $fileDokumenLaporan->move($uploadPath, $newName);
            $updateData['dokumen_laporan'] = $newName;
        }

        // Handle dokumen_foto
        $fileDokumenFoto = $this->request->getFile('dokumen_foto');
        if ($fileDokumenFoto && $fileDokumenFoto->isValid() && !$fileDokumenFoto->hasMoved()) {
            if (!empty($laporan['dokumen_foto']) && file_exists($uploadPath . $laporan['dokumen_foto'])) {
                unlink($uploadPath . $laporan['dokumen_foto']);
            }
            $newName = 'foto_' . $id_laporan . '_' . time() . '.pdf';
            $fileDokumenFoto->move($uploadPath, $newName);
            $updateData['dokumen_foto'] = $newName;
        }

        // Handle dokumen_absensi
        $fileDokumenAbsensi = $this->request->getFile('dokumen_absensi');
        if ($fileDokumenAbsensi && $fileDokumenAbsensi->isValid() && !$fileDokumenAbsensi->hasMoved()) {
            if (!empty($laporan['dokumen_absensi']) && file_exists($uploadPath . $laporan['dokumen_absensi'])) {
                unlink($uploadPath . $laporan['dokumen_absensi']);
            }
            $newName = 'absensi_' . $id_laporan . '_' . time() . '.' . $fileDokumenAbsensi->getExtension();
            $fileDokumenAbsensi->move($uploadPath, $newName);
            $updateData['dokumen_absensi'] = $newName;
        }

        try {
            $this->db->table('laporan_kegiatan')->where('id_laporan', $id_laporan)->update($updateData);
            return redirect()->to(site_url('master/kegiatan/laporan/' . $laporan['id_kegiatan']))
                ->with('success', 'Laporan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui laporan: ' . $e->getMessage());
        }
    }

    // Helper: normalisasi string rupiah ke numeric decimal
    private function normalizeCurrency($value)
    {
        if ($value === null || $value === '') return null;
        $clean = preg_replace('/[^\d,\.]/', '', (string)$value); // sisakan digit, koma, titik
        // hapus pemisah ribuan umum
        $clean = str_replace('.', '', $clean);
        // ubah koma menjadi titik (desimal)
        $clean = str_replace(',', '.', $clean);
        return is_numeric($clean) ? $clean : null;
    }

    // Helper: cek akses untuk admin, pengurus
    private function checkAccess(array $allowedRoles): bool
    {
        $userLevel = session()->get('level');
        return in_array($userLevel, $allowedRoles, true);
    }

    /**
     * Helper: cek akses laporan
     * Admin dan Pengurus bisa akses semua
     * Anggota hanya bisa jika dia panitia aktif dari kegiatan ini
     */
    private function checkLaporanAccess($id_kegiatan): bool
    {
        $userLevel = session()->get('level');
        $idAnggota = session()->get('id_anggota');

        // Admin dan Pengurus bisa akses semua
        if (in_array($userLevel, ['superadmin', 'admin', 'pengurus'], true)) {
            return true;
        }

        // Cek apakah user adalah panitia aktif dari kegiatan ini
        $isPanitia = $this->db->table('panitia_kegiatan')
            ->where('id_kegiatan', $id_kegiatan)
            ->where('id_anggota', $idAnggota)
            ->where('status', 'Aktif')
            ->countAllResults() > 0;

        return $isPanitia;
    }
}
