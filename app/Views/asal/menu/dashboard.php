<?= $this->extend('templates/doctype'); ?> 
 <!--Tempat Edit Content -->
 <?= $this->section('content'); ?>
   <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <div class="row gy-4">
              <div class="row">
                <?php foreach ($kerjasamaCounts as $kerjasama): ?>
                    <div class="col-sm-12 col-lg-4 mb-12">
                        <div class="card card-border-shadow-success h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-2 pb-1">
                                    <div class="avatar me-2">
                                        <span class="avatar-initial rounded bg-label-primary">
                                            <?php
                                            // Tes kondisi untuk memilih ikon berdasarkan nm_kerjasama
                                            if ($kerjasama['nm_kerjasama'] === 'Memorandum of Understanding (MoU)') {
                                                echo '<i class="mdi mdi-file-document mdi-20px"></i>'; // Ikon untuk MoU
                                            } elseif ($kerjasama['nm_kerjasama'] === 'Memorandum of Agreement (MoA)') {
                                                echo '<i class="mdi mdi-agenda mdi-20px"></i>'; // Ikon untuk MoA
                                            } elseif ($kerjasama['nm_kerjasama'] === 'Implementation Arrangement (IA)') {
                                                echo '<i class="mdi mdi-hammer mdi-20px"></i>'; // Ikon untuk IA
                                            } else {
                                                echo '<i class="mdi mdi-help-circle mdi-20px"></i>'; // Ikon default jika tidak ada yang cocok
                                            }
                                            ?>
                                        </span>
                                    </div>
                                    <h4 class="ms-1 mb-0 display-6"><?= $kerjasama['total'] ?></h4> <!-- Menampilkan total -->
                                </div>
                                <p class="mb-0 text-heading"><?= $kerjasama['nm_kerjasama'] ?></p> <!-- Menampilkan nm_kerjasama -->
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
              <!--/ Card Border Shadow -->
                <!-- Gamification Card -->
                <div class="col-md-12 col-lg-8">
                  <div class="card h-100">
                    <div class="d-flex align-items-end row">
                      <div class="col-md-8 order-2 order-md-1">
                        <div class="card-body">
                          
                          <h4 class="card-title pb-xl-2">Selamat Datang Di SIKOP!🎉</h4>
                     
                          <p class="mb-0">Kamu di <span class="h6 mb-0">Sistem Informasi Kerjasama Dan Promosi </span>😎. UNIVERSITAS KATOLIK SANTO THOMAS MEDAN</p>
                          <br>
                        </div>
                      </div>
                      <div class="col-md-4 text-center text-md-end order-1 order-md-2">
                        <div class="card-body pb-0 px-0 px-md-4 ps-0">
                          <img
                            src="<?php echo base_url() ?>assets/assets/img/illustrations/illustration-john-light.png"
                            height="180"
                            alt="View Profile"
                            data-app-light-img="illustrations/illustration-john-light.png"
                            data-app-dark-img="illustrations/illustration-john-dark.png" />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!--/ Gamification Card -->
       <!-- Statistics Total Order -->
                <div class="col-lg-3 col-sm-6">
                  <div class="card h-100">
                    <div class="card-body">
                    <img
                            src="<?php echo base_url() ?>assets/assets/img/illustrations/illustration-daisy-light.png"
                            height="180"
                            alt="View Profile"
                            data-app-light-img="illustrations/illustration-daisy-light.png"
                            data-app-dark-img="illustrations/illustration-daisy-dark.png" />
                   
                    </div>
                  </div>
                </div>
                <!--/ Statistics Total Order -->
              <!-- Card Border Shadow -->
            
              
               <!-- Project Statistics -->
               
                  
        
                       <!-- Bar Chart Card -->
            <div class="col-md-6 mb-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title text-center">Status Kerjasama</h5>
                    </div>
                    <div class="card-body">
                        <div id="bar-chart" style="width: 100%; height: 400px;"></div>
                        <div class="mt-4">
                            <h6>Detail Status dan Jenis Kerjasama:</h6>
                            <p class="text-muted">
                                Visualisasi jumlah kerjasama berdasarkan jenis MoA, MoU, dan IA.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pie Chart Card -->
            <div class="col-md-6 mb-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title text-center">Status Mitra</h5>
                    </div>
                    <div class="card-body">
                        <div id="pie-chart" style="width: 100%; height: 400px;"></div>
                        <div class="mt-4">
                            <h6>Detail Status Mitra:</h6>
                            <p class="text-muted">
                                Visualisasi proporsi institusi aktif dan tidak aktif.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
                <!--/ Project Statistics -->             
              </div>
            </div>
          </div>
            <!-- / Content -->
            <!-- Modal Pop-up Form untuk Institusi Aktif dan Tidak Aktif -->
            <div class="modal fade" id="formModalInstitusi" tabindex="-1" aria-labelledby="formModalInstitusiLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="formModalInstitusiLabel">Daftar Institusi Aktif dan Tidak Aktif</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <div class="card-header bg-success text-white">
                                    <label for="institusiDetail" class="form-label">Keterangan Aktif dan Tidak Aktif</label>
                                    <textarea class="form-control" id="institusiDetail" name="institusiDetail" rows="8" readonly></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <script>
    // Data untuk Bar Chart
    var barLabels = <?= $barLabels ?>;
    var barSeries = <?= $barSeries ?>;

    // Render Bar Chart
    var barOptions = {
        chart: {
            type: 'bar',
            height: 400
        },
        series: [
            { name: 'MoA', data: barSeries[0] },
            { name: 'MoU', data: barSeries[1] },
            { name: 'IA', data: barSeries[2] }
        ],
        xaxis: {
            categories: barLabels
        },
        legend: { position: 'bottom' }
    };
    var barChart = new ApexCharts(document.querySelector("#bar-chart"), barOptions);
    barChart.render();

    // Data untuk Pie Chart
    var pieLabels = <?= $pieLabels ?>;
    var pieSeries = <?= $pieSeries ?>;
    var institusiAktif = JSON.parse('<?= $institusiAktif ?>'); // Parsing dari JSON
    var institusiTidakAktif = JSON.parse('<?= $institusiTidakAktif ?>'); // Parsing dari JSON

    // Render Pie Chart
    var pieOptions = {
        chart: {
            type: 'pie',
            height: 400,
            events: {
                dataPointSelection: function(event, chartContext, config) {
                    // Gabungkan data institusi aktif dan tidak aktif dalam satu tempat
                    var institusiAktifData = institusiAktif.map(function(inst) {
                        // Menampilkan nama dan jumlah untuk institusi aktif
                        return inst.nama + ": " + inst.jumlah + " Aktif";
                    }).join('\n');

                    var institusiTidakAktifData = institusiTidakAktif.map(function(inst) {
                        // Menampilkan nama dan jumlah untuk institusi tidak aktif
                        return inst.nama + ": " + (inst.jumlah > 0 ? inst.jumlah + " Tidak Aktif" : "Tidak Aktif");
                    }).join('\n');

                    // Gabungkan keduanya
                    var institusiDetail = institusiAktifData + '\n\n' + institusiTidakAktifData;

                    // Set value pada modal form untuk menampilkan detail institusi
                    document.querySelector("#institusiDetail").value = institusiDetail;

                    // Tampilkan modal form
                    var myModal = new bootstrap.Modal(document.getElementById('formModalInstitusi'), {});
                    myModal.show();
                }
            }
        },
        series: pieSeries,
        labels: pieLabels,
        legend: {
            position: 'bottom'
        },
        tooltip: {
            y: {
                formatter: function(val, opts) {
                    return opts.w.globals.labels[opts.seriesIndex] + ": " + val;
                }
            }
        }
    };

    var pieChart = new ApexCharts(document.querySelector("#pie-chart"), pieOptions);
    pieChart.render();
</script>

            <?= $this->endSection(); ?>   

