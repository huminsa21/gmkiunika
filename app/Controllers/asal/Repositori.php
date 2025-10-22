<?php 

namespace App\Controllers;

use App\Models\RepositoriModel;

class Repositori extends BaseController
{
    protected $repositoriModel;

    public function __construct()
    {
        $this->repositoriModel = new RepositoriModel();
    }

    // Menampilkan daftar kerjasama untuk MoU
    public function repo_mou()
    {
        // Ambil semua data MoU dari model dengan filter yang sesuai
        $data['mou'] = $this->repositoriModel->getAllMou();
        
        // Tambahkan kode_kerjasama random baru untuk input selanjutnya (MoU)
        $data['kode_kerjasama'] = 'MoU-' . rand(1000, 9999); // contoh kode otomatis

        // Kirim data ke view repositori/mou
        return view('repositori/mou', $data);
    }

    // Fungsi untuk menambahkan data MoU
    public function add_mou()
    {
        // Panggil data dropdown dari model
        $dataDropdown = $this->repositoriModel->getDropdownData();
    
        // Tambahkan kode_kerjasama sebagai string acak dengan awalan MoU
        $dataDropdown['kode_kerjasama'] = 'MoU-' . rand(1000, 9999); // contoh kode otomatis
    
        // Kirimkan data ke view add_mou
        return view('repositori/add_mou', $dataDropdown);
    }
    
    // Fungsi untuk menyimpan data MoU ke dalam tiga tabel, termasuk upload file
    public function simpan()
    {
        // Ambil file dari form
        $file = $this->request->getFile('document');
    
        // Validasi file dan upload
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName(); // Nama file acak
            $file->move(WRITEPATH . 'uploads', $newName); // Pindahkan file

            // Ambil data dari form untuk tabel tbl_kerjasama
            $dataKerjasama = [
                'kode_kerjasama' => $this->request->getPost('kode_kerjasama'),
                'judul_kerjasama' => $this->request->getPost('judul_kerjasama'),
                'tgl_mulai' => $this->request->getPost('tanggal_awal'),
                'tgl_akhir' => $this->request->getPost('tanggal_akhir'),
                'deskripsi_kerjasama' => $this->request->getPost('deskripsi_kerjasama'),
                'filename' => $file->getClientName(), // Nama asli file
                'file_path' => 'uploads/' . $newName, // Path file
                'upload_at' => date('Y-m-d') // Tanggal upload
            ];

            // Simpan data ke tabel tbl_kerjasama
            $this->repositoriModel->insertKerjasama($dataKerjasama);
    
            // Ambil data mitra dari form
            $dataMitra = [
                'kode_klasifikasi' => $this->request->getPost('kode_kerjasama'),
                'nm_institusi' => $this->request->getPost('nm_instansi'),
                'status' => $this->request->getPost('status'),
            ];

            // Simpan data ke tabel tbl_mitra
            $this->repositoriModel->insertMitra($dataMitra);
    
            // Ambil data kegiatan dari form
            $dataKegiatan = [
                'nama_kegiatan' => $this->request->getPost('bentuk_kegiatan'),
                'sasaran' => $this->request->getPost('nm_sasaran'), // Menyimpan sasaran ke tabel kegiatan
                'indikator_kinerja' => $this->request->getPost('indikator_kinerja'),
                'nilai_kontrak' => $this->request->getPost('luaran'),
                'luaran' => $this->request->getPost('luaran'),
                'keterangan' => $this->request->getPost('keterangan'),
            ];

            // Simpan data ke tabel tbl_kegiatan
            $this->repositoriModel->insertKegiatan($dataKegiatan);

             // Ambil data penggiat dari form
                $dataPenggiat = [
                    'nm_instansi' => $this->request->getPost('nm_instansi'),
                    'alamat_pegiat' => $this->request->getPost('alamat_pegiat'), // pastikan field ini ada
                    'nm_penandatangan' => $this->request->getPost('nama_penandatangan'), // nama sesuai di database
                    'jabatan_pt' => $this->request->getPost('jabatan_pt'), 
                    'nm_penanggungjawab' => $this->request->getPost('nm_penanggungjawab'), 
                    'jabatan_pj' => $this->request->getPost('jabatan_pj'), 
                ];
        // Simpan data ke tabel penggiat_kerjasama
        $this->repositoriModel->insertPenggiat($dataPenggiat);

    
            return redirect()->to('/repositori/repo_mou')->with('message', 'Data MoU berhasil disimpan!');
        } else {
            // Jika file gagal di-upload, berikan pesan kesalahan
            return redirect()->back()->with('error', 'Gagal mengupload file: ' . $file->getErrorString());
        }
    }
    
    // Menampilkan daftar kerjasama untuk MoA
    public function repo_moa()
    {
        // Ambil hanya data MoA dari model
        $data['moa'] = $this->repositoriModel->getAllMoa();
        
        // Tambahkan kode_kerjasama random baru untuk input selanjutnya (MoA)
        $data['kode_kerjasama'] = 'MoA-' . rand(1000, 9999); // contoh kode otomatis
    
        // Kirim data ke view repositori/moa
        return view('repositori/moa', $data);
    }

    // Fungsi untuk menambahkan data MoA
    public function add_moa()
    {
        // Panggil data dropdown dari model
        $dataDropdown = $this->repositoriModel->getDropdownData();
    
        // Tambahkan kode_kerjasama sebagai string acak dengan awalan MoA
        $dataDropdown['kode_kerjasama'] = 'MoA-' . rand(1000, 9999); // contoh kode otomatis
    
        // Kirimkan data ke view add_moa
        return view('repositori/add_moa', $dataDropdown);
    }

    // Fungsi untuk menyimpan data MoA ke dalam tabel
            public function simpan_moa()
        {
            // Ambil file dari form
            $file = $this->request->getFile('document');

            // Validasi file dan upload
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName(); // Nama file acak
                $file->move(WRITEPATH . 'uploads', $newName); // Pindahkan file

                // Ambil data dari form untuk tabel tbl_kerjasama
                $dataKerjasama = [
                    'kode_kerjasama' => $this->request->getPost('kode_kerjasama'),
                    'judul_kerjasama' => $this->request->getPost('judul_kerjasama'),
                    'tgl_mulai' => $this->request->getPost('tanggal_awal'),
                    'tgl_akhir' => $this->request->getPost('tanggal_akhir'),
                    'deskripsi_kerjasama' => $this->request->getPost('deskripsi_kerjasama'),
                    'filename' => $file->getClientName(), // Nama asli file
                    'file_path' => 'uploads/' . $newName, // Path file
                    'upload_at' => date('Y-m-d') // Tanggal upload
                ];

                // Simpan data ke tabel tbl_kerjasama
                $this->repositoriModel->insertKerjasama($dataKerjasama);
                
                // Ambil data mitra dari form
                $dataMitra = [
                    'kode_klasifikasi' => $this->request->getPost('kode_kerjasama'),
                    'nm_institusi' => $this->request->getPost('nm_instansi'),
                    'status' => $this->request->getPost('status'),
                ];
                // Ambil data kegiatan dari form
                $dataKegiatan = [
                    'nama_kegiatan' => $this->request->getPost('bentuk_kegiatan'),
                    'sasaran' => $this->request->getPost('nm_sasaran'), // Menyimpan sasaran ke tabel kegiatan
                    'indikator_kinerja' => $this->request->getPost('indikator_kinerja'),
                    'nilai_kontrak' => $this->request->getPost('luaran'),
                    'luaran' => $this->request->getPost('luaran'),
                    'keterangan' => $this->request->getPost('keterangan'),
                ];
                // Simpan data ke tabel tbl_Kegiatan
                $this->repositoriModel->insertKegiatan($dataKegiatan);

                // Simpan data ke tabel tbl_mitra
                $this->repositoriModel->insertMitra($dataMitra);

                // Ambil data penggiat dari form
                $dataPenggiat = [
                    'nm_instansi' => $this->request->getPost('nm_instansi'),
                    'alamat_pegiat' => $this->request->getPost('alamat_pegiat'), // pastikan field ini ada
                    'nm_penandatangan' => $this->request->getPost('nama_penandatangan'), // nama sesuai di database
                    'jabatan_pt' => $this->request->getPost('jabatan_pt'), 
                    'nm_penanggungjawab' => $this->request->getPost('nm_penanggungjawab'), 
                    'jabatan_pj' => $this->request->getPost('jabatan_pj'), 
                ];

                // Simpan data ke tabel penggiat_kerjasama
                $this->repositoriModel->insertPenggiat($dataPenggiat);


                return redirect()->to('/repositori/repo_moa')->with('message', 'Data MoA berhasil disimpan!');
            } else {
                // Jika file gagal di-upload, berikan pesan kesalahan
                return redirect()->back()->with('error', 'Gagal mengupload file: ' . $file->getErrorString());
            }
        }


                                                                                            //////////
            
          public function repo_ia()
            {
                // Ambil semua data IA dari model
                $data['ia'] = $this->repositoriModel->getAllIA();
                
                // Tambahkan kode_kerjasama random baru untuk input selanjutnya (IA)
                $data['kode_kerjasama'] = 'IA-' . rand(1000, 9999); // contoh kode otomatis

                // Kirim data ke view repositori/ia
                return view('repositori/ia', $data);
            }


    // Fungsi untuk menambahkan data MoA
    public function add_ia()
    {
        // Panggil data dropdown dari model
        $dataDropdown = $this->repositoriModel->getDropdownData();
    
        // Tambahkan kode_kerjasama sebagai string acak dengan awalan MoA
        $dataDropdown['kode_kerjasama'] = 'IA-' . rand(1000, 9999); // contoh kode otomatis
    
        // Kirimkan data ke view add_moa
        return view('repositori/add_ia', $dataDropdown);
    }

    // Fungsi untuk menyimpan data MoA ke dalam tabel
            public function simpan_ia()
            {
                // Ambil file dari form
                $file = $this->request->getFile('document');

                // Validasi file dan upload
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName(); // Nama file acak
                    $file->move(WRITEPATH . 'uploads', $newName); // Pindahkan file

                    // Ambil data dari form untuk tabel tbl_kerjasama
                    $dataKerjasama = [
                        'kode_kerjasama' => $this->request->getPost('kode_kerjasama'),
                        'judul_kerjasama' => $this->request->getPost('judul_kerjasama'),
                        'tgl_mulai' => $this->request->getPost('tanggal_awal'),
                        'tgl_akhir' => $this->request->getPost('tanggal_akhir'),
                        'deskripsi_kerjasama' => $this->request->getPost('deskripsi_kerjasama'),
                        'filename' => $file->getClientName(), // Nama asli file
                        'file_path' => 'uploads/' . $newName, // Path file
                        'upload_at' => date('Y-m-d') // Tanggal upload
                    ];

                    // Simpan data ke tabel tbl_kerjasama
                    $this->repositoriModel->insertKerjasama($dataKerjasama);
                    
                    // Ambil data mitra dari form
                    $dataMitra = [
                        'kode_klasifikasi' => $this->request->getPost('kode_kerjasama'),
                        'nm_institusi' => $this->request->getPost('nm_instansi'),
                        'status' => $this->request->getPost('status'),
                    ];

                    // Simpan data ke tabel tbl_mitra
                    $this->repositoriModel->insertMitra($dataMitra);

                    // Ambil data kegiatan dari form
                    $dataKegiatan = [
                        'nama_kegiatan' => $this->request->getPost('bentuk_kegiatan'),
                        'sasaran' => $this->request->getPost('nm_sasaran'), // Menyimpan sasaran ke tabel kegiatan
                        'indikator_kinerja' => $this->request->getPost('indikator_kinerja'),
                        'nilai_kontrak' => $this->request->getPost('luaran'),
                        'luaran' => $this->request->getPost('luaran'),
                        'keterangan' => $this->request->getPost('keterangan'),
                    ];

                    // Simpan data ke tabel tbl_Kegiatan
                    $this->repositoriModel->insertKegiatan($dataKegiatan);

                    // Ambil data penggiat dari form
                    $dataPenggiat = [
                        'nm_instansi' => $this->request->getPost('nm_instansi'),
                        'alamat_pegiat' => $this->request->getPost('alamat_pegiat'), // pastikan field ini ada
                        'nm_penandatangan' => $this->request->getPost('nama_penandatangan'), // nama sesuai di database
                        'jabatan_pt' => $this->request->getPost('jabatan_pt'), 
                        'nm_penanggungjawab' => $this->request->getPost('nm_penanggungjawab'), 
                        'jabatan_pj' => $this->request->getPost('jabatan_pj'), 
                    ];

                    // Simpan data ke tabel penggiat_kerjasama
                    $this->repositoriModel->insertPenggiat($dataPenggiat);


                    return redirect()->to('/repositori/repo_ia')->with('message', 'Data IA berhasil disimpan!');
                } else {
                    // Jika file gagal di-upload, berikan pesan kesalahan
                    return redirect()->back()->with('error', 'Gagal mengupload file: ' . $file->getErrorString());
                }
            }
        // edit 

            public function repo_editia($id_kerjasama)
            {
                
                    // Ambil data IA berdasarkan id_kerjasama
                    $data['ia'] = $this->repositoriModel->getIADetail($id_kerjasama);
                
                    // Ambil data dropdown dari model
                    $dataDropdown = $this->repositoriModel->getDropdownData();
                
                    // Gabungkan data detail IA dan dropdown
                    $data = array_merge($data, $dataDropdown);
                
                    // Kirimkan data ke view edit IA
                    return view('repositori/edit_ia', $data);
                
            }

            public function update_ia($id_kerjasama)
            {
                // Ambil file dari form
                $file = $this->request->getFile('document');
                
                // Validasi file dan upload
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName(); // Nama file acak
                    $file->move(WRITEPATH . 'uploads', $newName); // Pindahkan file
                    $filename = $file->getClientName();
                    $file_path = 'uploads/' . $newName;
                } else {
                    // Jika file tidak di-upload, gunakan file lama
                    $filename = $this->request->getPost('existing_filename');
                    $file_path = $this->request->getPost('existing_file_path');
                }

                // Ambil data dari form untuk tabel tbl_kerjasama
                $dataKerjasama = [
                    'kode_kerjasama' => $this->request->getPost('kode_kerjasama'),
                    'judul_kerjasama' => $this->request->getPost('judul_kerjasama'),
                    'tgl_mulai' => $this->request->getPost('tanggal_awal'),
                    'tgl_akhir' => $this->request->getPost('tanggal_akhir'),
                    'deskripsi_kerjasama' => $this->request->getPost('deskripsi_kerjasama'),
                    'filename' => $filename, 
                    'file_path' => $file_path, 
                    'upload_at' => date('Y-m-d') 
                ];

                // Ambil data mitra dari form
                $dataMitra = [
                    'kode_klasifikasi' => $this->request->getPost('kode_kerjasama'),
                    'nm_institusi' => $this->request->getPost('nm_instansi'),
                    'status' => $this->request->getPost('status'),
                ];

                // Ambil data penggiat dari form
                $dataPenggiat = [
                    'nm_instansi' => $this->request->getPost('nm_instansi'),
                    'alamat_pegiat' => $this->request->getPost('alamat_pegiat'), 
                    'nm_penandatangan' => $this->request->getPost('nama_penandatangan'), 
                    'jabatan_pt' => $this->request->getPost('jabatan_pt'), 
                    'nm_penanggungjawab' => $this->request->getPost('nm_penanggungjawab'), 
                    'jabatan_pj' => $this->request->getPost('jabatan_pj'), 
                ];

                 // Ambil data kegiatan dari form
                 $dataKegiatan = [
                    'nama_kegiatan' => $this->request->getPost('bentuk_kegiatan'),
                    'sasaran' => $this->request->getPost('nm_sasaran'), // Menyimpan sasaran ke tabel kegiatan
                    'indikator_kinerja' => $this->request->getPost('indikator_kinerja'),
                    'nilai_kontrak' => $this->request->getPost('luaran'),
                    'luaran' => $this->request->getPost('luaran'),
                    'keterangan' => $this->request->getPost('keterangan'),
                ];

                // Simpan data ke tabel tbl_Kegiatan
                $this->repositoriModel->insertKegiatan($dataKegiatan);
                // Update data IA
                $this->repositoriModel->updateIA($id_kerjasama, $dataKerjasama, $dataMitra, $dataPenggiat);

                return redirect()->to('/repositori/repo_ia')->with('message', 'Data IA berhasil diperbarui!');
            }

public function repo_editmou($id_kerjasama)
{
    
        // Ambil data MoU berdasarkan id_kerjasama
        $data['mou'] = $this->repositoriModel->getMoUDetail($id_kerjasama);
    
        // Ambil data dropdown dari model
        $dataDropdown = $this->repositoriModel->getDropdownData();
    
        // Gabungkan data detail MoU dan dropdown
        $data = array_merge($data, $dataDropdown);
    
        // Kirimkan data ke view edit MoU
        return view('repositori/edit_mou', $data);
    
}

public function update_mou($id_kerjasama)
{
    // Ambil file dari form
    $file = $this->request->getFile('document');
    
    // Validasi file dan upload
    if ($file && $file->isValid() && !$file->hasMoved()) {
        $newName = $file->getRandomName(); // Nama file acak
        $file->move(WRITEPATH . 'uploads', $newName); // Pindahkan file
        $filename = $file->getClientName();
        $file_path = 'uploads/' . $newName;
    } else {
        // Jika file tidak di-upload, gunakan file lama
        $filename = $this->request->getPost('existing_filename');
        $file_path = $this->request->getPost('existing_file_path');
    }

    // Ambil data dari form untuk tabel tbl_kerjasama
    $dataKerjasama = [
        'kode_kerjasama' => $this->request->getPost('kode_kerjasama'),
        'judul_kerjasama' => $this->request->getPost('judul_kerjasama'),
        'tgl_mulai' => $this->request->getPost('tanggal_awal'),
        'tgl_akhir' => $this->request->getPost('tanggal_akhir'),
        'deskripsi_kerjasama' => $this->request->getPost('deskripsi_kerjasama'),
        'filename' => $filename, 
        'file_path' => $file_path, 
        'upload_at' => date('Y-m-d')
    ];

    // Ambil data mitra dari form
    $dataMitra = [
        'kode_klasifikasi' => $this->request->getPost('kode_kerjasama'),
        'nm_institusi' => $this->request->getPost('nm_instansi'),
        'status' => $this->request->getPost('status'),
    ];

    // Ambil data kegiatan dari form
    $dataKegiatan = [
        'nama_kegiatan' => $this->request->getPost('bentuk_kegiatan'),
        'sasaran' => $this->request->getPost('nm_sasaran'),
        'indikator_kinerja' => $this->request->getPost('indikator_kinerja'),
        'nilai_kontrak' => $this->request->getPost('nilai_kontrak'),
        'luaran' => $this->request->getPost('luaran'),
    ];

    // Ambil data penggiat dari form
    $dataPenggiat = [
        'nm_instansi' => $this->request->getPost('nm_instansi'),
        'alamat_pegiat' => $this->request->getPost('alamat_pegiat'),
        'nm_penandatangan' => $this->request->getPost('nama_penandatangan'),
        'jabatan_pt' => $this->request->getPost('jabatan_pt'),
        'nm_penanggungjawab' => $this->request->getPost('nm_penanggungjawab'),
        'jabatan_pj' => $this->request->getPost('jabatan_pj'),
    ];

    // Update data MoU, Mitra, Penggiat, dan Kegiatan
    $this->repositoriModel->updateMoU($id_kerjasama, $dataKerjasama, $dataMitra, $dataPenggiat, $dataKegiatan);

    return redirect()->to('/repositori/repo_mou')->with('message', 'Data MoU berhasil diperbarui!');
}
    public function repo_editmoa($id_kerjasama)
    {
        
            // Ambil data MoU berdasarkan id_kerjasama
            $data['moa'] = $this->repositoriModel->getMoUDetail($id_kerjasama);
        
            // Ambil data dropdown dari model
            $dataDropdown = $this->repositoriModel->getDropdownData();
        
            // Gabungkan data detail MoU dan dropdown
            $data = array_merge($data, $dataDropdown);
        
            // Kirimkan data ke view edit MoU
            return view('repositori/edit_moa', $data);
        
    }

    public function update_moa($id_kerjasama)
    {
        // Ambil file dari form
        $file = $this->request->getFile('document');
        
        // Validasi file dan upload
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName(); // Nama file acak
            $file->move(WRITEPATH . 'uploads', $newName); // Pindahkan file
            $filename = $file->getClientName();
            $file_path = 'uploads/' . $newName;
        } else {
            // Jika file tidak di-upload, gunakan file lama
            $filename = $this->request->getPost('existing_filename');
            $file_path = $this->request->getPost('existing_file_path');
        }

        // Ambil data dari form untuk tabel tbl_kerjasama
        $dataKerjasama = [
            'kode_kerjasama' => $this->request->getPost('kode_kerjasama'),
            'judul_kerjasama' => $this->request->getPost('judul_kerjasama'),
            'tgl_mulai' => $this->request->getPost('tanggal_awal'),
            'tgl_akhir' => $this->request->getPost('tanggal_akhir'),
            'deskripsi_kerjasama' => $this->request->getPost('deskripsi_kerjasama'),
            'filename' => $filename, 
            'file_path' => $file_path, 
            'upload_at' => date('Y-m-d')
        ];

        // Ambil data mitra dari form
        $dataMitra = [
            'kode_klasifikasi' => $this->request->getPost('kode_kerjasama'),
            'nm_institusi' => $this->request->getPost('nm_instansi'),
            'status' => $this->request->getPost('status'),
        ];

        // Ambil data kegiatan dari form
        $dataKegiatan = [
            'nama_kegiatan' => $this->request->getPost('bentuk_kegiatan'),
            'sasaran' => $this->request->getPost('nm_sasaran'),
            'indikator_kinerja' => $this->request->getPost('indikator_kinerja'),
            'nilai_kontrak' => $this->request->getPost('nilai_kontrak'),
            'luaran' => $this->request->getPost('luaran'),
        ];

        // Ambil data penggiat dari form
        $dataPenggiat = [
            'nm_instansi' => $this->request->getPost('nm_instansi'),
            'alamat_pegiat' => $this->request->getPost('alamat_pegiat'),
            'nm_penandatangan' => $this->request->getPost('nama_penandatangan'),
            'jabatan_pt' => $this->request->getPost('jabatan_pt'),
            'nm_penanggungjawab' => $this->request->getPost('nm_penanggungjawab'),
            'jabatan_pj' => $this->request->getPost('jabatan_pj'),
        ];

        // Update data MoU, Mitra, Penggiat, dan Kegiatan
        $this->repositoriModel->updateMoU($id_kerjasama, $dataKerjasama, $dataMitra, $dataPenggiat, $dataKegiatan);

        return redirect()->to('/repositori/repo_moa')->with('message', 'Data MoA berhasil diperbarui!');
    }
public function deletemou($id_kerjasama)
    {
        // Mulai transaksi
        $this->repositoriModel->db->transBegin();
    
        try {
            // Hapus data dari tabel penggiat_kerjasama
            $this->repositoriModel->deletePenggiat($id_kerjasama);
            
            // Hapus data dari tabel tbl_kegiatan
            $this->repositoriModel->deleteKegiatan($id_kerjasama);
            
            // Hapus data dari tabel tbl_mitra
            $this->repositoriModel->deleteMitra($id_kerjasama);
            
            // Hapus data dari tabel tbl_kerjasama
            $this->repositoriModel->deleteKerjasama($id_kerjasama);
    
            // Jika semua berhasil
            if ($this->repositoriModel->db->transStatus() === FALSE) {
                // Rollback jika ada kesalahan
                $this->repositoriModel->db->transRollback();
                return redirect()->back()->with('error', 'Gagal menghapus data!');
            } else {
                // Commit jika tidak ada kesalahan
                $this->repositoriModel->db->transCommit();
                return redirect()->to('/repositori/repo_mou')->with('message', 'Data berhasil dihapus!');
            }
        } catch (\Exception $e) {
            // Rollback jika terjadi kesalahan
            $this->repositoriModel->db->transRollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    public function deletemoa($id_kerjasama)
    {
        // Mulai transaksi
        $this->repositoriModel->db->transBegin();
    
        try {
            // Hapus data dari tabel penggiat_kerjasama
            $this->repositoriModel->deletePenggiat($id_kerjasama);
            
            // Hapus data dari tabel tbl_kegiatan
            $this->repositoriModel->deleteKegiatan($id_kerjasama);
            
            // Hapus data dari tabel tbl_mitra
            $this->repositoriModel->deleteMitra($id_kerjasama);
            
            // Hapus data dari tabel tbl_kerjasama
            $this->repositoriModel->deleteKerjasama($id_kerjasama);
    
            // Jika semua berhasil
            if ($this->repositoriModel->db->transStatus() === FALSE) {
                // Rollback jika ada kesalahan
                $this->repositoriModel->db->transRollback();
                return redirect()->back()->with('error', 'Gagal menghapus data!');
            } else {
                // Commit jika tidak ada kesalahan
                $this->repositoriModel->db->transCommit();
                return redirect()->to('/repositori/repo_mou')->with('message', 'Data berhasil dihapus!');
            }
        } catch (\Exception $e) {
            // Rollback jika terjadi kesalahan
            $this->repositoriModel->db->transRollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    public function deleteia($id_kerjasama)
    {
        // Mulai transaksi
        $this->repositoriModel->db->transBegin();
    
        try {
            // Hapus data dari tabel penggiat_kerjasama
            $this->repositoriModel->deletePenggiat($id_kerjasama);
            
            // Hapus data dari tabel tbl_kegiatan
            $this->repositoriModel->deleteKegiatan($id_kerjasama);
            
            // Hapus data dari tabel tbl_mitra
            $this->repositoriModel->deleteMitra($id_kerjasama);
            
            // Hapus data dari tabel tbl_kerjasama
            $this->repositoriModel->deleteKerjasama($id_kerjasama);
    
            // Jika semua berhasil
            if ($this->repositoriModel->db->transStatus() === FALSE) {
                // Rollback jika ada kesalahan
                $this->repositoriModel->db->transRollback();
                return redirect()->back()->with('error', 'Gagal menghapus data!');
            } else {
                // Commit jika tidak ada kesalahan
                $this->repositoriModel->db->transCommit();
                return redirect()->to('/repositori/repo_mou')->with('message', 'Data berhasil dihapus!');
            }
        } catch (\Exception $e) {
            // Rollback jika terjadi kesalahan
            $this->repositoriModel->db->transRollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    public function test_data()
    {
      
        // Kirim data ke view repositori/mou
        return view('repositori/test');
    }


}