<?php
namespace App\Controllers;

use App\Models\Kerjasama;

class Referensi extends BaseController
{
    // Dashboard view
    public function dashboard()
    {
        return view('menu/dashboard'); 
    }
    
    // Halaman utama
    public function index()
    {
        return view('menu/index');
    }

    // BENTUK KEGIATAN
    public function ref_bk()
    {
        $kerjasamaModel = new Kerjasama();
        $data['kegiatan'] = $kerjasamaModel->getAllKegiatan();
        return view('referensi/bentuk_kegiatan', $data);
    }

    // Form untuk menambah data kegiatan
    public function ref_addbk()
    {
        return view('referensi/ref_addbk'); // Ganti nama file jika diperlukan
    }

    // Tambah data kegiatan
    public function ref_add()
    {
        $kerjasamaModel = new Kerjasama();
    
        if (!$this->validate([
            'kd_kegiatan' => 'required',
            'nm_bentukkegiatan' => 'required',
            'keterangan' => 'required',
            'status' => 'required'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
    
        // Data yang akan disimpan ke database
        $data = [
            'kd_kegiatan' => $this->request->getPost('kd_kegiatan'),
            'nm_bentukkegiatan' => $this->request->getPost('nm_bentukkegiatan'),
            'keterangan' => $this->request->getPost('keterangan'),
            'status' => $this->request->getPost('status')
        ];
    
        // Simpan data ke database
        $kerjasamaModel->insert($data);
    
        // Redirect ke halaman daftar kegiatan dengan pesan sukses
        session()->setFlashdata('success', 'Data berhasil ditambahkan.');
        return redirect()->to('/referensi/ref_bk');
    }

    // Hapus data kegiatan
    public function ref_delete($id)
    {
        $kerjasamaModel = new Kerjasama();

        if ($kerjasamaModel->find($id)) {
            $kerjasamaModel->delete($id);
            session()->setFlashdata('success', 'Record deleted successfully.');
        } else {
            session()->setFlashdata('error', 'Record not found.');
        }

        return redirect()->to('/referensi/ref_bk');
    }

    // Edit data kegiatan
    public function ref_edit($id)
    {
        $kerjasamaModel = new Kerjasama();
        $data['kegiatan'] = $kerjasamaModel->find($id);

        if (empty($data['kegiatan'])) {
            session()->setFlashdata('error', 'Record not found.');
            return redirect()->to('/referensi/ref_bk');
        }

        return view('referensi/ref_editbk', $data);
    }

    // Update data kegiatan
    public function ref_update($id)
    {
        $kerjasamaModel = new Kerjasama();

        if (!$this->validate([
            'nm_bentukkegiatan' => 'required',
            'keterangan' => 'required',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nm_bentukkegiatan' => $this->request->getPost('nm_bentukkegiatan'),
            'keterangan' => $this->request->getPost('keterangan'),
            'kd_kegiatan' => $this->request->getPost('kd_kegiatan'),
            'status' => $this->request->getPost('status'),
        ];

        $kerjasamaModel->update($id, $data);
        session()->setFlashdata('success', 'Record updated successfully.');
        return redirect()->to('/referensi/ref_bk');
    }

     // Menampilkan data status kerjasama
    public function ref_kerjasama()
    {
        $kerjasamaModel = new Kerjasama();
        $data['kerjasama'] = $kerjasamaModel->getAllKerjasama();

        return view('referensi/status_kerjasama', $data);
    }
// Hapus Data Kerjasama
        public function ref_deleteks($id)
    {
        $kerjasamaModel = new Kerjasama();

        if ($kerjasamaModel->deleteKerjasama($id)) {
            session()->setFlashdata('success', 'Data berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Data tidak ditemukan.');
        }

        return redirect()->to('/referensi/ref_kerjasama');
    }
     // Form Edit Data Kerjasama
     public function ref_editks($id)
     {
        $kerjasamaModel = new Kerjasama();
    
        // Ambil data berdasarkan ID dari tabel tbl_statuskerjasama
        $data['kerjasama'] = $kerjasamaModel->getKerjasamaById($id);
    
        if (empty($data['kerjasama'])) {
            session()->setFlashdata('error', 'Data tidak ditemukan.');
            return redirect()->to('/referensi/ref_kerjasama');
        }
    
        return view('referensi/ref_editks', $data);
    } 
    // Update Data Kerjasama
    public function ref_updateks($id)
    {
        $kerjasamaModel = new Kerjasama();

        // Validasi input form
        if (!$this->validate([
        'nm_status' => 'required',
        'ket'       => 'required',
        'status'    => 'required'
        ])) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Data yang akan diperbarui
        $data = [
        'nm_status' => $this->request->getPost('nm_status'),
        'ket'       => $this->request->getPost('ket'),
        'status'    => $this->request->getPost('status')
        ];

        $kerjasamaModel->updateKerjasama($id, $data);
        session()->setFlashdata('success', 'Data berhasil diperbarui.');
        return redirect()->to('/referensi/ref_kerjasama');
    }
    
    // tambah data kerjasama
    public function ref_addks()
    {
    // Menampilkan form tambah data
    return view('referensi/ref_addks');
    }

    public function ref_storeks()
    {
        $kerjasamaModel = new Kerjasama();

        // Validasi input
        if (!$this->validate([
            'nm_status' => 'required',
            'ket'       => 'required',
            'status'    => 'required'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Data yang akan disimpan
        $data = [
            'nm_status' => $this->request->getPost('nm_status'),
            'ket'       => $this->request->getPost('ket'),
            'status'    => $this->request->getPost('status')
        ];

        // Simpan data ke database
        $kerjasamaModel->insertKerjasama($data);

        // Redirect ke halaman status kerjasama dengan pesan sukses
        session()->setFlashdata('success', 'Data berhasil ditambahkan.');
        return redirect()->to('/referensi/ref_kerjasama');
        }

        // Menampilkan data status kerjasama
        public function ref_kriteriaMitra()
        {
        $kerjasamaModel = new Kerjasama();
        $data['kriteria'] = $kerjasamaModel->getAllKriteria();

        return view('referensi/kriteria_mitra', $data);
        }
        public function ref_addkriteria()
        {
        // Menampilkan form tambah data
        return view('referensi/ref_addkri');
        }
    
        public function ref_storekriteria()
    {
        $kerjasamaModel = new Kerjasama();

        if (!$this->validate([
            'kode_klasifikasi' => 'required',
            'nm_klasifikasi'   => 'required',
            'keterangan'       => 'required',
            'status'           => 'required'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'kode_klasifikasi' => $this->request->getPost('kode_klasifikasi'),
            'nm_klasifikasi'   => $this->request->getPost('nm_klasifikasi'),
            'keterangan'       => $this->request->getPost('keterangan'),
            'status'           => $this->request->getPost('status')
        ];

        if ($kerjasamaModel->insertKriteria($data)) {
            session()->setFlashdata('success', 'Data berhasil ditambahkan.');
            return redirect()->to('/referensi/ref_kriteriaMitra');
        } else {
            session()->setFlashdata('error', 'Gagal menambahkan data.');
            return redirect()->back()->withInput();
        }
    }
        // Menampilkan data status kerjasama
        public function ref_sumberDana()
        {
        $kerjasamaModel = new Kerjasama();
        $data['sumberdana'] = $kerjasamaModel->getAllSumberdana();

        return view('referensi/sumber_dana', $data);
        }
        public function ref_addSumberdana()
        {
        // Menampilkan form tambah data
        return view('referensi/ref_addsumberdana');
        }
    
        public function ref_storeSumberdana()
    {
        $kerjasamaModel = new Kerjasama();

        if (!$this->validate([
            'sumber_dana' => 'required',
            'keterangan'       => 'required',
            'status'           => 'required'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'sumber_dana' => $this->request->getPost('sumber_dana'),
            'keterangan'       => $this->request->getPost('keterangan'),
            'status'           => $this->request->getPost('status')
        ];

        if ($kerjasamaModel->insertSumberdana($data)) {
            session()->setFlashdata('success', 'Data berhasil ditambahkan.');
            return redirect()->to('/referensi/ref_sumberdana');
        } else {
            session()->setFlashdata('error', 'Gagal menambahkan data.');
            return redirect()->back()->withInput();
        }
    }
    public function ref_deletesumberdana($id)
    {
        $kerjasamaModel = new Kerjasama();

        if ($kerjasamaModel->deleteSumberdana($id)) {
            session()->setFlashdata('success', 'Data berhasil dihapus.');
        } else {
            session()->setFlashdata('error', 'Data tidak ditemukan.');
        }

        return redirect()->to('/referensi/ref_sumberdana');
    }
     // Form Edit Data Sumber dana
     public function ref_editsumberdana($id)
     {
         $kerjasamaModel = new Kerjasama();
     
         // Ambil data berdasarkan ID dari tabel tbl_sumberdana
         $data['sumberdana'] = $kerjasamaModel->getSumberdanaById($id);
     
         if (empty($data['sumberdana'])) {
             session()->setFlashdata('error', 'Data tidak ditemukan.');
             return redirect()->to('/referensi/ref_sumberdana');
         }
     
         return view('referensi/ref_editsumberdana', $data);
     } 
     
     // Update Data Sumber Dana
     public function ref_updatedana($id)
     {
         $kerjasamaModel = new Kerjasama();
     
         // Validasi input form
         if (!$this->validate([
             'sumber_dana' => 'required',
             'keterangan' => 'required',
             'status' => 'required'
         ])) {
             return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
         }
     
         // Data yang akan diperbarui
         $data = [
             'sumber_dana' => $this->request->getPost('sumber_dana'),
             'keterangan' => $this->request->getPost('keterangan'),
             'status' => $this->request->getPost('status')
         ];
     
         $kerjasamaModel->updateSumberdana($id, $data);
         session()->setFlashdata('success', 'Data berhasil diperbarui.');
         return redirect()->to('/referensi/ref_sumberdana');
     }
     
}