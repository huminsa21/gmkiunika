<?= $this->extend('templates/doctype'); ?> 
<!--Tempat Edit Content -->
<?= $this->section('content'); ?>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">

<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-6"><span class="text-muted fw-light">Kerjasama /</span> DataTable</h4>

    <!-- DataTables Example -->
    <div class="row">
        <div class="col-12">
            <div class="table-responsive">
                <table id="kerjasamaTable" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul</th>
                            <th>Instansi</th>
                            <th>Status</th>
                            <th>Masa Berlaku</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>
                                <!-- <div class="card">
                                    <div class="card-body"> -->
                                        <!-- <h5 class="card-title"> -->
                                            777/R/NK/UNIRIYAYA/VII/2022</h5>
                                        <!-- <p class="card-text"> -->
                                            MOU UNIRAYA DAN UNIKA SANTO TOMAS TENTANG PENDIDIKAN, PENELITIAN, PENGABDIAN MASYARAKAT, DAN KEGIATAN PENGEMBANGAN LAINNYA</p>
                                    <!-- </div>
                                </div> -->
                            </td>
                            <td>Universitas Nias Raya</td>
                            <td><span class="badge bg-success">Aktif</span></td>
                            <td>12 July 2022 - 12 July 2027</td>
                            <td>
                            <button class="btn btn-primary me-2 btn-sm">View</button>
                            <button class="btn btn-warning me-2 btn-sm">Edit</button>
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </td>

                        </tr>
                        <!-- Tambahkan baris lain di sini jika diperlukan -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#kerjasamaTable').DataTable({
            "paging": true,
            "searching": true
        });
    });
</script>

<!-- / Content -->
<?= $this->endSection(); ?>
