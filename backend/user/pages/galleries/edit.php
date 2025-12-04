<?php include '../../../user/partials/header.php'; ?>
<?php $page = 'galleries'; ?>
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
                        <h4 class="fw-bold text-primary">🖼️ Edit Data Galeri</h4>
                        <a href="./index.php" class="btn btn-primary">❮❮ Kembali</a>
                    </div>
                    <table class="table table-modern align-middle">
                        <?php
                        include '../../action/galleries/show.php';
                        ?>
                        <form action="../../action/galleries/update.php?id=<?= $gallery->id ?>" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul</label>
                                <input type="text" name="title" class="form-control" id="title" value="<?= $gallery->title ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="job" class="form-label">Pekerjaan</label>
                                <input type="text" name="job" class="form-control" id="job" value="<?= $gallery->job ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="categoryInput" class="form-label">Kategori</label>
                                <select class="form-select" name="category" id="categoryInput" required>
                                    <option disabled <?= empty($gallery->category) ? 'selected' : '' ?>>Pilih Kategori</option>
                                    <option value="Pembaretan" <?= ($gallery->category == 'Pembaretan') ? 'selected' : '' ?>>Pembaretan</option>
                                    <option value="HUT SMKN 1 Sanden" <?= ($gallery->category == 'HUT SMKN 1 Sanden') ? 'selected' : '' ?>>HUT SMKN 1 Sanden</option>
                                    <option value="Staff Batalyon" <?= ($gallery->category == 'Staff Batalyon') ? 'selected' : '' ?>>Staff Batalyon</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea name="description" id="description" class="form-control"
                                    placeholder="Masukan Deskripsi.." rows="5" required><?= $gallery->description ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Gambar</label>
                                <?php if (!empty($gallery->image)) : ?>
                                    <div class="mb-2">
                                        <img class="border rounded" style="width: 400px; height: auto;"
                                            src="../../../../storages/galleries/<?= htmlspecialchars($gallery->image) ?>" alt="Gambar Preview">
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