<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AnggotaModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx; 

class Anggota extends BaseController
{
    protected $anggotaModel;
    protected $helpers = ['form'];

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
    }

    /**
     * Menampilkan daftar semua anggota.
     */
    public function index()
    {
        $data = [
            'title'        => 'Daftar Anggota',
            'anggota'      => $this->anggotaModel->getAllWithRelations(),
            'programStudi' => $this->_getProgramStudi(),
            'fakultas'     => $this->_getFakultas(),
            'universitas'  => $this->_getUniversitas(),
            'komisariat'   => $this->_getKomisariat(),
            'cabang'       => $this->_getCabang(),
            'maps'         => $this->_getDropdownMaps(),
        ];
        return view('anggota/index', $data);
    }
    
    /**
     * Menampilkan form untuk membuat anggota baru.
     */
    public function new()
    {
        $data = [
            'title' => 'Tambah Anggota Baru',
            'programStudi' => $this->_getProgramStudi(),
            'fakultas'     => $this->_getFakultas(),
            'universitas'  => $this->_getUniversitas(),
            'komisariat'   => $this->_getKomisariat(),
            'cabang'       => $this->_getCabang(),
            'maps'         => $this->_getDropdownMaps(),
        ];
        return view('anggota/new', $data);
    }

    /**
     * Menyimpan data anggota baru dari form.
     */
    public function create()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'email' => 'permit_empty|valid_email|is_unique[anggota.email]',
            'nik' => 'permit_empty|max_length[16]|regex_match[/^\d+$/]|is_unique[anggota.nik]',
            'keterangan' => 'permit_empty|max_length[500]',
            'foto' => [
                'rules' => 'permit_empty|max_size[foto,1024]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran gambar terlalu besar. Maksimal 1MB.',
                    'is_image' => 'File yang diupload bukan gambar.',
                    'mime_in' => 'File yang diupload bukan gambar.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();

        if (!empty($data['nim']) && empty($data['nik'])) {
            $data['nik'] = $data['nim'];
        }
        unset($data['nim']);

        // map no_hp -> no_telepon (kompatibel dengan schema baru)
        if (!empty($data['no_hp']) && empty($data['no_telepon'])) {
            $data['no_telepon'] = $data['no_hp'];
        }
        unset($data['no_hp']);
        
        // Convert empty strings to null for foreign keys
        $foreignKeys = ['id_program_studi', 'id_fakultas', 'id_universitas', 'id_komisariat', 'id_cabang'];
        foreach ($foreignKeys as $key) {
            if (isset($data[$key]) && $data[$key] === '') {
                $data[$key] = null;
            }
        }
        
        // Handle upload file foto
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $newName = $foto->getRandomName();
            $foto->move(FCPATH . 'uploads/foto_anggota', $newName);
            $data['foto'] = $newName;
        }

        if ($this->anggotaModel->save($data)) {
            return redirect()->to(site_url('anggota'))->with('success', 'Anggota baru berhasil ditambahkan.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan anggota.');
        }
    }

    /**
     * Menampilkan form untuk mengedit anggota.
     */
    public function edit($id)
    {
        $anggotaData = $this->anggotaModel->find($id);
        if (!$anggotaData) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Anggota dengan ID ' . $id . ' tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Data Anggota',
            'anggota' => $anggotaData,
            'programStudi' => $this->_getProgramStudi(),
            'fakultas'     => $this->_getFakultas(),
            'universitas'  => $this->_getUniversitas(),
            'komisariat'   => $this->_getKomisariat(),
            'cabang'       => $this->_getCabang(),
            // Tambah: maps relasi untuk dependent dropdown (tanpa API)
            'maps'         => $this->_getDropdownMaps(),
        ];

        // Preload dependent lists berdasarkan data tersimpan
        $idCabang = $anggotaData['id_cabang'] ?? null;
        $idUniv   = $anggotaData['id_universitas'] ?? null;
        $idFak    = $anggotaData['id_fakultas'] ?? null;

        if ($idCabang) {
            $komModel = new \App\Models\Master\KomisariatModel();
            $data['komisariatFiltered'] = $komModel->where('id_cabang', $idCabang)->findAll();

            $univModel = new \App\Models\Master\UniversitasModel();
            $data['universitasFiltered'] = $univModel->where('id_cabang', $idCabang)->findAll();
        } else {
            $data['komisariatFiltered'] = [];
            $data['universitasFiltered'] = [];
        }

        if ($idUniv) {
            $fakModel = new \App\Models\Master\FakultasModel();
            $data['fakultasFiltered'] = $fakModel->where('id_universitas', $idUniv)->findAll();
        } else {
            $data['fakultasFiltered'] = [];
        }

        if ($idFak) {
            // gunakan ProdiModel untuk preload prodi sesuai fakultas
            $prodiModel = new \App\Models\Master\ProdiModel();
            $data['prodiFiltered'] = $prodiModel->where('id_fakultas', $idFak)->findAll();
        } else {
            $data['prodiFiltered'] = [];
        }

        return view('anggota/edit', $data);
    }

    /**
     * Mengupdate data anggota berdasarkan ID.
     */
    public function update($id)
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'email' => "permit_empty|valid_email|is_unique[anggota.email,id_anggota,{$id}]",
            'nik' => "permit_empty|max_length[16]|regex_match[/^\d+$/]|is_unique[anggota.nik,id_anggota,{$id}]",
            'keterangan' => 'permit_empty|max_length[500]',
            'foto' => [
                'rules' => 'permit_empty|max_size[foto,1024]|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran gambar terlalu besar. Maksimal 1MB.',
                    'is_image' => 'File yang diupload bukan gambar.',
                    'mime_in' => 'File yang diupload bukan gambar.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getVar();

        // kompatibilitas lama: jika masih ada 'nim', map ke 'nik'
        if (!empty($data['nim']) && empty($data['nik'])) {
            $data['nik'] = $data['nim'];
        }
        unset($data['nim']);

        // map no_hp -> no_telepon (kompatibel dengan schema baru)
        if (!empty($data['no_hp']) && empty($data['no_telepon'])) {
            $data['no_telepon'] = $data['no_hp'];
        }
        unset($data['no_hp']);
        
        // Convert empty strings to null for foreign keys
        $foreignKeys = ['id_program_studi', 'id_fakultas', 'id_universitas', 'id_komisariat', 'id_cabang'];
        foreach ($foreignKeys as $key) {
            if (isset($data[$key]) && $data[$key] === '') {
                $data[$key] = null;
            }
        }
        
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $fotoLama = $this->request->getPost('foto_lama');
            if ($fotoLama && file_exists(FCPATH . 'uploads/foto_anggota/' . $fotoLama)) {
                unlink(FCPATH . 'uploads/foto_anggota/' . $fotoLama);
            }
            
            $newName = $foto->getRandomName();
            $foto->move(FCPATH . 'uploads/foto_anggota', $newName);
            $data['foto'] = $newName;
        } else {
            unset($data['foto']);
        }
        
        unset($data['foto_lama']);
        unset($data['_method']);
        
        if ($this->anggotaModel->update($id, $data)) {
            return redirect()->to(site_url('anggota'))->with('success', 'Data anggota berhasil diperbarui.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data anggota.');
        }
    }

    /**
     * Menghapus anggota berdasarkan ID.
     */
    public function delete($id)
    {
        $anggota = $this->anggotaModel->find($id);
        if (!$anggota) {
            return redirect()->to('/anggota')->with('error', 'Data anggota tidak ditemukan.');
        }
        
        if ($anggota['foto'] && file_exists(FCPATH . 'uploads/foto_anggota/' . $anggota['foto'])) {
            unlink(FCPATH . 'uploads/foto_anggota/' . $anggota['foto']);
        }

        if ($this->anggotaModel->delete($id)) {
            return redirect()->to(site_url('anggota'))->with('success', 'Anggota berhasil dihapus.');
        } else {
            return redirect()->to(site_url('anggota'))->with('error', 'Gagal menghapus anggota.');
        }
    }

    /**
     * Menyediakan file template Excel untuk diunduh.
     */
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header kolom (ubah ke status baru)
        $headers = [
            'nama_lengkap', 'nama_panggilan', 'jenis_kelamin (L/P)', 'tempat_lahir', 'tanggal_lahir (YYYY-MM-DD)',
            'alamat', 'no_telepon', 'email', 'nik', 'angkatan',
            'status_keanggotaan (Anggota Biasa/Anggota Luar Biasa/Masa Perkenalan)', 'keterangan'
        ];
        $sheet->fromArray($headers, NULL, 'A1');

        // Styling header
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4CAF50']]
        ];
        $sheet->getStyle('A1:L1')->applyFromArray($headerStyle);

        // Auto-size columns
        foreach (range('A', 'L') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'template_import_anggota.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit();
    }

    /**
     * Mengimpor data anggota dari file Excel.
     */
    public function import()
    {
        $file = $this->request->getFile('excel_file');

        if (!$file || !$file->isValid() || $file->getMimeType() != 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') {
            return redirect()->back()->with('error', 'File tidak valid. Harap unggah file .xlsx yang benar.');
        }

        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($file->getTempName());
        $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $dataToInsert = [];
        $errors = [];
        $successCount = 0;

        // Lewati baris header
        for ($i = 2; $i <= count($sheetData); $i++) {
            $rowData = [
                'nama_lengkap'       => trim($sheetData[$i]['A']),
                'nama_panggilan'     => trim($sheetData[$i]['B']),
                'jenis_kelamin'      => strtoupper(trim($sheetData[$i]['C'])),
                'tempat_lahir'       => trim($sheetData[$i]['D']),
                'tanggal_lahir'      => trim($sheetData[$i]['E']) ?: null,
                'alamat'             => trim($sheetData[$i]['F']),
                'no_telepon'         => trim($sheetData[$i]['G']),
                'email'              => trim($sheetData[$i]['H']),
                // ubah NIM -> NIK (kolom I)
                'nik'                => preg_replace('/\D+/', '', trim($sheetData[$i]['I'] ?? '')),
                'angkatan'           => trim($sheetData[$i]['J']),
                'status_keanggotaan' => trim($sheetData[$i]['K']),
                'keterangan'         => trim($sheetData[$i]['L']),
            ];

            // Validasi dasar
            if (empty($rowData['nama_lengkap'])) {
                $errors[] = "Baris {$i}: Nama lengkap tidak boleh kosong.";
                continue;
            }
            if (!in_array($rowData['jenis_kelamin'], ['L', 'P', ''])) {
                $errors[] = "Baris {$i}: Jenis kelamin harus 'L' atau 'P'.";
                continue;
            }
            // Validasi status keanggotaan: gunakan status baru, default Anggota Biasa
            $allowedStatus = ['Anggota Biasa', 'Anggota Luar Biasa', 'Masa Perkenalan', ''];
            if (!in_array($rowData['status_keanggotaan'], $allowedStatus, true)) {
                 $rowData['status_keanggotaan'] = 'Anggota Biasa';
            }
            if ($rowData['status_keanggotaan'] === '') {
                 $rowData['status_keanggotaan'] = 'Anggota Biasa';
            }

            $dataToInsert[] = $rowData;
        }

        if (!empty($errors)) {
            return redirect()->back()->with('error', 'Gagal mengimpor data karena ada kesalahan.')
                                     ->with('import_errors', $errors);
        }

        if (empty($dataToInsert)) {
            return redirect()->back()->with('error', 'Tidak ada data untuk diimpor.');
        }

        // Gunakan insertBatch untuk efisiensi
        if ($this->anggotaModel->insertBatch($dataToInsert)) {
            $successCount = count($dataToInsert);
            return redirect()->to(site_url('anggota'))
                             ->with('success', 'Impor data berhasil.')
                             ->with('import_details', "{$successCount} data anggota baru berhasil ditambahkan.");
        } else {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data ke database.');
        }
    }

    // Sinkronisasi massal ke tb_user agar anggota bisa login tanpa input ulang
    public function syncUsers()
    {
        $userModel = new \App\Models\AuthModel();
        $anggotaList = $this->anggotaModel->findAll();

        $created = 0;
        $updated = 0;

        foreach ($anggotaList as $a) {
            $username = $a['nik'] ?? null;
            if (!$username) continue;

            $existing = $userModel->where('username', $username)->first();
            if (!$existing) {
                $userModel->insert([
                    'username'      => $username,
                    'password'      => md5($a['nama_lengkap'] ?? ''),
                    'level'         => 'anggota',
                    'id_anggota'    => $a['id_anggota'] ?? null,
                    'id_komisariat' => $a['id_komisariat'] ?? null,
                ]);
                $created++;
            } else { 
                // Akun sudah ada
                $toUpdate = [];
                
                // 1. Pengecekan Level: JANGAN ubah level jika saat ini sudah 'admin'.
                $current_level = $existing['level'] ?? '';
                
                if ($current_level !== 'anggota') {
                    // HANYA ubah ke 'anggota' jika level saat ini BUKAN 'anggota' DAN BUKAN 'admin'
                    if ($current_level !== 'admin') {
                        $toUpdate['level'] = 'anggota';
                    }
                    // Jika levelnya 'admin', maka dilewati (tidak dimasukkan ke $toUpdate)
                }

                // 2. Pengecekan ID Anggota (Wajib disinkronkan)
                if (($existing['id_anggota'] ?? null) !== ($a['id_anggota'] ?? null)) {
                    $toUpdate['id_anggota'] = $a['id_anggota'] ?? null;
                }
                
                // 3. Pengecekan ID Komisariat (Wajib disinkronkan)
                if (($existing['id_komisariat'] ?? null) !== ($a['id_komisariat'] ?? null)) {
                    $toUpdate['id_komisariat'] = $a['id_komisariat'] ?? null;
                }
                
                if (!empty($toUpdate)) {
                    $userModel->update($existing['id'], $toUpdate);
                    $updated++;
                }
            }
        }

        return redirect()->to(site_url('anggota'))
            ->with('success', "Sinkronisasi selesai. Dibuat: {$created}, Diperbarui: {$updated}.");
    }

    // Endpoint JSON untuk modal detail (dipanggil dari index via /anggota/detail/{id})
    public function detail($id)
    {
        $row = $this->anggotaModel->getWithRelations($id);
        if (!$row) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Data anggota tidak ditemukan'
            ]);
        }
        return $this->response->setJSON([
            'success' => true,
            'data' => $row
        ]);
    }

    // Dependent: cabang -> universitas
    public function universitasByCabang($id_cabang)
    {
        $model = new \App\Models\Master\UniversitasModel();
        $rows = $model->select('id_universitas, nama_universitas')->where('id_cabang', $id_cabang)->findAll();
        return $this->response->setJSON(['success' => true, 'data' => $rows]);
    }

    // Dependent: cabang -> komisariat
    public function komisariatByCabang($id_cabang)
    {
        $model = new \App\Models\Master\KomisariatModel();
        $rows = $model->select('komisariat.id_komisariat, komisariat.nama_komisariat')
            ->join('universitas', 'universitas.id_universitas = komisariat.id_universitas')
            ->where('universitas.id_cabang', $id_cabang)
            ->findAll();
        return $this->response->setJSON(['success' => true, 'data' => $rows]);
    }

    // Dependent: universitas -> fakultas
    public function fakultasByUniversitas($id_universitas)
    {
        $model = new \App\Models\Master\FakultasModel();
        $rows = $model->select('id_fakultas, nama_fakultas')->where('id_universitas', $id_universitas)->findAll();
        return $this->response->setJSON(['success' => true, 'data' => $rows]);
    }

    // Dependent: fakultas -> program studi
    public function prodiByFakultas($id_fakultas)
    {
        $model = new \App\Models\Master\ProdiModel();
        $rows = $model->select('id_prodi, nama_prodi')->where('id_fakultas', $id_fakultas)->findAll();
        return $this->response->setJSON(['success' => true, 'data' => $rows]);
    }

    // Fallback untuk resource route: kembalikan JSON detail
    public function show($id = null)
    {
        if ($id === null) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'ID tidak valid'
            ]);
        }

        $row = $this->anggotaModel->getWithRelations($id);
        if (!$row) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Data anggota tidak ditemukan'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => $row
        ]);
    }

    /**
     * View daftar hadir anggota per kegiatan (read-only)
     */
    public function absensi()
    {
        $db = \Config\Database::connect();
        $kegiatanModel = new \App\Models\Master\KegiatanModel();

        $id_kegiatan = $this->request->getGet('id_kegiatan');

        $kegiatanList = $kegiatanModel
            ->select('id_kegiatan, nama_kegiatan, tanggal_mulai, tanggal_selesai')
            ->orderBy('tanggal_mulai', 'DESC')
            ->orderBy('nama_kegiatan', 'ASC')
            ->findAll();

        // Jika kegiatan dipilih, tampilkan anggota beserta informasi apakah terdaftar sebagai panitia pada kegiatan tsb
        if ($id_kegiatan) {
            $anggota = $db->table('anggota a')
                ->select('a.*, 
                          p.nama_prodi as program_studi,
                          f.nama_fakultas as fakultas,
                          u.nama_universitas as universitas,
                          k.nama_komisariat as komisariat,
                          c.nama_cabang as cabang,
                          pk.peran as peran_panitia,
                          j.nama_jabatan as jabatan_panitia')
                ->join('panitia_kegiatan pk', 'pk.id_anggota = a.id_anggota AND pk.id_kegiatan = ' . (int) $id_kegiatan, 'left')
                ->join('jabatan j', 'j.id_jabatan = pk.id_jabatan_panitia', 'left')
                ->join('program_studi p', 'p.id_prodi = a.id_program_studi', 'left')
                ->join('fakultas f', 'f.id_fakultas = a.id_fakultas', 'left')
                ->join('universitas u', 'u.id_universitas = a.id_universitas', 'left')
                ->join('komisariat k', 'k.id_komisariat = a.id_komisariat', 'left')
                ->join('cabang c', 'c.id_cabang = a.id_cabang', 'left')
                ->orderBy('a.nama_lengkap', 'ASC')
                ->get()->getResultArray();
        } else {
            // Default: tampilkan semua anggota dengan relasi
            $anggota = $this->anggotaModel->getAllWithRelations();
        }

        $data = [
            'title'            => 'Daftar Hadir Anggota',
            'kegiatanList'     => $kegiatanList,
            'selectedKegiatan' => $id_kegiatan,
            'anggota'          => $anggota,
        ];

        return view('anggota/absensi', $data);
    }

    // Helper methods to get master data
    private function _getProgramStudi()
    {
        // gunakan ProdiModel (bukan ProgramStudiModel)
        $model = new \App\Models\Master\ProdiModel();
        return $model->findAll();
    }

    private function _getFakultas()
    {
        $model = new \App\Models\Master\FakultasModel();
        return $model->findAll();
    }

    private function _getUniversitas()
    {
        $model = new \App\Models\Master\UniversitasModel();
        return $model->findAll();
    }

    private function _getKomisariat()
    {
        $model = new \App\Models\Master\KomisariatModel();
        return $model->findAll();
    }

    private function _getCabang()
    {
        $model = new \App\Models\Master\CabangModel();
        return $model->findAll();
    }

    // Tambahan: Pemetaan relasi untuk dependent dropdown (tanpa API) berbasis ProdiModel
    private function _getDropdownMaps(): array
    {
        // Ambil relasi lengkap dari Prodi -> Fakultas -> Universitas -> Cabang via join
        $pm = new \App\Models\Master\ProdiModel();
        $rows = $pm->select(
                'program_studi.id_prodi, program_studi.nama_prodi, program_studi.id_fakultas,
                 fakultas.id_fakultas, fakultas.nama_fakultas, 
                 universitas.id_universitas, universitas.nama_universitas, 
                 cabang.id_cabang, cabang.nama_cabang'
            )
            ->join('fakultas', 'fakultas.id_fakultas = program_studi.id_fakultas')
            ->join('universitas', 'universitas.id_universitas = fakultas.id_universitas')
            ->join('cabang', 'cabang.id_cabang = universitas.id_cabang')
            ->findAll();

        $universitasByCabang   = [];
        $fakultasByUniversitas = [];
        $prodiByFakultas       = [];

        foreach ($rows as $r) {
            // universitas by cabang
            $cid = (int) $r['id_cabang'];
            $uid = (int) $r['id_universitas'];
            $fid = (int) $r['id_fakultas'];
            $pid = (int) $r['id_prodi'];

            if (!isset($universitasByCabang[$cid])) $universitasByCabang[$cid] = [];
            if (!array_key_exists($uid, array_column($universitasByCabang[$cid], 'id', null))) {
                // hindari duplikat universitas dalam cabang yang sama
                $exists = false;
                foreach ($universitasByCabang[$cid] as $u) {
                    if ($u['id'] === $uid) { $exists = true; break; }
                }
                if (!$exists) {
                    $universitasByCabang[$cid][] = [
                        'id'   => $uid,
                        'nama' => $r['nama_universitas'],
                    ];
                }
            }

            // fakultas by universitas
            if (!isset($fakultasByUniversitas[$uid])) $fakultasByUniversitas[$uid] = [];
            $existsF = false;
            foreach ($fakultasByUniversitas[$uid] as $f) {
                if ($f['id'] === $fid) { $existsF = true; break; }
            }
            if (!$existsF) {
                $fakultasByUniversitas[$uid][] = [
                    'id'   => $fid,
                    'nama' => $r['nama_fakultas'],
                ];
            }

            // prodi by fakultas
            if (!isset($prodiByFakultas[$fid])) $prodiByFakultas[$fid] = [];
            $prodiByFakultas[$fid][] = [
                'id'   => $pid,
                'nama' => $r['nama_prodi'],
            ];
        }

        // Komisariat: dikelompokkan per universitas (sesuai model yang Anda miliki)
        $km = new \App\Models\Master\KomisariatModel();
        $komRows = $km->select('komisariat.id_komisariat, komisariat.nama_komisariat, universitas.id_universitas, cabang.id_cabang')
            ->join('universitas', 'universitas.id_universitas = komisariat.id_universitas')
            ->join('cabang', 'cabang.id_cabang = universitas.id_cabang')
            ->findAll();

        $komisariatByUniversitas = [];
        $komisariatByCabang = []; // opsional untuk kenyamanan

        foreach ($komRows as $kr) {
            $uid = (int) $kr['id_universitas'];
            $cid = (int) $kr['id_cabang'];
            $kom = [
                'id'   => (int) $kr['id_komisariat'],
                'nama' => $kr['nama_komisariat'],
            ];
            if (!isset($komisariatByUniversitas[$uid])) $komisariatByUniversitas[$uid] = [];
            $komisariatByUniversitas[$uid][] = $kom;

            if (!isset($komisariatByCabang[$cid])) $komisariatByCabang[$cid] = [];
            $komisariatByCabang[$cid][] = $kom;
        }

        return [
            'universitasByCabang'    => $universitasByCabang,
            'fakultasByUniversitas'  => $fakultasByUniversitas,
            'prodiByFakultas'        => $prodiByFakultas,
            'komisariatByUniversitas'=> $komisariatByUniversitas,
            'komisariatByCabang'     => $komisariatByCabang,
        ];
    }
}