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
                    <h4 class="fw-bold text-primary">➕ Tambah Social Media</h4>
                    <a href="./index.php" class="btn btn-primary">❮❮ Kembali</a>
                </div>

                <form action="../../action/sosmed/store.php" method="POST">
                    <div class="mb-3">
                        <label for="icon" class="form-label">Icon (Class Font Awesome)</label>
                        <input type="text" name="icon" class="form-control" id="icon"
                            placeholder="Contoh: fab fa-facebook, fab fa-instagram" required>
                        <small class="text-muted">Gunakan class Font Awesome (contoh: fab fa-facebook)</small>
                    </div>
                    <div class="mb-3">
                        <label for="link_url" class="form-label">URL Link</label>
                        <input type="url" name="link_url" class="form-control" id="link_url"
                            placeholder="Contoh: https://facebook.com/sekolah" required>
                    </div>
                    <button type="submit" class="btn btn-success" name="tombol">✚ Tambah</button>
                </form>
            </div>
        </div>
        <?php include '../../../user/partials/footer.php'; ?>
    </div>
</div>

<?php include '../../../user/partials/script.php'; ?>