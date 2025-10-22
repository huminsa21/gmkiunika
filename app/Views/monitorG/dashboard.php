<?= $this->extend('templates/doctype'); ?>

<!-- Tempat Edit Content -->
<?= $this->section('content'); ?>
    <!-- Content wrapper -->
    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxxl flex-grow-1 container-p-y">
            <div class="row gy-4">
                <!-- Welcome Section -->
                <div class="row">
                    <div class="col-lg-8 mb-4 order-0">
                        <div class="card">
                            <div class="d-flex align-items-end row">
                                <div class="col-sm-7">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary">
                                            Selamat Datang <?= esc($displayName ?? 'User') ?>! 🎉
                                        </h5>
                                        <p class="mb-4">
                                            Sistem Monitor Dan Evaluasi Kegiatan Organisasi Mahasiswa Universitas Katolik Santo Thomas Medan 🍀🍀🍀
                                        </p>
                                        <!-- NEW: ringkasan performa -->
                                        <div class="row">
                                            <div class="col-6">
                                                <small class="text-muted">Rating Kepuasan</small>
                                                <h4 class="text-warning" id="avgRating">0.0</h4>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Laporan Tersubmit</small>
                                                <h4 id="totalLaporan">0</h4>
                                            </div>
                                        </div>
                                        <!-- end NEW -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Statistics Cards -->
                    <div class="col-lg-4 col-md-4 order-1">
                        <div class="row">
                            <div class="col-lg-6 col-md-12 col-6 mb-4">
                                <!-- Total Kegiatan (sum of Perencanaan, Berjalan, Selesai) -->
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-title d-flex align-items-start justify-content-between">
                                            <div class="avatar flex-shrink-0">
                                                <span class="avatar-initial rounded-circle bg-primary text-white" style="font-size: 1.5rem;">📊</span>
                                            </div>
                                        </div>
                                        <span class="fw-semibold d-block mb-1">Total Kegiatan</span>
                                        <h3 class="card-title mb-2" id="totalKegiatan">0</h3>
                                    </div>
                                </div>
                            </div> 
                            <div class="col-lg-6 col-md-12 col-6 mb-4">
                                <!-- Kegiatan Selesai -->
                                <div class="card">
                                    <div class="card-body">
                                        <div class="card-title d-flex align-items-start justify-content-between">
                                            <div class="avatar flex-shrink-0">
                                                <span class="avatar-initial rounded-circle bg-success text-white" style="font-size: 1.5rem;">✅</span>
                                            </div>
                                        </div>
                                        <span class="fw-semibold d-block mb-1">Kegiatan Selesai</span>
                                        <h3 class="card-title mb-2" id="kegiatanSelesai">0</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- NEW: Keuangan Section -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <i class="bx bx-wallet text-info" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                                <span class="fw-semibold d-block mb-1">Taksasi Dana Kegiatan</span>
                                <h4 class="card-title mb-2" id="totalDiajukan">Rp 0</h4>
                                <small class="text-success fw-semibold">
                                    <i class="bx bx-up-arrow-alt"></i> Total taksasi dana
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <i class="bx bx-credit-card text-success" style="font-size: 2rem;"></i>
                                    </div>
                                </div>
                                <span class="fw-semibold d-block mb-1">Dana Digunakan</span>
                                <h4 class="card-title mb-2" id="totalDisahkan">Rp 0</h4>
                                <small class="text-success fw-semibold">
                                    <i class="bx bx-down-arrow-alt"></i> Total dana digunakan
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="row">
                    <!-- Statistik Anggota (switchable) -->
                    <div class="col-md-6 col-lg-6 col-xl-6 order-0 mb-4">
                        <div class="card h-100">
                            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                                <div class="card-title mb-0 d-flex align-items-center gap-3">
                                    <h5 class="m-0 me-2">Statistik Anggota</h5>
                                    <select id="anggotaGroupSelect" class="form-select form-select-sm" style="width:auto;">
                                        <option value="fakultas">Fakultas</option>
                                        <option value="prodi">Prodi</option>
                                        <option value="angkatan">Angkatan</option>
                                        <option value="jenis_kelamin">Jenis Kelamin</option>
                                    </select>
                                </div>
                            </div>
                            <div class="card-body">
                                <canvas id="anggotaChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Status Kegiatan Pie Chart -->
                    <div class="col-md-6 col-lg-6 col-xl-6 order-1 mb-4">
                        <div class="card h-100">
                            <div class="card-header d-flex align-items-center justify-content-between pb-0">
                                <div class="card-title mb-0">
                                    <h5 class="m-0 me-2">Status Kegiatan</h5>
                                </div>
                            </div>
                            <div class="card-body">
                                <canvas id="statusChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- NEW: Trend & Partisipasi -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="card-title m-0">Trend Kegiatan (12 Bulan)</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="trendChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="card-title m-0">Anggota Aktif (Top 5)</h5>
                            </div>
                            <div class="card-body">
                                <div id="partisipasiList"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Charts Row -->
                <div class="row">
                    <!-- Recent Activities -->
                    <div class="col-12 col-md-8 col-lg-4 order-3 order-md-2">
                        <div class="card h-100">
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <div class="card-title mb-0">
                                    <h5 class="m-0 me-2">Kegiatan Terbaru</h5>
                                </div>
                            </div>
                            <div class="card-body">
                                <ul class="p-0 m-0" id="recentActivities"></ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Initialize charts with empty data
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const anggotaCtx = document.getElementById('anggotaChart').getContext('2d');

        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: [],
                datasets: [{
                    data: [],
                    backgroundColor: [
                        'rgba(255, 205, 86, 0.9)',   // Perencanaan
                        'rgba(54, 162, 235, 0.9)',   // Berjalan
                        'rgba(75, 192, 192, 0.9)'    // Selesai
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        const anggotaChart = new Chart(anggotaCtx, {
            type: 'bar',
            data: {
                labels: [],
                datasets: [{
                    label: 'Jumlah Anggota',
                    data: [],
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        const anggotaSelect = document.getElementById('anggotaGroupSelect');
        let chartDataCache = null;

        function renderStatus(data) {
            statusChart.data.labels = data.kegiatanByStatus.labels;
            statusChart.data.datasets[0].data = data.kegiatanByStatus.data;
            statusChart.update();
        }

        function renderAnggota(groupKey) {
            if (!chartDataCache) return;
            const group = chartDataCache.anggotaBy[groupKey];
            anggotaChart.data.labels = group.labels;
            anggotaChart.data.datasets[0].data = group.data;
            anggotaChart.update();
        }

        function renderKpis(data) {
            document.getElementById('totalKegiatan').textContent = data.totals.kegiatan;
            document.getElementById('kegiatanSelesai').textContent = data.totals.kegiatan_selesai;
        }

        function formatDateDMY(str) {
            if (!str) return '';
            // Expecting 'YYYY-MM-DD HH:MM:SS'
            const d = str.substring(0, 10).split('-'); // [YYYY,MM,DD]
            return d.length === 3 ? `${d[2]}/${d[1]}/${d[0]}` : str;
        }

        function renderRecent(data) {
            const ul = document.getElementById('recentActivities');
            const items = (data.recentKegiatan || []);
            if (!items.length) {
                ul.innerHTML = '<li class="text-muted">Tidak ada kegiatan selesai.</li>';
                return;
            }
            const colors = ['bg-label-primary', 'bg-label-success', 'bg-label-warning'];
            ul.innerHTML = items.map((it, idx) => `
                <li class="d-flex mb-4 pb-1">
                    <div class="avatar flex-shrink-0 me-3">
                        <span class="avatar-initial rounded ${colors[idx % colors.length]}">
                            <i class="bx bx-calendar"></i>
                        </span>
                    </div>
                    <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                        <div class="me-2">
                            <h6 class="mb-0">${it.nama}</h6>
                            <small class="text-muted">${it.status || ''}</small>
                        </div>
                        <div class="user-progress">
                            <small class="fw-semibold">${formatDateDMY(it.created_at)}</small>
                        </div>
                    </div>
                </li>
            `).join('');
        }

        // NEW: helpers and renderers
        let trendChartInstance = null;

        function formatRupiah(amount) {
            const v = Number(amount || 0);
            return 'Rp ' + Math.round(v).toLocaleString('id-ID');
        }

        function updatePartisipasiAnggota(partisipasi) {
            const container = document.getElementById('partisipasiList');
            if (!container) return;
            container.innerHTML = '';
            if (!partisipasi || !partisipasi.length) {
                container.innerHTML = '<span class="text-muted">Belum ada data.</span>';
                return;
            }
            partisipasi.forEach((item, i) => {
                container.insertAdjacentHTML('beforeend', `
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-xs me-2">
                                <span class="avatar-initial rounded bg-label-primary">${i + 1}</span>
                            </div>
                            <div>
                                <h6 class="mb-0">${item.nama_lengkap}</h6>
                                <small class="text-muted">${item.total_kegiatan} kegiatan</small>
                            </div>
                        </div>
                        <span class="badge bg-primary">${item.total_kegiatan}</span>
                    </div>
                `);
            });
        }

        function updateTrendChart(kegiatanBulanan) {
            const ctx = document.getElementById('trendChart')?.getContext('2d');
            if (!ctx) return;
            const labels = (kegiatanBulanan || []).map(it => {
                const d = new Date((it.bulan || '') + '-01');
                return isNaN(d) ? (it.bulan || '') : d.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
            });
            const dataVals = (kegiatanBulanan || []).map(it => Number(it.total || 0));
            if (trendChartInstance) trendChartInstance.destroy();
            trendChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Jumlah Kegiatan',
                        data: dataVals,
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.12)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
            });
        }

        // Patch existing loader to also render new data
        const _origLoad = typeof loadChartData === 'function' ? loadChartData : null;
        function loadChartData() {
            fetch('<?= base_url('monitorG/getChartData') ?>')
                .then(r => r.json())
                .then(data => {
                    // existing renders
                    chartDataCache = data;
                    renderKpis(data);
                    renderStatus(data);
                    renderAnggota(anggotaSelect.value || 'fakultas');
                    renderRecent(data);

                    // NEW: counters
                    document.getElementById('avgRating').textContent = parseFloat(data.avgRating || 0).toFixed(1);
                    document.getElementById('totalLaporan').textContent = data.totalLaporan || 0;
                    document.getElementById('totalDiajukan').textContent = formatRupiah(data.totalDiajukan || 0);
                    document.getElementById('totalDisahkan').textContent = formatRupiah(data.totalDisahkan || 0);

                    // NEW: widgets
                    updatePartisipasiAnggota(data.partisipasiAnggota || []);
                    updateTrendChart(data.kegiatanBulanan || []);
                })
                .catch(err => console.error('Chart data error:', err));
        }

        anggotaSelect.addEventListener('change', (e) => renderAnggota(e.target.value));
        // Initial load
        loadChartData();
        // Optional auto refresh
        // setInterval(loadChartData, 30000);
    </script>
<?= $this->endSection(); ?>