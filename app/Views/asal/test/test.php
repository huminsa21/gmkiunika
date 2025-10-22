<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chart with ApexCharts in Multiple Cards</title>

    <!-- Tambahkan Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tambahkan ApexCharts CDN -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
</head>
<body>

    <div class="container mt-4">
        <div class="row">
            <!-- Card 1: Menampilkan data MOU, IA, MOA -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Data Kerjasama IA, MOU, MOA</h5>
                        <div id="chart1"></div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Menampilkan data lain -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Data Lainnya 1</h5>
                        <div id="chart2"></div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Menampilkan data lainnya -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Data Lainnya 2</h5>
                        <div id="chart3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var chartData = {
            categories: <?= json_encode($chartData['categories']); ?>,
            series: [{
                name: '<?= $chartData['series']['name']; ?>',
                data: <?= json_encode($chartData['series']['data']); ?>
            }]
        };

        // Konfigurasi chart untuk Card 1 (Data Kerjasama IA, MOU, MOA)
        var options1 = {
            chart: {
                type: 'bar',
                height: 350
            },
            series: [{
                name: 'Jumlah Kerjasama',
                data: chartData.series[0].data // Data untuk IA, MOU, MOA
            }],
            xaxis: {
                categories: chartData.categories // Kategori: IA, MOU, MOA
            },
            colors: ['#008FFB', '#00E396', '#FEB019'] // Warna untuk setiap bar
        };
        var chart1 = new ApexCharts(document.querySelector("#chart1"), options1);
        chart1.render();

        // Konfigurasi chart untuk Card 2 (Data lainnya)
        var options2 = {
            chart: {
                type: 'line', // Misal menggunakan line chart untuk variasi
                height: 350
            },
            series: [{
                name: 'Data Lainnya',
                data: [45, 55, 65] // Contoh data lainnya
            }],
            xaxis: {
                categories: ['A', 'B', 'C'] // Kategori lainnya
            },
            colors: ['#FEB019']
        };
        var chart2 = new ApexCharts(document.querySelector("#chart2"), options2);
        chart2.render();

        // Konfigurasi chart untuk Card 3 (Data lainnya)
        var options3 = {
            chart: {
                type: 'pie', // Misal menggunakan pie chart
                height: 350
            },
            series: [30, 50, 20], // Contoh data lainnya
            labels: ['X', 'Y', 'Z'] // Label untuk pie chart
        };
        var chart3 = new ApexCharts(document.querySelector("#chart3"), options3);
        chart3.render();
    </script>

    <!-- Tambahkan Bootstrap JS (opsional, jika butuh komponen Bootstrap JS) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
