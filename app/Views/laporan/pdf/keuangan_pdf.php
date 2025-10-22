<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; }
        h1 { text-align: center; font-size: 18px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-success { color: #28a745; }
        .text-danger { color: #dc3545; }
        .header { margin-bottom: 30px; }
        .footer { margin-top: 30px; font-size: 8px; text-align: center; }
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
                <th>Nama Kegiatan</th>
                <th class="text-right">Taksasi Anggaran</th>
                <th class="text-right">Realisasi</th>
                <th class="text-right">Selisih</th>
                <th>Sumber Dana</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($laporan)): ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data untuk ditampilkan.</td>
                </tr>
            <?php else: ?>
                <?php 
                $no = 1;
                foreach ($laporan as $row): 
                    $selisih = $row['anggaran_realisasi'] - $row['anggaran_rencana'];
                ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= esc($row['nama_kegiatan']); ?></td>
                        <td class="text-right">Rp <?= number_format($row['anggaran_rencana'], 0, ',', '.'); ?></td>
                        <td class="text-right">Rp <?= number_format($row['anggaran_realisasi'], 0, ',', '.'); ?></td>
                        <td class="text-right <?= $selisih >= 0 ? 'text-success' : 'text-danger'; ?>">
                            Rp <?= number_format(abs($selisih), 0, ',', '.'); ?>
                        </td>
                        <td><?= esc($row['sumber_dana']); ?></td>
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
