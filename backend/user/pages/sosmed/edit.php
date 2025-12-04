<?php include '../../../user/partials/header.php'; ?>
<?php $page = 'sosmed'; ?>
<?php include '../../../user/partials/sidebar.php'; ?>

<style>
    #main {
        margin-left: 260px;
        margin-top: 70px;
        padding: 20px;
        width: calc(100% - 260px);
        box-sizing: border-box;
    }
</style>

<div class="container-fluid page-body-wrapper">
    <div id="main" class="p-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h4 class="fw-bold text-primary">✏️ Edit Social Media</h4>
                    <a href="./index.php" class="btn btn-primary">❮❮ Kembali</a>
                </div>

                <?php include '../../action/sosmed/show.php'; ?>

                <form action="../../action/sosmed/update.php?id=<?= $sosmed->id ?>" method="POST">
                    <div class="mb-3">
                        <label for="icon" class="form-label">Icon (Class Font Awesome)</label>
                        <div class="d-flex align-items-center">
                            <i class="<?= $sosmed->icon ?> fs-3 me-3"></i>
                            <input type="text" name="icon" class="form-control" id="icon"
                                value="<?= $sosmed->icon ?>" required>
                        </div>
                        <small class="text-muted">Gunakan class Font Awesome (contoh: fab fa-facebook)</small>
                    </div>
                    <div class="mb-3">
                        <label for="link_url" class="form-label">URL Link</label>
                        <input type="url" name="link_url" class="form-control" id="link_url"
                            value="<?= $sosmed->link_url ?>" required>
                    </div>
                    <button type="submit" class="btn btn-success" name="tombol">💾 Simpan</button>
                </form>
            </div>
        </div>
        <?php include '../../../user/partials/footer.php'; ?>
    </div>
</div>
<?php include '../../../user/partials/script.php'; ?>