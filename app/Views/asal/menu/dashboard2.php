<?= $this->extend('templates/doctype'); ?> 
 <!--Tempat Edit Content -->
 <?= $this->section('content'); ?>
   <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <div class="row gy-4">
                <!-- Gamification Card -->
                <div class="col-md-12 col-lg-12">
                  <div class="card h-100">
                    <div class="d-flex align-items-end row">
                      <div class="col-md-6 order-2 order-md-1">
                        <div class="card-body">
                          
                          <h4 class="card-title pb-xl-2">Selamat Datang! di SKIP Universitas Katolik Santo Thomas Medan🎉</h4>
                     
                          <p class="mb-0">Kamu <span class="h6 mb-0">Ganteng</span>😎 Hari ini.</p>
                          <br>
                        </div>
                      </div>
                      <div class="col-md-6 text-center text-md-end order-1 order-md-2">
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

              
               <!-- Project Statistics -->
                <div class="col-md-4">
                  <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                      <h5 class="card-title m-0 me-2"></h5>
                      <div class="dropdown">
                      </div>
                    </div>
                    <div class="d-flex justify-content-between py-2 px-4 border-bottom">
                      
                    </div>
                    <div class="card-body">
                      <ul class="p-0 m-0">
                        <li class="d-flex mb-4">
                          <div class="avatar avatar-md flex-shrink-0 me-3">
                            <div class="avatar-initial bg-lighter rounded">
                              <div>
                                <img src="<?php echo base_url() ?>assets/assets/img/icons/misc/3d-illustration.png" alt="User" class="h-25" />
                              </div>
                            </div>
                          </div>
                          <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                              <h6 class="mb-0">Buku Pedoman</h6>
                              <small>Penggunaan Siak</small>
                            </div>
                            </div>
                        </li>
                        <li class="d-flex mb-4">
                          <div class="avatar avatar-md flex-shrink-0 me-3">
                            <div class="avatar-initial bg-lighter rounded">
                              <div>
                                <img src="<?php echo base_url() ?>assets/assets/img/icons/misc/finance-app-design.png" alt="User" class="h-25" />
                              </div>
                            </div>
                          </div>
                          <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                            <div class="me-2">
                              <h6 class="mb-0">Kalender Akademik</h6>
                              <small>TA 2023/2024</small>
                            </div>
                          </div>
                        </li>
                      
                      </ul>
                    </div>
                  </div>
                </div>
                <!--/ Project Statistics -->             
              </div>
            </div>
            <!-- / Content -->
            <?= $this->endSection(); ?>   

