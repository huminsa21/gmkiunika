<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kerjasama</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
    <!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .expand-icon { cursor: pointer; }
        .detail-container { padding: 10px; background-color: #f9f9f9; }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2>Data Kerjasama</h2>

    <a href="<?= base_url('kegiatan_form') ?>" class="btn btn-primary mb-3">Tambah Data</a>

    <table id="dataKerjasama" class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>#</th>
            <th>No. Dokumen</th>
            <th>Judul</th>
            <th>Instansi</th>
            <th>Status</th>
            <th>Masa Berlaku</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($dokumen as $key => $d): ?>
            <tr>
                <td>
                    <span class="expand-icon" data-dokumen='<?= json_encode($d) ?>'>
                        <i class="bi bi-chevron-down"></i>
                    </span>
                </td>
                <td><?= $d['nomor_dokumen'] ?></td>
                <td>
                <?= $d['judul_kerjasama'] ?><br> <!-- Menampilkan judul -->
                <small><?= $d['nm_kerjasama'] ?></small> <!-- Menampilkan jenis kerjasama di bawah judul -->
            </td>
                <td><?= $d['pihak_pertama']['nama_instansi'] ?></td>
                <td><?= $d['status'] ?></td>
                <td><?= $d['tanggal_awal'] ?> ~ <?= $d['tanggal_akhir'] ?></td>
                <td>
                    <a href="<?= base_url('dokumen/view/' . $d['id']) ?>" class="btn btn-info btn-sm me-1" title="Lihat Detail">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="<?= base_url('dokumen/edit/' . $d['id']) ?>" class="btn btn-warning btn-sm me-1" title="Edit Data">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="javascript:void(0);" class="btn btn-danger btn-sm delete-btn" data-id="<?= $d['id'] ?>" title="Hapus Data">
    <i class="bi bi-trash"></i>
</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>


<script>
    $(document).ready(function () {
        var table = $('#dataKerjasama').DataTable();

        $('#dataKerjasama tbody').on('click', '.expand-icon', function () {
            var tr = $(this).closest('tr');
            var row = table.row(tr);
            var dokumenData = $(this).data('dokumen');

            if (row.child.isShown()) {
                row.child.hide();
                $(this).find('i').removeClass('bi-chevron-up').addClass('bi-chevron-down');
            } else {
                row.child(formatDetail(dokumenData)).show();
                $(this).find('i').removeClass('bi-chevron-down').addClass('bi-chevron-up');
            }
        });

        function formatDetail(data) {
            var mitraHtml = '';
            var kegiatanHtml = '';

            if (data.mitra.length > 0) {
                data.mitra.forEach(function (mitra) {
                    mitraHtml += `<li>${mitra.nama_instansi} - ${mitra.nama} (${mitra.jabatan})</li>`;
                });
            } else {
                mitraHtml = '<li>Tidak ada mitra kerja sama.</li>';
            }

            if (data.kegiatan.length > 0) {
                data.kegiatan.forEach(function (kegiatan, index) {
                    kegiatanHtml += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${kegiatan.bentuk_kegiatan}</td>
                        </tr>
                    `;
                });
            } else {
                kegiatanHtml = '<tr><td colspan="2" class="text-center">Tidak ada kegiatan.</td></tr>';
            }

            return `
                <div class="detail-container">
                    <h5>Mitra Kerja Sama</h5>
                    <ul>${mitraHtml}</ul>
                    <h5>Kegiatan</h5>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Bentuk Kegiatan</th>
                            </tr>
                        </thead>
                        <tbody>${kegiatanHtml}</tbody>
                    </table>
                </div>
            `;
        }
    });
</script>
<script>
    $(document).ready(function () {
        var table = $('#dataKerjasama').DataTable();

        // Event listener untuk delete button
        $('#dataKerjasama').on('click', '.delete-btn', function () {
            var dokumenId = $(this).data('id'); // Ambil ID dokumen dari atribut data-id

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang sudah dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Lakukan AJAX delete
                    $.ajax({
                        url: '<?= base_url('dokumen/delete') ?>/' + dokumenId,
                        type: 'DELETE',
                        success: function (response) {
                            if (response.status === 'success') {
                                Swal.fire(
                                    'Terhapus!',
                                    'Dokumen berhasil dihapus.',
                                    'success'
                                ).then(() => {
                                    // Refresh halaman setelah berhasil menghapus
                                    location.reload(); 
                                });
                            } else {
                                Swal.fire(
                                    'Gagal!',
                                    'Dokumen gagal dihapus.',
                                    'error'
                                );
                            }
                        },
                        error: function (xhr, status, error) {
                            Swal.fire(
                                'Error!',
                                'Terjadi kesalahan saat menghapus dokumen.',
                                'error'
                            );
                        }
                    });
                }
            });
        });
    });
</script>



</body>
</html>
