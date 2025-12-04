<?php
include "../../../user/partials/header.php";
$page = 'galleries'; // Mengubah dari 'about' menjadi 'galleries'
include "../../../user/partials/sidebar.php";

// Include file untuk menampilkan data gallery
include '../../action/galleries/show.php';
?>

<style>
    /* ===== Custom Styling ===== */
    #main {
        margin-left: 260px;
        margin-top: 70px;
        padding: 20px;
        width: calc(100% - 260px);
        box-sizing: border-box;
    }

    .detail-card {
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        padding: 25px;
        margin-bottom: 20px;
    }

    .detail-card h5 {
        color: #2c3e50;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }

    .form-label {
        font-weight: 600;
        color: #34495e;
    }

    .image-preview {
        border-radius: 8px;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        margin-top: 10px;
        border: 1px solid #ddd;
        max-width: 100%;
        height: auto;
    }
</style>

<div class="container-fluid page-body-wrapper">
    <div id="main" class="p-4">
        <!-- Card Detail -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h4 class="fw-bold text-primary">🖼️ Detail Galeri</h4>
                </div>

                <div class="detail-card">
                    <form>
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul</label>
                            <input type="text" class="form-control" value="<?= isset($gallery->title) ? htmlspecialchars($gallery->title) : '' ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label for="job" class="form-label">Pekerjaan/Keterangan</label>
                            <input type="text" class="form-control" value="<?= isset($gallery->job) ? htmlspecialchars($gallery->job) : '' ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" aria-label="Default select example" name="category" disabled>
                                <option disabled <?= empty($gallery->category) ? 'selected' : '' ?>>
                                    Pilih kategori</option>
                                <option value="Pembaretan" <?= ($gallery->category == 'Pembaretan') ? 'selected' : '' ?>>Pembaretan</option>
                                <option value="HUT SMKN 1 Sanden" <?= ($gallery->category == 'HUT SMKN 1 Sanden') ? 'selected' : '' ?>>HUT SMKN 1 Sanden</option>
                                <option value="Staff Batalyon" <?= ($gallery->category == 'Staff Batalyon') ? 'selected' : '' ?>>Staff Batalyon</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" rows="5" disabled><?= isset($gallery->description) ? htmlspecialchars($gallery->description) : '' ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Gambar</label>
                            <div>
                                <?php if (isset($gallery->image) && !empty($gallery->image)): ?>
                                    <img class="image-preview" src="../../../../storages/galleries/<?= htmlspecialchars($gallery->image) ?>" alt="Gambar Galeri">
                                <?php else: ?>
                                    <p class="text-muted">Tidak ada gambar</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <a href="./index.php" class="btn btn-primary">❮❮ Kembali</a>
                    </form>
                </div>
            </div>
        </div>
        <?php include '../../../user/partials/footer.php'; ?>
    </div>
</div>
<?php include '../../../user/partials/script.php'; ?>