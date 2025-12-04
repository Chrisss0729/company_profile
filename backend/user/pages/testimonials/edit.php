<?php include '../../../user/partials/header.php'; ?>
<?php $page = 'testimonials'; ?>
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
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h4 class="fw-bold text-primary">💬 Edit Testimonial</h4>
                        <a href="./index.php" class="btn btn-primary">❮❮ Kembali</a>
                    </div>
                    <table class="table table-modern align-middle">
                        <?php
                        include '../../action/testimonials/show.php';
                        ?>
                        <form action="../../action/testimonials/update.php?id=<?= $testimonial->id ?>" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama</label>
                                <input type="text" name="name" class="form-control" id="name"
                                    placeholder="Masukan Nama.." required value="<?= $testimonial->name ?>">
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <input type="text" name="status" class="form-control" id="status"
                                    placeholder="Masukan Status.." required value="<?= $testimonial->status ?>">
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Pesan</label>
                                <textarea name="message" id="message" class="form-control"
                                    placeholder="Masukan Pesan.." rows="3"><?= $testimonial->message ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Gambar</label>
                                <?php if (!empty($testimonial->image)) : ?>
                                    <div class="mb-2">
                                        <img class="border rounded" style="width: 200px; height: auto;"
                                            src="../../../../storages/testimonials/<?= htmlspecialchars($testimonial->image) ?>" alt="Image Preview">
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="image" class="form-control" id="image">
                            </div>

                            <button type="submit" class="btn btn-success" name="tombol">💾 Simpan</button>
                        </form>
                    </table>
                </div>
            </div>
        </div>
        <?php include '../../../user/partials/footer.php'; ?>
    </div>
</div>
<?php include '../../../user/partials/script.php'; ?>