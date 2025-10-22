<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class MonitorG extends BaseController
{
    public function __construct()
    {
        // Constructor
    }

    /**
     * Dashboard untuk monitoring general
     */
    public function dashboard()
    {
        // Check if user is logged in
        if (!session()->get('username')) {
            return redirect()->to('/auth/index');
        }

        // Resolve display name from anggota via session/tb_user
        $session = session();
        $displayName = $session->get('username') ?? 'User';
        $db = \Config\Database::connect();

        if ($session->has('id_anggota')) {
            $row = $db->table('anggota')->select('nama_lengkap')
                ->where('id_anggota', $session->get('id_anggota'))
                ->get()->getRowArray();
            if (!empty($row['nama_lengkap'])) {
                $displayName = $row['nama_lengkap'];
            }
        } else {
            // Fallback: map tb_user.username -> anggota
            $row = $db->table('tb_user u')
                ->select('a.nama_lengkap')
                ->join('anggota a', 'a.id_anggota = u.id_anggota', 'left')
                ->where('u.username', $session->get('username'))
                ->get()->getRowArray();
            if (!empty($row['nama_lengkap'])) {
                $displayName = $row['nama_lengkap'];
            }
        }

        $data = [
            'title' => 'Dashboard Monitoring',
            'displayName' => $displayName
        ];

        return view('monitorG/dashboard', $data);
    }

    /**
     * Method untuk mendapatkan data chart
     */
    public function getChartData()
    {
        $db = \Config\Database::connect();

        // Kegiatan by status (ensure all 3 statuses always present)
        $statusList = ['Perencanaan', 'Berjalan', 'Selesai'];
        $kegiatanByStatus = array_fill_keys($statusList, 0);

        $rowsStatus = $db->table('kegiatan')
            ->select('status, COUNT(*) AS total')
            ->groupBy('status')
            ->get()
            ->getResultArray();

        foreach ($rowsStatus as $row) {
            $st = $row['status'];
            if (isset($kegiatanByStatus[$st])) {
                $kegiatanByStatus[$st] = (int)$row['total'];
            }
        }

        $totalKegiatan = array_sum($kegiatanByStatus);
        $totalKegiatanSelesai = $kegiatanByStatus['Selesai'] ?? 0;

        // Tentukan id_komisariat aktif dari session/tb_user
        $session = session();
        $idKomisariat = $session->get('id_komisariat');
        if (empty($idKomisariat)) {
            $u = $db->table('tb_user')
                ->select('id_komisariat')
                ->where('username', $session->get('username'))
                ->get()
                ->getRowArray();
            if (!empty($u['id_komisariat'])) {
                $idKomisariat = $u['id_komisariat'];
            }
        }

        // Anggota by fakultas (DIFILTER berdasarkan komisariat yang sama)
        $builderFak = $db->table('anggota a')
            ->select('COALESCE(f.nama_fakultas, "Tidak Ditetapkan") AS label, COUNT(a.id_anggota) AS total', false)
            ->join('fakultas f', 'f.id_fakultas = a.id_fakultas', 'left');
        if (!empty($idKomisariat)) {
            $builderFak->where('a.id_komisariat', $idKomisariat);
        }
        $rowsFak = $builderFak
            ->groupBy('label')
            ->orderBy('label')
            ->get()
            ->getResultArray();
        $anggotaFak = [
            'labels' => array_column($rowsFak, 'label'),
            'data'   => array_map('intval', array_column($rowsFak, 'total'))
        ];

        // Anggota by prodi
        $rowsProdi = $db->table('anggota a')
            ->select('COALESCE(p.nama_prodi, "Tidak Ditetapkan") AS label, COUNT(a.id_anggota) AS total', false)
            ->join('program_studi p', 'p.id_prodi = a.id_program_studi', 'left')
            ->groupBy('label')
            ->orderBy('label')
            ->get()
            ->getResultArray();
        $anggotaProdi = [
            'labels' => array_column($rowsProdi, 'label'),
            'data'   => array_map('intval', array_column($rowsProdi, 'total'))
        ];

        // Anggota by angkatan (tahun masuk)
        $rowsAngkatan = $db->table('anggota')
            ->select('COALESCE(CAST(angkatan AS CHAR), "Tidak Diketahui") AS label, COUNT(*) AS total', false)
            ->groupBy('label')
            ->orderBy('label')
            ->get()
            ->getResultArray();
        $anggotaAngkatan = [
            'labels' => array_column($rowsAngkatan, 'label'),
            'data'   => array_map('intval', array_column($rowsAngkatan, 'total'))
        ];

        // Anggota by jenis kelamin
        $rowsJK = $db->table('anggota')
            ->select('jenis_kelamin, COUNT(*) AS total')
            ->groupBy('jenis_kelamin')
            ->get()
            ->getResultArray();

        $jkMap = ['L' => 'Laki-laki', 'P' => 'Perempuan'];
        $jkAgg = ['Laki-laki' => 0, 'Perempuan' => 0, 'Tidak Diketahui' => 0];
        foreach ($rowsJK as $r) {
            $label = $jkMap[$r['jenis_kelamin']] ?? 'Tidak Diketahui';
            $jkAgg[$label] += (int)$r['total'];
        }
        $anggotaJK = [
            'labels' => array_keys($jkAgg),
            'data'   => array_values($jkAgg)
        ];

        // Recent activities: 3 newest 'Selesai' by created_at
        $recentRows = $db->table('kegiatan')
            ->select('id_kegiatan, nama_kegiatan, created_at, status')
            ->where('status', 'Selesai')
            ->orderBy('created_at', 'DESC')
            ->limit(3)
            ->get()
            ->getResultArray();

        $recentKegiatan = array_map(static function ($r) {
            return [
                'id' => (int)$r['id_kegiatan'],
                'nama' => $r['nama_kegiatan'],
                'created_at' => $r['created_at'],
                'status' => $r['status'],
            ];
        }, $recentRows);

        // NEW: Data Performa Kegiatan (Rating)
        $ratingKegiatan = $db->table('laporan_kegiatan')
            ->select('AVG(rating_kepuasan_peserta) as avg_rating, COUNT(*) as total_laporan')
            ->where('rating_kepuasan_peserta >', 0)
            ->get()
            ->getRowArray() ?? ['avg_rating' => 0, 'total_laporan' => 0];

        // NEW: Data Keuangan
        $keuangan = $db->table('kegiatan')
            ->select('SUM(anggaran_diajukan) as total_diajukan, SUM(anggaran_disahkan) as total_disahkan')
            ->where('anggaran_diajukan >', 0)
            ->get()
            ->getRowArray() ?? ['total_diajukan' => 0, 'total_disahkan' => 0];

        // NEW: Data Partisipasi Anggota (Top 5)
        $partisipasi = $db->table('panitia_kegiatan p')
            ->select('a.nama_lengkap, COUNT(p.id_kegiatan) as total_kegiatan')
            ->join('anggota a', 'p.id_anggota = a.id_anggota')
            ->groupBy('p.id_anggota, a.nama_lengkap')
            ->orderBy('total_kegiatan', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // NEW: Data Kegiatan per Bulan (12 bulan terakhir)
        $kegiatanBulanan = $db->table('kegiatan')
            ->select("DATE_FORMAT(tanggal_mulai, '%Y-%m') as bulan, COUNT(*) as total", false)
            ->where('tanggal_mulai >=', date('Y-m-d', strtotime('-12 months')))
            ->groupBy("DATE_FORMAT(tanggal_mulai, '%Y-%m')", false)
            ->orderBy('bulan', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'totals' => [
                'kegiatan' => $totalKegiatan,
                'kegiatan_selesai' => $totalKegiatanSelesai
            ],
            'kegiatanByStatus' => [
                'labels' => array_values($statusList),
                'data'   => [
                    $kegiatanByStatus['Perencanaan'],
                    $kegiatanByStatus['Berjalan'],
                    $kegiatanByStatus['Selesai']
                ]
            ],
            'anggotaBy' => [
                'fakultas' => $anggotaFak,
                'prodi' => $anggotaProdi,
                'angkatan' => $anggotaAngkatan,
                'jenis_kelamin' => $anggotaJK
            ],
            'recentKegiatan' => $recentKegiatan,

            // NEW: tambahan data
            'avgRating' => (float)($ratingKegiatan['avg_rating'] ?? 0),
            'totalLaporan' => (int)($ratingKegiatan['total_laporan'] ?? 0),
            'totalDiajukan' => (float)($keuangan['total_diajukan'] ?? 0),
            'totalDisahkan' => (float)($keuangan['total_disahkan'] ?? 0),
            'partisipasiAnggota' => $partisipasi,
            'kegiatanBulanan' => $kegiatanBulanan
        ]);
    }
}