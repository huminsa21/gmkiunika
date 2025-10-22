<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DokumenModel;
use App\Models\PenggiatKerjasamaModel;
use App\Models\KegiatanModel;

class KegiatanController extends BaseController
{
    public function index()
{
    $dokumenModel = new DokumenModel();
    $kegiatanModel = new KegiatanModel();
    $penggiatModel = new PenggiatKerjasamaModel();

    $data['dokumen'] = $dokumenModel->getDokumenWithPenggiat();

    foreach ($data['dokumen'] as &$dokumen) {
        $dokumenId = $dokumen['id'];

        // Ambil semua penggiat kerja sama terkait dokumen ini
        $penggiat = $penggiatModel->where('dokumen_id', $dokumenId)->findAll();

        // Pihak pertama adalah instansi utama (ambil elemen pertama dari array)
        $dokumen['pihak_pertama'] = array_shift($penggiat); // Ambil dan hapus elemen pertama

        // Sisanya adalah mitra kerja sama
        $dokumen['mitra'] = $penggiat;

        // Ambil data kegiatan terkait
        $dokumen['kegiatan'] = $kegiatanModel->where('dokumen_id', $dokumenId)->findAll();
    }

    return view('kerjasama/repositori', $data);
    
}

public function getMitra()
{
    $db = \Config\Database::connect();
    $search = $this->request->getGet('search'); // Ambil parameter pencarian

    // Query mencari mitra berdasarkan nama institusi yang sesuai dengan pencarian
    $query = $db->query("SELECT id, nm_institusi FROM tbl_mitra WHERE nm_institusi LIKE '%$search%' AND status = 'Aktif'");
    $results = $query->getResultArray();

    log_message('info', 'Mitra search result: ' . json_encode($results)); // Log hasil pencarian
    return $this->response->setJSON($results);
}

public function getMitraDetail($id)
{
    $db = \Config\Database::connect();
    $query = $db->query("SELECT alamat FROM tbl_mitra WHERE id = ?", [$id]); // Query berdasarkan ID
    $result = $query->getRowArray();

    if ($result) {
        return $this->response->setJSON($result);
    } else {
        return $this->response->setJSON(['alamat' => 'Alamat tidak ditemukan'], 404);
    }
}
public function getMitraDetailByName()
{
    $namaInstansi = $this->request->getGet('nama_instansi');

    $db = \Config\Database::connect();
    $query = $db->query("SELECT alamat FROM tbl_mitra WHERE nm_institusi = ?", [$namaInstansi]);
    $result = $query->getRowArray();

    if ($result) {
        return $this->response->setJSON($result); // Kembalikan data jika ditemukan
    } else {
        return $this->response->setJSON(['alamat' => 'Alamat tidak ditemukan'], 404); // Tampilkan pesan error
    }
}

public function getBentukKegiatan()
{
    $db = \Config\Database::connect();
    $query = $db->query("SELECT id, nm_bentukkegiatan FROM tbl_bentukkegiatan WHERE status = 'on'");
    $results = $query->getResultArray();

    return $this->response->setJSON($results); // Kembalikan data dalam format JSON
}


public function create()
{
    $db = \Config\Database::connect(); // Koneksi database

    // Ambil data status aktif dari tbl_statuskerjasama
    $query = $db->query("SELECT id, nm_status FROM tbl_statuskerjasama WHERE status = 'on'");
    $data['status_options'] = $query->getResultArray();

    // Ambil data bentuk kegiatan dari tbl_bentukkegiatan
    $query = $db->query("SELECT id, nm_bentukkegiatan FROM tbl_bentukkegiatan WHERE status = 'on'");
    $data['bentuk_kegiatan_options'] = $query->getResultArray();

    // Ambil data jenis kerjasama dari tbl_bentukkerjasama
    $query = $db->query("SELECT id, nm_kerjasama FROM tbl_bentukkerjasasama WHERE status = 'on'");
    $data['jenis_kerjasama_options'] = $query->getResultArray();

    return view('crud/kegiatan_form', $data);
}


    public function view($id)
{
    $dokumenModel = new DokumenModel();
    $penggiatModel = new PenggiatKerjasamaModel();
    $kegiatanModel = new KegiatanModel();

    // Ambil data dokumen berdasarkan ID
    $data['dokumen'] = $dokumenModel->find($id);
    
    // Ambil data penggiat dan kegiatan berdasarkan dokumen_id
    $data['penggiat'] = $penggiatModel->where('dokumen_id', $id)->findAll();
    $data['kegiatan'] = $kegiatanModel->where('dokumen_id', $id)->findAll();

    return view('dokumen_view', $data); // Ganti dengan nama view yang sesuai
}

public function edit($id)
{
    $db = \Config\Database::connect();

    // Ambil data dokumen berdasarkan ID
    $dokumenModel = new DokumenModel();
    $penggiatModel = new PenggiatKerjasamaModel();
    $kegiatanModel = new KegiatanModel();

    $data['dokumen'] = $dokumenModel->find($id);
    $data['penggiat'] = $penggiatModel->where('dokumen_id', $id)->findAll();
    $data['kegiatan'] = $kegiatanModel->where('dokumen_id', $id)->findAll();

    // Ambil data status kerjasama
    $statusQuery = $db->query("SELECT nm_status FROM tbl_statuskerjasama WHERE status = 'on'");
    $data['status_options'] = $statusQuery->getResultArray();

    // Ambil data bentuk kegiatan
    $bentukQuery = $db->query("SELECT nm_bentukkegiatan FROM tbl_bentukkegiatan WHERE status = 'on'");
    $data['bentuk_kegiatan_options'] = $bentukQuery->getResultArray();

    // Ambil data jenis kerjasama dari tbl_bentukkerjasama
    $query = $db->query("SELECT id, nm_kerjasama FROM tbl_bentukkerjasasama WHERE status = 'on'");
    $data['jenis_kerjasama_options'] = $query->getResultArray();

    return view('crud/kegiatan_edit', $data);
}



public function update($id)
{
    $dokumenModel = new DokumenModel();
    $penggiatModel = new PenggiatKerjasamaModel();
    $kegiatanModel = new KegiatanModel();
    
    // Data dokumen dari input
    $dataDokumen = [
        'nm_kerjasama' => $this->request->getPost('dokumen')['nm_kerjasama'],
        'nomor_dokumen' => $this->request->getPost('dokumen')['nomor_dokumen'],
        'judul_kerjasama' => $this->request->getPost('dokumen')['judul_kerjasama'],
        'deskripsi' => $this->request->getPost('dokumen')['deskripsi'],
        'status' => $this->request->getPost('dokumen')['status'],
        'tanggal_awal' => $this->request->getPost('dokumen')['tanggal_awal'],
        'tanggal_akhir' => $this->request->getPost('dokumen')['tanggal_akhir'],
        'alokasi_anggaran' => $this->request->getPost('dokumen')['alokasi_anggaran'],
        'nilai_pendapatan' => $this->request->getPost('dokumen')['nilai_pendapatan']
    ];
    
    // Ambil file dokumen yang di-upload
    $dokumenFile = $this->request->getFile('dokumen');

    // Ambil dokumen lama
    $existingDokumen = $dokumenModel->find($id);

    if ($dokumenFile && $dokumenFile->isValid()) {
        // Hapus file lama jika ada
        $oldFilePath = WRITEPATH . '../public/' . $existingDokumen['dokumen'];
        if ($existingDokumen['dokumen'] && file_exists($oldFilePath)) {
            unlink($oldFilePath);
        }
        
        // Pindahkan file baru
        $newFileName = $dokumenFile->getRandomName();
        if ($dokumenFile->move(WRITEPATH . '../public/dokumen', $newFileName)) {
            $dataDokumen['dokumen'] = 'dokumen/' . $newFileName;
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memindahkan file baru.']);
        }
    } else {
        // Jika tidak ada file baru yang diunggah
        $dataDokumen['dokumen'] = $existingDokumen['dokumen'];
    }

    // Update data dokumen
    if (!$dokumenModel->update($id, $dataDokumen)) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal mengupdate dokumen.']);
    }

    // Update data penggiat
    $penggiatData = $this->request->getPost('penggiat');
    if (!empty($penggiatData['nama_instansi'])) {
        // Hapus data penggiat lama
        $penggiatModel->where('dokumen_id', $id)->delete();

        // Simpan penggiat baru
        foreach ($penggiatData['nama_instansi'] as $key => $value) {
            $penggiat = [
                'dokumen_id' => $id,
                'nama_instansi' => $penggiatData['nama_instansi'][$key],
                'alamat' => $penggiatData['alamat'][$key],
                'nama' => $penggiatData['nama'][$key],
                'jabatan' => $penggiatData['jabatan'][$key],
                'nama_penanggung_jawab' => $penggiatData['nama_penanggung_jawab'][$key] ?? null,
                'jabatan_penanggung_jawab' => $penggiatData['jabatan_penanggung_jawab'][$key] ?? null
            ];

            $penggiatModel->save($penggiat);
        }
    }

    // Update data kegiatan
    $kegiatanData = $this->request->getPost('kegiatan');
    if (!empty($kegiatanData['bentuk_kegiatan'])) {
        // Hapus data kegiatan lama
        $kegiatanModel->where('dokumen_id', $id)->delete();

        // Simpan kegiatan baru
        foreach ($kegiatanData['bentuk_kegiatan'] as $key => $value) {
            $kegiatan = [
                'dokumen_id' => $id,
                'bentuk_kegiatan' => $kegiatanData['bentuk_kegiatan'][$key],
                'nilai_kontrak' => $kegiatanData['nilai_kontrak'][$key],
                'sasaran' => $kegiatanData['sasaran'][$key],
                'indikator_kinerja' => $kegiatanData['indikator_kinerja'][$key],
                'keterangan' => $kegiatanData['keterangan'][$key]
            ];

            $kegiatanModel->save($kegiatan);
        }
    }

    return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil diupdate.']);
}



public function save()
{
    // Inisialisasi model
    $dokumenModel = new DokumenModel();
    $penggiatModel = new PenggiatKerjasamaModel();
    $kegiatanModel = new KegiatanModel();

    // Ambil data dari request POST
    $dokumenData = $this->request->getPost('dokumen');
    $penggiatData = $this->request->getPost('penggiat');
    $kegiatanData = $this->request->getPost('kegiatan');

    // Proses upload file dokumen
    $dokumenFile = $this->request->getFile('dokumen');
    $dokumenPath = null;

    // Debugging: Periksa apakah file diterima
    if ($dokumenFile === null || !$dokumenFile->isValid()) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Tidak ada file yang diterima atau file tidak valid.']);
    }

    // Validasi ekstensi file
    $validFileExtensions = ['pdf', 'doc', 'docx'];
    $extension = $dokumenFile->getClientExtension();

    if (in_array($extension, $validFileExtensions)) {
        // Pindahkan file ke direktori public/dokumen
        $targetDirectory = WRITEPATH . '../public/dokumen';
        $newFileName = $dokumenFile->getRandomName();

        if ($dokumenFile->move($targetDirectory, $newFileName)) {
            $dokumenPath = 'dokumen/' . $newFileName;
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memindahkan file.']);
        }
    } else {
        return $this->response->setJSON(['status' => 'error', 'message' => 'File harus berformat PDF, DOC, atau DOCX.']);
    }

    // Siapkan data dokumen
    $dataDokumen = [
        'nm_kerjasama' => $dokumenData['nm_kerjasama'], // Jenis Kerjasama
        'nomor_dokumen' => $dokumenData['nomor_dokumen'],
        'judul_kerjasama' => $dokumenData['judul_kerjasama'],
        'deskripsi' => $dokumenData['deskripsi'],
        'status' => $dokumenData['status'], // Simpan status kerjasama
        'tanggal_awal' => $dokumenData['tanggal_awal'],
        'tanggal_akhir' => $dokumenData['tanggal_akhir'],
        'alokasi_anggaran' => $dokumenData['alokasi_anggaran'],
        'nilai_pendapatan' => $dokumenData['nilai_pendapatan'],
        'dokumen' => $dokumenPath
    ];

    if (!$dokumenModel->save($dataDokumen)) {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan dokumen.']);
    }

    // Dapatkan ID dokumen yang baru disimpan
    $dokumenId = $dokumenModel->getInsertID();

    // Simpan data penggiat kerja sama
    if ($penggiatData && isset($penggiatData['nama_instansi'])) {
        foreach ($penggiatData['nama_instansi'] as $key => $value) {
            $penggiat = [
                'dokumen_id' => $dokumenId,
                'nama_instansi' => $penggiatData['nama_instansi'][$key],
                'alamat' => $penggiatData['alamat'][$key],
                'nama' => $penggiatData['nama'][$key],
                'jabatan' => $penggiatData['jabatan'][$key],
                'nama_penanggung_jawab' => $penggiatData['nama_penanggung_jawab'][$key] ?? null,
                'jabatan_penanggung_jawab' => $penggiatData['jabatan_penanggung_jawab'][$key] ?? null
            ];

            if (!$penggiatModel->save($penggiat)) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan penggiat.']);
            }
        }
    }

    // Simpan data kegiatan
    if ($kegiatanData && isset($kegiatanData['bentuk_kegiatan'])) {
        foreach ($kegiatanData['bentuk_kegiatan'] as $key => $value) {
            $kegiatan = [
                'dokumen_id' => $dokumenId,
                'bentuk_kegiatan' => $kegiatanData['bentuk_kegiatan'][$key],
                'nilai_kontrak' => $kegiatanData['nilai_kontrak'][$key],
                'sasaran' => $kegiatanData['sasaran'][$key],
                'indikator_kinerja' => $kegiatanData['indikator_kinerja'][$key],
                'keterangan' => $kegiatanData['keterangan'][$key]
            ];

            if (!$kegiatanModel->save($kegiatan)) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan kegiatan.']);
            }
        }
    }

    // Jika berhasil, kembalikan respons JSON sukses
    return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil disimpan.']);
}


public function delete($id)
{
    try {
        $dokumenModel = new DokumenModel();
        $penggiatModel = new PenggiatKerjasamaModel();
        $kegiatanModel = new KegiatanModel();

        // Dapatkan informasi dokumen berdasarkan ID
        $dokumen = $dokumenModel->find($id);

        if (!$dokumen) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Dokumen tidak ditemukan.']);
        }

        // Cek apakah dokumen memiliki file yang tersimpan
        if ($dokumen['dokumen']) {
            // Path file yang akan dihapus
            $filePath = WRITEPATH . '../public/' . $dokumen['dokumen'];

            // Hapus file dari folder public/dokumen jika ada
            if (file_exists($filePath)) {
                if (!unlink($filePath)) {
                    throw new \Exception('Gagal menghapus file: ' . $filePath);
                }
            }
        }

        // Hapus data terkait di tabel penggiat kerjasama
        if (!$penggiatModel->where('dokumen_id', $id)->delete()) {
            throw new \Exception('Gagal menghapus data penggiat kerjasama.');
        }

        // Hapus data terkait di tabel kegiatan
        if (!$kegiatanModel->where('dokumen_id', $id)->delete()) {
            throw new \Exception('Gagal menghapus data kegiatan.');
        }

        // Hapus data dokumen dari database
        if (!$dokumenModel->delete($id)) {
            throw new \Exception('Gagal menghapus dokumen.');
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Dokumen, kegiatan, dan penggiat kerjasama berhasil dihapus beserta file.']);

    } catch (\Exception $e) {
        // Tampilkan error jika ada kesalahan
        return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
    }
}



    
}
