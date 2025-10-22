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
        .text-right { text-align: right; }
        .badge { padding: 3px 8px; border-radius: 3px; display: inline-block; }
        .bg-info { background-color: #17a2b8; color: white; }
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
                <th>Nama Komisariat</th>
                <th>Status Keanggotaan</th>
                <th class="text-center">Total Anggota</th>
                <th class="text-center">Pria (L)</th>
                <th class="text-center">Wanita (P)</th>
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
                $totalAnggota = 0;
                $totalPria = 0;
                $totalWanita = 0;
                foreach ($laporan as $row): 
                    $totalAnggota += $row['total_anggota'];
                    $totalPria += $row['pria'];
                    $totalWanita += $row['wanita'];
                ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= esc($row['nama_komisariat']); ?></td>
                        <td><?= esc($row['status_keanggotaan']); ?></td>
                        <td class="text-center"><strong><?= esc($row['total_anggota']); ?></strong></td>
                        <td class="text-center"><?= esc($row['pria']); ?></td>
                        <td class="text-center"><?= esc($row['wanita']); ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr style="background-color: #e9ecef;">
                    <td colspan="3" class="text-right"><strong>TOTAL</strong></td>
                    <td class="text-center"><strong><?= $totalAnggota; ?></strong></td>
                    <td class="text-center"><strong><?= $totalPria; ?></strong></td>
                    <td class="text-center"><strong><?= $totalWanita; ?></strong></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer" style="position: fixed; bottom: 0; left: 0; width: 100%;">
        <p>Dokumen ini dicetak secara otomatis oleh sistem Monitor G</p>
    </div>
</body>
</html>
