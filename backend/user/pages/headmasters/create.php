<?php include '../../../user/partials/header.php'; ?>
<?php $page = 'headmasters'; ?>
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

    .table-modern img {
        border-radius: 8px;
    }

    /* Tombol aksi minimalis */
    .btn-action {
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 13px;
    }
</style>

<div class="container-fluid page-body-wrapper">
    <div id="main" class="p-4">
        <!-- Card Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <!-- Header -->
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h4 class="fw-bold text-primary">👨‍🏫 Tambah Data Kepala Sekolah</h4>
                        <a href="./index.php" class="btn btn-primary">❮❮ Kembali</a>
                    </div>
                    <table class="table table-modern align-middle">
                        <form action="../../action/headmasters/store.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="headmaster_name" class="form-label">Nama Kepala Sekolah</label>
                                <input type="text" name="headmaster_name" class="form-control" id="headmaster_name"
                                    placeholder="Masukan Nama Kepala Sekolah.. " required>
                            </div>
                            <div class="mb-3">
                                <label for="headmaster_description" class="form-label">Deskripsi</label>
                                <textarea name="headmaster_description" id="headmaster_description" class="form-control"
                                    placeholder="Masukan Deskripsi Kepala Sekolah.. " rows="5" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="headmaster_photo" class="form-label">Foto Kepala Sekolah</label>
                                <input type="file" name="headmaster_photo" class="form-control" id="headmaster_photo" required>
                            </div>
                            <button type="submit" class="btn btn-success" name="tombol">✚ Tambah</button>
                        </form>
                    </table>
                </div>
            </div>
        </div>
        <?php include '../../../user/partials/footer.php'; ?>
    </div>
</div>

<?php include '../../../user/partials/script.php'; ?>