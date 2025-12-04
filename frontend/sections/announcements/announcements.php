<?php
include "../config/koneksi.php"; // file koneksi ke database

// query ambil data announcements
$qAnnouncements = "SELECT * FROM announcements ORDER BY id DESC LIMIT 3";
$result = mysqli_query($connect, $qAnnouncements) or die(mysqli_error($connect));
?>

<section id="announcements" class="announcements-section" class="section-after-navbar">
    <div class="container">
        <!-- Heading -->
        <div class="row text-center">
            <h1 class="display-4 fw-bold text-capitalize">Pengumuman</h1>
            <div class="heading-line mb-4"></div>
            <p class="lead mb-5">
                Informasi terbaru seputar kegiatan sekolah, agenda, dan berita penting lainnya
            </p>
        </div>

        <!-- Announcement Cards -->
        <div class="row g-4">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-lg-4 col-md-6">
                    <div class="announcement-card h-100">
                        <div class="announcement-image">
                            <img src="../storages/announcements/<?php echo $row['announcements_image']; ?>" class="img-fluid">
                        </div>
                        <div class="announcement-content">
                            <div class="announcement-category">Pengumuman</div>
                            <h3 class="announcement-title"><?php echo $row['announcements_title']; ?></h3>
                            <p class="announcement-excerpt">
                                <?php echo substr(strip_tags($row['announcements_description']), 0, 100) . "..."; ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="row mt-5">
            <div class="col-12 text-center">
                <a href="./sections/announcements/announcements_list.php" class="btn btn-purple btn-lg rounded-pill px-5 py-3 fw-semibold view-all-btn">
                    Lihat Semua Pengumuman <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>

    </div>
</section>

<!-- STYLE -->
<style>
    .announcements-section {
        margin-top: 100px;
        padding: 80px 20px;
        background: #fff;
    }

    .announcement-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        display: flex;
        flex-direction: column;
    }

    .announcement-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .announcement-image {
        position: relative;
        overflow: hidden;
    }

    .announcement-image img {
        width: 100%;
        aspect-ratio: 1 / 1;
        /* bikin persegi */
        object-fit: cover;
        /* crop biar rapi */
        transition: transform 0.5s ease;
    }

    .announcement-card:hover .announcement-image img {
        transform: scale(1.05);
    }

    .announcement-date {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #2c3e50;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .announcement-content {
        padding: 25px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .announcement-category {
        font-size: 13px;
        color: #e74c3c;
        font-weight: 600;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .announcement-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 15px;
        color: #2c3e50;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        /* batasi judul max 2 baris */
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .announcement-excerpt {
        font-size: 15px;
        color: #555;
        margin-bottom: 20px;
        line-height: 1.6;
        flex-grow: 1;
    }

    .announcement-read-more {
        color: #2c3e50;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .announcement-read-more:hover {
        color: #e74c3c;
        transform: translateX(5px);
    }

    .view-all-btn {
        padding: 12px 35px;
        font-weight: 600;
        border: 2px solid #2c3e50;
        color: #2c3e50;
        transition: all 0.3s ease;
    }

    .view-all-btn:hover {
        background: #2c3e50;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(44, 62, 80, 0.3);
    }

    @media (max-width: 768px) {
        .announcements-section {
            padding: 60px 15px;
        }

        .announcement-content {
            padding: 20px;
        }
    }
</style>