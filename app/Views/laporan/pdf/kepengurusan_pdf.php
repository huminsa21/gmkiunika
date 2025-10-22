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
        .badge { padding: 3px 8px; border-radius: 3px; display: inline-block; }
        .bg-success { background-color: #28a745; color: white; }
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
                <th class="text-center">No</th>
                <th>Nama Lengkap</th>
                <th>Jabatan</th>
                <th>Periode Mulai</th>
                <th>Periode Selesai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data untuk ditampilkan.</td>
                </tr>
            <?php else: ?>
                <?php 
                $no = 1;
                foreach ($laporan as $row): 
                ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= esc($row['nama_lengkap']); ?></td>
                        <td><?= esc($row['nama_jabatan']); ?></td>
                        <td><?= date('d M Y', strtotime($row['tanggal_mulai'])); ?></td>
                        <td><?= date('d M Y', strtotime($row['tanggal_selesai'])); ?></td>
                        <td><?= esc($row['status_jabatan']); ?></td>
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
