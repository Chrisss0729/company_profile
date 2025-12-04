<?php
include "../../../../config/koneksi.php";
// Mengubah query untuk mengambil data dari tabel contacts
$qContact = "SELECT * FROM contacts";
$result = mysqli_query($connect, $qContact) or die(mysqli_error($connect));
?>

<?php include '../../../user/partials/header.php'; ?>
<?php $page = 'contact'; // Mengubah variabel halaman menjadi contact 
?>
<?php include '../../../user/partials/sidebar.php'; ?>

<style>
    /* ===== Custom Table Styling ===== */
    /* Konten utama menyesuaikan sidebar */
    #main {
        margin-left: 260px;
        margin-top: 70px;
        /* sesuaikan dengan lebar sidebar kamu */
        padding: 20px;
        width: calc(100% - 260px);
        /* biar tidak lebih lebar */
        box-sizing: border-box;
    }

    .table-modern {
        border-collapse: separate;
        border-spacing: 0 10px;
        width: 100%;
    }

    .table-modern thead th {
        background-color: #f5f7fa;
        color: #6c757d;
        text-transform: uppercase;
        font-size: 12px;
        font-weight: bold;
        border: none;
        padding: 12px;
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

    /* Tombol aksi minimalis */
    .btn-action {
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 13px;
    }

    /* Style untuk pesan yang dipotong */
    .truncate-message {
        max-width: 250px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* DataTable Customization */
    .dataTables_wrapper {
        margin-top: 20px;
    }

    .dataTables_filter input {
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 6px 12px;
        margin-left: 10px;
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
        color: #6c757d;
    }

    .dataTables_paginate .paginate_button {
        padding: 6px 12px;
        margin-left: 2px;
        border: 1px solid #ddd;
        border-radius: 4px;
        color: #6c757d;
    }

    .dataTables_paginate .paginate_button.current {
        background: #0d6efd;
        color: white !important;
        border-color: #0d6efd;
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
                <div class="table-responsive">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h4 class="fw-bold text-primary">📞 Data Kontak</h4>
                    </div>
                    <table id="contactsTable" class="table table-modern align-middle table-excel">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Telepon</th>
                                <th class="text-center">Subjek</th>
                                <th class="text-center">Pesan</th>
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
                                    <td class="fw-semibold"><?= $item->name ?></td>
                                    <td><?= $item->email ?></td>
                                    <td><?= $item->phone ?></td>
                                    <td><?= $item->subject ?></td>
                                    <td class="truncate-message" title="<?= htmlspecialchars($item->message) ?>">
                                        <?= strlen($item->message) > 50 ? substr($item->message, 0, 50) . '...' : $item->message ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-wrap justify-content-center">
                                            <a href="../../action/contacts/destroy.php?id=<?= $item->id ?>"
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

<!-- Tambahkan DataTable CSS dan JS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        // Inisialisasi DataTable
        $('#contactsTable').DataTable({
            "language": {
                "search": "Cari:",
                "searchPlaceholder": "Cari nama kontak...",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Tidak ada data yang ditemukan",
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
                    "targets": [6]
                } // Nonaktifkan pengurutan untuk kolom aksi
            ],
            "responsive": true,
            "autoWidth": false
        });
    });
</script>