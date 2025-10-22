<?php

namespace App\Controllers\Laporan;

use App\Controllers\BaseController;
use App\Models\Laporan\LaporanModel;
use Dompdf\Dompdf;
use Dompdf\Options;

class Laporan extends BaseController
{
    protected $laporanModel;

    public function __construct()
    {
        // Inisialisasi model di constructor
        $this->laporanModel = new LaporanModel();
    }

    // Menampilkan Laporan Keanggotaan
    public function keanggotaan()
    {
        $data = [
            'title'   => 'Laporan Keanggotaan',
            'laporan' => $this->laporanModel->getLaporanKeanggotaan()
        ];
        return view('laporan/keanggotaan', $data);
    }

    // Export PDF Keanggotaan
    public function exportKeanggotaanPDF()
    {
        $data = [
            'title'   => 'Laporan Keanggotaan',
            'laporan' => $this->laporanModel->getLaporanKeanggotaan()
        ];
        return $this->generatePDF('laporan/pdf/keanggotaan_pdf', $data, 'Laporan_Keanggotaan');
    }

    // Menampilkan Laporan Kepengurusan
    public function kepengurusan()
    {
        $data = [
            'title'   => 'Laporan Kepengurusan',
            'laporan' => $this->laporanModel->getLaporanKepengurusan()
        ];
        return view('laporan/kepengurusan', $data);
    }

    // Export PDF Kepengurusan
    public function exportKepengurusanPDF()
    {
        $data = [
            'title'   => 'Laporan Kepengurusan',
            'laporan' => $this->laporanModel->getLaporanKepengurusan()
        ];
        return $this->generatePDF('laporan/pdf/kepengurusan_pdf', $data, 'Laporan_Kepengurusan');
    }

    // Menampilkan Laporan Kegiatan
    public function kegiatan()
    {
        $data = [
            'title'   => 'Laporan Kegiatan & Program Kerja',
            'laporan' => $this->laporanModel->getLaporanKegiatan()
        ];
        return view('laporan/kegiatan', $data);
    }

    // Export PDF Kegiatan
    public function exportKegiatanPDF()
    {
        $data = [
            'title'   => 'Laporan Kegiatan & Program Kerja',
            'laporan' => $this->laporanModel->getLaporanKegiatan()
        ];
        return $this->generatePDF('laporan/pdf/kegiatan_pdf', $data, 'Laporan_Kegiatan');
    }

    // Menampilkan Laporan Keuangan
    public function keuangan()
    {
        // Check authorization
        $session = \Config\Services::session();
        $level = $session->get('level') ?? '';
        
        if ($level !== 'admin' && $level !== 'pengurus') {
            return redirect()->to(base_url('laporan/kegiatan'))
                ->with('error', 'Anda tidak memiliki akses ke Laporan Keuangan. Hubungi BPH jika memerlukan informasi keuangan.');
        }

        $data = [
            'title'   => 'Laporan Keuangan Kegiatan (Internal BPH)',
            'laporan' => $this->laporanModel->getLaporanKeuangan()
        ];
        
        return view('laporan/keuangan', $data);
    }

    // Export PDF Keuangan
    public function exportKeuanganPDF()
    {
        // Check authorization
        $session = \Config\Services::session();
        $level = $session->get('level') ?? '';
        
        if ($level !== 'admin' && $level !== 'pengurus') {
            return redirect()->to(base_url('laporan/kegiatan'))
                ->with('error', 'Anda tidak memiliki akses untuk export Laporan Keuangan.');
        }

        $data = [
            'title'   => 'Laporan Keuangan Kegiatan',
            'laporan' => $this->laporanModel->getLaporanKeuangan()
        ];
        return $this->generatePDF('laporan/pdf/keuangan_pdf', $data, 'Laporan_Keuangan');
    }

    // Menampilkan Laporan Evaluasi
    public function evaluasi()
    {
        // Check authorization
        $session = \Config\Services::session();
        $level = $session->get('level') ?? '';
        
        if ($level !== 'admin' && $level !== 'pengurus') {
            return redirect()->to(base_url('laporan/kegiatan'))
                ->with('error', 'Anda tidak memiliki akses ke Laporan Evaluasi. Data evaluasi bersifat internal untuk perbaikan organisasi.');
        }

        $data = [
            'title'   => 'Laporan Evaluasi Kegiatan (Internal BPH)',
            'laporan' => $this->laporanModel->getLaporanEvaluasi()
        ];
        return view('laporan/evaluasi', $data);
    }

    // Export PDF Evaluasi
    public function exportEvaluasiPDF()
    {
        // Check authorization
        $session = \Config\Services::session();
        $level = $session->get('level') ?? '';
        
        if ($level !== 'admin' && $level !== 'pengurus') {
            return redirect()->to(base_url('laporan/kegiatan'))
                ->with('error', 'Anda tidak memiliki akses untuk export Laporan Evaluasi.');
        }

        $data = [
            'title'   => 'Laporan Evaluasi Kegiatan',
            'laporan' => $this->laporanModel->getLaporanEvaluasi()
        ];
        return $this->generatePDF('laporan/pdf/evaluasi_pdf', $data, 'Laporan_Evaluasi');
    }

    // Menampilkan Laporan Partisipasi
    public function partisipasi()
    {
        $data = [
            'title'   => 'Laporan Panitia & Partisipasi',
            'laporan' => $this->laporanModel->getLaporanPartisipasi()
        ];
        return view('laporan/partisipasi', $data);
    }

    // Export PDF Partisipasi
    public function exportPartisipasiPDF()
    {
        $data = [
            'title'   => 'Laporan Panitia & Partisipasi',
            'laporan' => $this->laporanModel->getLaporanPartisipasi()
        ];
        return $this->generatePDF('laporan/pdf/partisipasi_pdf', $data, 'Laporan_Partisipasi');
    }

    // Helper function untuk generate PDF
    private function generatePDF($view, $data, $filename)
    {
        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');
        
        $dompdf = new Dompdf($options);
        
        // Load HTML dari view
        $html = view($view, $data);
        
        // Load HTML ke Dompdf
        $dompdf->loadHtml($html);
        
        // Set ukuran dan orientasi kertas - UBAH KE PORTRAIT
        $dompdf->setPaper('A4', 'portrait');
        
        // Render PDF
        $dompdf->render();
        
        // Output PDF (D = download, I = inline/preview)
        $dompdf->stream($filename . '_' . date('Y-m-d') . '.pdf', ['Attachment' => true]);
    }
}