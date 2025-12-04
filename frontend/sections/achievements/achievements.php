<?php
include "../config/koneksi.php"; // koneksi database

// Ambil 3 data terbaru dari tabel achievements
$qAchievements = "SELECT * FROM achievements ORDER BY id DESC LIMIT 3";
$achievements = mysqli_query($connect, $qAchievements);
?>

<section id="achievements" class="py-5 bg-light" class="section-after-navbar">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h1 class="display-4 fw-bold text-dark mb-3" style="color: black !important;">Prestasi</h1>
                <div class="heading-line mb-4"></div>
                <p class="lead text-muted mt-4">Berbagai prestasi membanggakan yang telah diraih oleh siswa dan atlet sekolah kami</p>
            </div>
        </div>

        <div class="row justify-content-center g-4">
            <?php while ($row = mysqli_fetch_assoc($achievements)) { ?>
                <div class="col-lg-4 col-md-6">
                    <div class="achievement-card shadow-lg rounded-4 overflow-hidden h-100 bg-white transition-all">
                        <!-- kalau ada gambar -->
                        <?php if (!empty($row['image'])) { ?>
                            <div class="achievement-image overflow-hidden">
                                <img src="../storages/achievement/<?php echo $row['image']; ?>"
                                    alt="<?php echo $row['title']; ?>"
                                    class="img-fluid w-100" style="height: 220px; object-fit: cover;">
                                <div class="image-overlay"></div>
                            </div>
                        <?php } else { ?>
                            <!-- fallback icon kalau gak ada gambar -->
                            <div class="achievement-icon py-5 bg-gradient-primary text-white">
                                <i class="fas fa-trophy fa-4x"></i>
                            </div>
                        <?php } ?>

                        <div class="p-4">
                            <h3 class="achievement-title fw-bold text-dark mb-3"><?php echo $row['title']; ?></h3>
                            <p class="achievement-desc text-muted"><?php
                                                                    $desc = $row['description'];
                                                                    echo strlen($desc) > 120 ? substr($desc, 0, 120) . '...' : $desc;
                                                                    ?></p>
                            <div class="text-center mt-4">
                                <a href="./sections/achievements/achievements_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-4">
                                    Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="row mt-5">
            <div class="col-12 text-center">
                <a href="./sections/achievements/achievements_list.php" class="btn btn-purple btn-lg rounded-pill px-5 py-3 fw-semibold view-all-btn">
                    Lihat Semua Prestasi <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<style>
    .achievement-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
    }

    .achievement-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1) !important;
    }

    .achievement-image {
        position: relative;
    }

    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.3));
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .achievement-card:hover .image-overlay {
        opacity: 1;
    }

    .achievement-icon {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transition: all 0.3s ease;
    }

    .achievement-card:hover .achievement-icon {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .transition-all {
        transition: all 0.3s ease;
    }

    .view-all-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 12px 30px;
        transition: all 0.3s ease;
    }

    .view-all-btn:hover {
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }
</style>