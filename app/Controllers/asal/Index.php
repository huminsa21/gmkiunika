<?php
namespace App\Controllers;

use App\Models\TestModel;

class Index extends BaseController
{
    public function chart()
    {
        $model = new TestModel();

        // Ambil data untuk Bar Chart
        $barChartData = $model->getBarChartData();
        $barLabels = [];
        $barSeries = [[], [], []]; // MoA, MoU, IA

        foreach ($barChartData as $row) {
            $barLabels[] = $row['status'];
            $barSeries[0][] = (int) $row['MoA'];
            $barSeries[1][] = (int) $row['MoU'];
            $barSeries[2][] = (int) $row['IA'];
        }

        // Ambil data untuk Pie Chart dari database
        $pieChartData = $model->getPieChartData();
        $institusiAktif = [];
        $institusiTidakAktif = [];
        $totalAktif = 0;
        $totalTidakAktif = 0;

        // Memproses data dari query untuk institusi aktif dan tidak aktif
        foreach ($pieChartData as $row) {
            if ((int) $row['aktif'] > 0) {
                $institusiAktif[] = [
                    'nama' => $row['nm_institusi'],
                    'jumlah' => (int) $row['aktif']
                ];
                $totalAktif += (int) $row['aktif'];
            }
            if ((int) $row['tidak_aktif'] > 0) {
                $institusiTidakAktif[] = [
                    'nama' => $row['nm_institusi'],
                    'jumlah' => (int) $row['tidak_aktif']
                ];
                $totalTidakAktif += (int) $row['tidak_aktif'];
            }
        }

        // Labels untuk pie chart
        $pieLabels = ['Aktif', 'Tidak Aktif'];
        $pieSeries = [$totalAktif, $totalTidakAktif]; // Total data aktif dan tidak aktif

        // Pass data ke view
        $data = [
            'barLabels' => json_encode($barLabels),
            'barSeries' => json_encode($barSeries),
            'pieLabels' => json_encode($pieLabels),
            'pieSeries' => json_encode($pieSeries),
            'institusiAktif' => json_encode($institusiAktif),
            'institusiTidakAktif' => json_encode($institusiTidakAktif),
        ];

        return view('menu/dashboard', $data);
    }
}
