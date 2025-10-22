<?php

namespace App\Controllers;

use App\Models\UploadModel;  // Import model
use CodeIgniter\Controller;

class FileUploads extends Controller
{
    protected $uploadModel;

    public function __construct()
    {
        // Inisialisasi model
        $this->uploadModel = new UploadModel();
    }

    public function index()
    {
        // Tampilkan form upload
        return view('upload/upload_form');
    }

    public function upload()
    {
        $file = $this->request->getFile('document');  // Ambil file dari form

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();  // Nama random
            $filePath = WRITEPATH . 'uploads/' . $newName;

            // Pindahkan file ke folder uploads
            $file->move(WRITEPATH . 'uploads', $newName);

            // Simpan metadata ke database
            $this->uploadModel->save([
                'filename' => $file->getClientName(),  // Nama asli file
                'filepath' => $filePath                // Path file di server
            ]);

            return redirect()->to('fileuploads/lihat')->with('message', 'File berhasil diupload!');
        } else {
            return redirect()->back()->with('error', $file->getErrorString());
        }
    }

    public function lihat()
    {
        // Ambil semua file yang diupload dari database
        $data['uploads'] = $this->uploadModel->findAll();
        return view('upload/form_upload', $data);
    }
}
