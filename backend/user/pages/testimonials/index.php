<?php
include "../../../../config/koneksi.php";
$qTestimonials = "SELECT * FROM testimonials";
$result = mysqli_query($connect, $qTestimonials) or die(mysqli_error($connect));
?>

<?php include '../../../user/partials/header.php'; ?>
<?php $page = 'testimonials'; ?>
<?php include '../../../user/partials/sidebar.php'; ?>

<style>
    /* ===== Custom Table Styling ===== */
    /* Konten utama menyesuaikan sidebar */
    #main {
        margin-left: 260px;
        margin-top: 70px;
        padding: 20px;
        width: calc(100% - 260px);
        box-sizing: border-box;
    }

    .table-modern {
        border-collapse: separate;
        border-spense: 0 10px;
        width: 100% !important;
        margin-bottom: 0;
    }

    .table-modern thead th {
        background-color: #f5f7fa;
        color: #6c757d;
        text-transform: uppercase;
        font-size: 12px;
        font-weight: bold;
        border: none;
        padding: 12px;
        vertical-align: middle;
    }

    .table-modern tbody tr {
        background-color: #ffffff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border-radius: 10px;
        transition: all 0.2s ease-in-out;
    }

    .table-modern tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
    }

    .table-modern td {
        border: none;
        padding: 14px;
        vertical-align: middle;
    }

    .table-modern img {
        border-radius: 8px;
    }

    /* Tombol aksi minimalis */
    .btn-action {
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 13px;
        margin: 2px;
    }

    /* DataTable Custom Styling */
    .dataTables_wrapper {
        position: relative;
        padding-top: 10px;
    }

    .dataTables_filter {
        margin-bottom: 15px;
        float: right;
    }

    .dataTables_filter label {
        display: flex;
        align-items: center;
        font-weight: normal;
        margin-bottom: 0;
    }

    .dataTables_filter input {
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 6px 12px;
        margin-left: 10px;
        width: 200px;
    }

    .dataTables_length {
        display: flex;
        align-items: center;
        gap: 8px;
        /* jarak antara teks dan dropdown */
    }

    .dataTables_length label {
        font-weight: normal;
        margin-bottom: 0;
    }

    .dataTables_length select {
        min-width: 70px;
        text-align: center;
    }

    .dataTables_info {
        margin-top: 15px;
        font-size: 14px;
        color: 6c757d;
        float: left;
        padding-top: 10px;
    }

    .dataTables_paginate {
        margin-top: 15px;
        float: right;
    }

    .dataTables_paginate .paginate_button {
        padding: 6px 12px;
        margin-left: 2px;
        margin-right: 2px;
        border: 1px solid #ddd;
        border-radius: 4px;
        color: #007bff;
        cursor: pointer;
        background: white;
        text-decoration: none;
    }

    .dataTables_paginate .paginate_button.current {
        background-color: #007bff;
        color: white;
        border-color: #007bff;
    }

    .dataTables_paginate .paginate_button:hover {
        background-color: #f8f9fa;
        color: #0056b3;
        text-decoration: none;
    }

    .dataTables_paginate .paginate_button.current:hover {
        background-color: #007bff;
        color: white;
    }

    .dataTables_paginate .paginate_button.disabled {
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Clearfix untuk wrapper */
    .dataTables_wrapper:after {
        content: "";
        display: table;
        clear: both;
    }

    /* Card styling */
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .card-body {
        padding: 25px;
    }

    /* Header styling */
    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0;
    }

    /* Button styling */
    .btn-primary {
        background-color: #4e73df;
        border-color: #4e73df;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
    }

    .btn-primary:hover {
        background-color: #3a56c4;
        border-color: #3a56c4;
    }

    /* Action buttons */
    .btn-outline-success {
        color: #1cc88a;
        border-color: #1cc88a;
    }

    .btn-outline-success:hover {
        background-color: #1cc88a;
        color: white;
    }

    .btn-outline-warning {
        color: #f6c23e;
        border-color: #f6c23e;
    }

    .btn-outline-warning:hover {
        background-color: #f6c23e;
        color: white;
    }

    .btn-outline-danger {
        color: #e74a3b;
        border-color: #e74a3b;
    }

    .btn-outline-danger:hover {
        background-color: #e74a3b;
        color: white;
    }

    /* ===== Excel-like Border dengan Rounded Corner ===== */
    .table-excel {
        border-collapse: separate !important;
        /* agar border-radius aktif */
        border-spacing: 0;
        border: 1px solid #d0d0d0;
        /* border luar tabel */
        border-radius: 12px;
        /* lengkungan sudut */
        overflow: hidden;
        /* potong border tajam di sudut */
        width: 100%;
    }

    /* Border grid antar sel */
    .table-excel th,
    .table-excel td {
        border: 1px solid #d0d0d0 !important;
        padding: 10px;
    }

    /* Lengkungan di sudut luar tabel */
    .table-excel tr:first-child th:first-child {
        border-top-left-radius: 12px;
    }

    .table-excel tr:first-child th:last-child {
        border-top-right-radius: 12px;
    }

    .table-excel tr:last-child td:first-child {
        border-bottom-left-radius: 12px;
    }

    .table-excel tr:last-child td:last-child {
        border-bottom-right-radius: 12px;
    }
</style>

<div class="container-fluid page-body-wrapper">
    <div id="main" class="p-4">
        <!-- Card Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h4 class="fw-bold text-primary page-title">💬 Data Testimonials</h4>
                    <a href="./create.php" class="btn btn-primary"> ✚ Tambah</a>
                </div>
                <div class="table-responsive">
                    <table id="testimonialsTable" class="table table-modern align-middle table-excel">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Gambar</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($item = $result->fetch_object()):
                            ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td class="text-start">
                                        <?php if (!empty($item->image)): ?>
                                            <img src="../../../../storages/testimonials/<?= $item->image ?>"
                                                style="width: 80px; height: 80px; object-fit: cover;">
                                        <?php else: ?>
                                            <span class="text-muted">Tidak ada gambar</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-semibold"><?= $item->name ?></td>
                                    <td><?= $item->status ?></td>
                                    <td class="text-center">
                                        <div class="d-flex flex-wrap justify-content-center">
                                            <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-outline-success btn-sm btn-action">👁 Detail</a>
                                            <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-outline-warning btn-sm btn-action">🖋 Edit</a>
                                            <a href="../../action/testimonials/destroy.php?id=<?= $item->id ?>"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                                                class="btn btn-outline-danger btn-sm btn-action"> 🗑 Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                                $no++;
                            endwhile;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php include '../../../user/partials/footer.php'; ?>
    </div>
</div>

<?php include '../../../user/partials/script.php'; ?>

<!-- Tambahkan DataTables CSS dan JS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        // Inisialisasi DataTable untuk tabel Testimonials
        var table = $('#testimonialsTable').DataTable({
            "language": {
                "search": "Cari:",
                "searchPlaceholder": "Cari nama atau status...",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Data tidak ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data tersedia",
                "infoFiltered": "(disaring dari _MAX_ total data)",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": ">",
                    "previous": "<"
                }
            },
            "columnDefs": [{
                    "orderable": false,
                    "targets": [0, 1, 4] // Non-aktifkan sorting untuk kolom No, Gambar, dan Aksi
                },
                {
                    "searchable": false,
                    "targets": [0, 1, 4] // Non-aktifkan pencarian untuk kolom No, Gambar, dan Aksi
                }
            ],
            "order": [
                [2, 'asc']
            ], // Default sorting berdasarkan Nama
            "responsive": true,
            "autoWidth": false,
            "drawCallback": function(settings) {
                // Pastikan nomor urut tetap konsisten setelah filtering/pagination
                var api = this.api();
                var startIndex = api.page.info().start;

                api.column(0, {
                    page: 'current'
                }).nodes().each(function(cell, i) {
                    cell.innerHTML = startIndex + i + 1;
                });
            },
            "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            "initComplete": function() {
                // Tambahkan kelas ke elemen DataTable setelah inisialisasi
                $('.dataTables_length label').contents().filter(function() {
                    return this.nodeType === 3;
                }).remove();

                $('.dataTables_length label').prepend('Tampilkan');
                $('.dataTables_length label').append('data per halaman');

                $('.dataTables_filter label').contents().filter(function() {
                    return this.nodeType === 3;
                }).remove();

                $('.dataTables_filter label').prepend('Cari:');
            }
        });

        // Debugging - cek jika DataTable berhasil diinisialisasi
        console.log("DataTable Testimonials initialized:", table);
    });
</script>