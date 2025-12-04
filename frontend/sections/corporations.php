<?php
include "../config/koneksi.php"; // koneksi DB

// query ambil data corporations
$qCorporations = "SELECT * FROM corporations ORDER BY id DESC";
$resultCorporations = mysqli_query($connect, $qCorporations) or die(mysqli_error($connect));
?>

<section id="corporations" class="section-after-navbar">
    <div class="container-fluid corporations-container">
        <div class="row text-center">
            <h1 class="display-3 fw-bold text-capitalize">Our Corporations</h1>
            <div class="heading-line mb-4"></div>
            <p class="lead mb-5">Partner corporations that support our institution</p>
        </div>

        <div class="row justify-content-center align-items-center">
            <?php while ($corporation = mysqli_fetch_assoc($resultCorporations)): ?>
                <?php
                // path gambar (fallback kalau kosong)
                $imagePath = !empty($corporation['image'])
                    ? "../storages/corporations/" . $corporation['image']
                    : "assets/no-image.png";
                ?>
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-5">
                    <div class="corporation-item">
                        <div class="corporation-logo">
                            <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($corporation['title']) ?>" class="img-fluid">
                        </div>
                        <div class="corporation-content mt-2">
                            <h4 class="corporation-title"><?= htmlspecialchars($corporation['title']) ?></h4>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<style>
    .corporations-container {
        padding: 80px 20px;
        background: #f9fafb;
    }

    .heading-line {
        width: 80px;
        height: 4px;
        background: #2c3e50;
        margin: 0 auto;
    }

    .corporation-item {
        text-align: center;
        transition: all 0.3s ease;
        padding: 15px;
    }

    .corporation-item:hover {
        transform: scale(1.05);
    }

    .corporation-logo img {
        max-width: 100%;
        max-height: 100px;
        object-fit: contain;
        filter: grayscale(20%);
        transition: all 0.3s ease;
    }

    .corporation-item:hover .corporation-logo img {
        filter: grayscale(0%);
        transform: scale(1.05);
    }

    .corporation-title {
        font-size: 16px;
        font-weight: 600;
        margin: 10px 0 0 0;
        color: #2c3e50;
    }

    @media (max-width: 768px) {
        .corporations-container {
            padding: 60px 15px;
        }

        .corporation-logo img {
            max-height: 80px;
        }

        .corporation-title {
            font-size: 14px;
        }
    }
</style>