<?php
include "../config/koneksi.php"; // koneksi database

// Ambil 3 data terbaru dari tabel majors
$qMajors = "SELECT * FROM majors ORDER BY id DESC LIMIT 3";
$majors = mysqli_query($connect, $qMajors);
?>

<section id="majors" class="py-5 bg-light" class="section-after-navbar">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h1 class="display-4 fw-bold text-dark mb-3" style="color: black !important;">Jurusan</h1>
                <div class="heading-line mb-4"></div>
                <p class="lead text-muted mt-4">Berbagai jurusan unggulan yang tersedia di sekolah kami dengan fasilitas dan pengajar profesional</p>
            </div>
        </div>

        <div class="row justify-content-center g-4">
            <?php while ($row = mysqli_fetch_assoc($majors)) { ?>
                <div class="col-lg-4 col-md-6">
                    <div class="major-card shadow-lg rounded-4 overflow-hidden h-100 bg-white transition-all">
                        <!-- kalau ada gambar -->
                        <?php if (!empty($row['majors_image'])) { ?>
                            <div class="major-image-container">
                                <div class="major-image">
                                    <img src="../storages/majors/<?php echo $row['majors_image']; ?>"
                                        alt="<?php echo $row['majors_name']; ?>"
                                        class="major-img">
                                    <div class="image-overlay"></div>
                                </div>
                            </div>
                        <?php } else { ?>
                            <!-- fallback icon kalau gak ada gambar -->
                            <div class="major-icon-container">
                                <div class="major-icon py-5 bg-gradient-primary text-white">
                                    <i class="fas fa-graduation-cap fa-4x"></i>
                                </div>
                            </div>
                        <?php } ?>

                        <div class="p-4">
                            <h3 class="major-title fw-bold text-dark mb-3"><?php echo $row['majors_name']; ?></h3>
                            <p class="major-head text-primary fw-semibold mb-2">
                                <i class="fas fa-user-tie me-2"></i>Kepala Jurusan: <?php echo $row['head']; ?>
                            </p>
                            <p class="major-desc text-muted"><?php
                                                                $desc = $row['majors_description'];
                                                                echo strlen($desc) > 120 ? substr($desc, 0, 120) . '...' : $desc;
                                                                ?></p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="row mt-5">
            <div class="col-12 text-center">
                <a href="./sections/majors/majors_list.php"
                    class="btn btn-purple btn-lg rounded-pill px-5 py-3 fw-semibold view-all-btn">
                    Lihat Semua Jurusan <i class="fas fa-arrow-right ms-2"></i>
                </a>

            </div>
        </div>
    </div>
</section>

<style>
    .major-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
    }

    .major-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1) !important;
    }

    .major-image-container {
        position: relative;
        width: 100%;
        padding-top: 100%;
        /* Membuat container persegi 1:1 */
    }

    .major-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .major-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* Crop gambar agar rapi tanpa distorsi */
        transition: transform 0.5s ease;
    }

    .major-card:hover .major-img {
        transform: scale(1.05);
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

    .major-card:hover .image-overlay {
        opacity: 1;
    }

    .major-icon-container {
        position: relative;
        width: 100%;
        padding-top: 100%;
        /* Membuat container icon persegi 1:1 */
    }

    .major-icon {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .major-card:hover .major-icon {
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

    .major-head {
        font-size: 14px;
        background: rgba(102, 126, 234, 0.1);
        padding: 8px 12px;
        border-radius: 20px;
        display: inline-block;
    }
</style>