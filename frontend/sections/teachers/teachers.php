<?php
include "../config/koneksi.php"; // file koneksi ke database

// query ambil data teachers
$qTeachers = "SELECT * FROM teachers ORDER BY id DESC LIMIT 3";
$result = mysqli_query($connect, $qTeachers) or die(mysqli_error($connect));
?>

<section id="teachers" class="teachers-section" class="section-after-navbar">
    <div class="container">
        <!-- Heading -->
        <div class="row text-center">
            <h1 class="display-4 fw-bold text-capitalize">Guru Kami</h1>
            <div class="heading-line mb-4"></div>
            <p class="lead mb-5">
                Tenaga pengajar profesional dan berpengalaman yang siap membimbing siswa meraih prestasi
            </p>
        </div>

        <!-- Teacher Cards -->
        <div class="row g-4">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-lg-4 col-md-6">
                    <div class="teacher-card h-100">
                        <div class="teacher-image">
                            <img src="../storages/teachers/<?php echo $row['teachers_photo']; ?>" class="img-fluid">
                        </div>
                        <div class="teacher-content">
                            <div class="teacher-category">Guru</div>
                            <h3 class="teacher-title"><?php echo $row['teachers_name']; ?></h3>
                            <p class="teacher-excerpt">
                                <?php echo substr(strip_tags($row['teachers_major']), 0, 100) . ""; ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="row mt-5">
            <div class="col-12 text-center">
                <a href="./sections/teachers/teachers_list.php" class="btn btn-purple btn-lg rounded-pill px-5 py-3 fw-semibold view-all-btn">
                    Lihat Semua Guru <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>

    </div>
</section>

<!-- STYLE -->
<style>
    .teachers-section {
        margin-top: 100px;
        padding: 80px 20px;
        background: #f8f9fa;
    }

    .teacher-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        display: flex;
        flex-direction: column;
        text-align: center;
        padding: 15px;
        /* lebih kecil */
    }

    .teacher-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .teacher-image {
        position: relative;
        overflow: hidden;
        padding: 10px;
        /* diperkecil */
    }

    .teacher-image img {
        width: 70%;
        /* fotonya diperkecil */
        aspect-ratio: 1 / 1;
        object-fit: cover;
        border-radius: 50%;
        transition: transform 0.5s ease;
        border: 4px solid #f1f1f1;
        margin: 0 auto;
    }

    .teacher-card:hover .teacher-image img {
        transform: scale(1.05);
    }

    .teacher-content {
        padding: 15px;
        /* lebih kecil */
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .teacher-title {
        font-size: 18px;
        /* lebih kecil */
        font-weight: 600;
        margin-bottom: 6px;
        color: #2c3e50;
        line-height: 1.2;
    }

    .teacher-category {
        font-size: 11px;
        /* lebih kecil */
        margin-bottom: 6px;
    }

    .teacher-subject {
        font-size: 16px;
        color: #e74c3c;
        font-weight: 600;
        margin-bottom: 15px;
        font-style: italic;
    }

    .teacher-excerpt {
        font-size: 13px;
        /* lebih kecil */
        margin-bottom: 15px;
        line-height: 1.4;
    }

    .teacher-social {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: auto;
    }

    .teacher-social a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #f1f1f1;
        color: #2c3e50;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .teacher-social a:hover {
        background: #3498db;
        color: white;
        transform: translateY(-3px);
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
        .teachers-section {
            padding: 60px 15px;
        }

        .teacher-content {
            padding: 20px;
        }

        .teacher-image {
            padding: 15px 15px 0;
        }

        .teacher-image img {
            width: 80%;
        }
    }
</style>