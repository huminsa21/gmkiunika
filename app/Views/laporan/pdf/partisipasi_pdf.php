<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1 { text-align: center; font-size: 18px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
        .header { margin-bottom: 30px; }
        .footer { margin-top: 30px; font-size: 9px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1><?= $title; ?></h1>
        <p class="text-center">Tanggal Cetak: <?= date('d F Y H:i'); ?> WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">Ranking</th>
                <th>Nama Lengkap Anggota</th>
                <th>Peran (Jabatan)</th>
                <th class="text-center">Jumlah Kepanitiaan</th>
                <th class="text-center">Level Partisipasi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data untuk ditampilkan.</td>
                </tr>
            <?php else: ?>
                <?php 
                $no = 1;
                usort($laporan, function($a, $b) {
                    return $b['jumlah_kepanitiaan'] - $a['jumlah_kepanitiaan'];
                });
                
                foreach ($laporan as $row): 
                    if($row['jumlah_kepanitiaan'] >= 5) {
                        $level = 'Sangat Aktif';
                    } elseif($row['jumlah_kepanitiaan'] >= 3) {
                        $level = 'Aktif';
                    } else {
                        $level = 'Kurang Aktif';
                    }
                ?>
                    <tr>
                        <td class="text-center"><strong><?= $no++; ?></strong></td>
                        <td><?= esc($row['nama_lengkap']); ?></td>
                        <td><?= esc($row['peran']); ?></td>
                        <td class="text-center"><strong><?= esc($row['jumlah_kepanitiaan']); ?></strong></td>
                        <td class="text-center"><?= $level; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

     <div class="footer" style="position: fixed; bottom: 0; left: 0; width: 100%;">
        <p>Dokumen ini dicetak secara otomatis oleh sistem Monitor G</p>
    </div>
</body>
</html>
