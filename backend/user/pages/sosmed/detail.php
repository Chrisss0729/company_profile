<?php
include "../../../user/partials/header.php";
$page = 'sosmed';
include "../../../user/partials/sidebar.php";
?>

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
                    <h4 class="fw-bold text-primary">👁 Detail Social Media</h4>
                </div>

                <?php include '../../action/sosmed/show.php'; ?>

                <form>
                    <div class="mb-3">
                        <label class="form-label">Icon</label>
                        <div class="d-flex align-items-center">
                            <i class="<?= $sosmed->icon ?> fs-3 me-3"></i>
                            <input type="text" class="form-control" value="<?= $sosmed->icon ?>" disabled>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL Link</label>
                        <input type="text" class="form-control" value="<?= $sosmed->link_url ?>" disabled>
                    </div>
                    <a href="./index.php" class="btn btn-primary">❮❮ Kembali</a>
                </form>
            </div>
        </div>
        <?php include '../../../user/partials/footer.php'; ?>
    </div>
</div>
<?php include '../../../user/partials/script.php'; ?>