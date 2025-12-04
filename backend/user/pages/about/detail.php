<?php
include "../../../user/partials/header.php";
$page = 'about';
include "../../../user/partials/sidebar.php";
?>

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
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h4 class="fw-bold text-primary">🏫 Detail Data Sekolah</h4>
                    </div>
                    <table class="table table-modern align-middle">
                        <?php
                        include '../../action/about/show.php';
                        ?>
                        <form>
                            <div class="mb-3">
                                <label for="school_name" class="form-label">Nama Sekolah</label>
                                <input type="text" class="form-control" value="<?= $about->school_name ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="school_phone" class="form-label">No Telephone</label>
                                <input type="text" class="form-control" value="<?= $about->school_phone ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="school_email" class="form-label">Email</label>
                                <input type="text" class="form-control" value="<?= $about->school_email ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="school_tagline" class="form-label">Tagline Sekolah</label>
                                <input type="text" class="form-control" value="<?= $about->school_tagline ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="since" class="form-label">Tahun Berdiri</label>
                                <input type="text" class="form-control" value="<?= $about->since ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" rows="3" disabled><?= $about->alamat ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="school_description" class="form-label">Deskripsi Sekolah</label>
                                <textarea class="form-control" rows="5" disabled><?= $about->school_description ?></textarea>
                            </div>
                            <div class="mb-3">
                                <h6>Logo Sekolah</h6>
                                <img class="w-25" src="../../../../storages/about/<?= $about->school_logo ?>" alt="Logo Sekolah">
                            </div>
                            <div class="mb-3">
                                <h6>Banner Sekolah</h6>
                                <img class="w-50" src="../../../../storages/about/<?= $about->school_banner ?>" alt="Banner Sekolah">
                            </div>
                            <a href="./index.php" class="btn btn-primary">❮❮ Kembali</a>
                        </form>
                    </table>
                </div>
            </div>
        </div>
        <?php include '../../../user/partials/footer.php'; ?>
    </div>
</div>
<?php include '../../../user/partials/script.php'; ?>