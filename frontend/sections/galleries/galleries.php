<?php
include "../config/koneksi.php"; // file koneksi ke database

// query ambil data galeri
$qGalleries = "SELECT * FROM galleries ORDER BY id DESC LIMIT 3";
$resultGalleries = mysqli_query($connect, $qGalleries) or die(mysqli_error($connect));

// query untuk mendapatkan kategori unik
$qCategories = "SELECT DISTINCT category FROM galleries";
$resultCategories = mysqli_query($connect, $qCategories) or die(mysqli_error($connect));
?>

<section id="galleries" class="galleries-section" class="section-after-navbar">
    <div class="container-fluid">
        <div class="row text-center">
            <h1 class="display-3 fw-bold text-capitalize">Galeri</h1>
            <div class="heading-line mb-4"></div>
            <p class="lead mb-5">Kumpulan momen berharga dan kegiatan sekolah yang telah kami abadikan</p>
        </div>

        <!-- GALLERY ITEMS -->
        <div class="row gallery-container">
            <?php
            // Reset pointer result untuk digunakan kembali
            mysqli_data_seek($resultGalleries, 0);

            while ($item = mysqli_fetch_assoc($resultGalleries)):
                $filterClass = strtolower(str_replace(' ', '-', $item['category']));
            ?>
                <div class="col-lg-4 col-md-6 mb-4 gallery-item <?= $filterClass ?>">
                    <div class="gallery-card">
                        <div class="gallery-image">
                            <img src="../storages/galleries/<?= $item["image"] ?>" alt="<?= $item["title"] ?>" class="img-fluid">
                            <div class="gallery-overlay">
                                <div class="gallery-info">
                                    <h4><?= $item["title"] ?></h4>
                                    <p class="mb-1">Kategori: <?= $item["category"] ?></p>
                                    <?php if (!empty($item["job"])): ?>
                                        <p class="mb-2"><?= $item["job"] ?></p>
                                        <p class="mb-2"><?= $item["description"] ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="row mt-5">
            <div class="col-12 text-center">
                <a href="./sections/galleries/galleries_list.php" class="btn btn-purple btn-lg rounded-pill px-5 py-3 fw-semibold view-all-btn">
                    Lihat Semua Galleries <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>>
    </div>
</section>

<style>
    .galleries-section {
        padding: 80px 20px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }

    .heading-line {
        width: 100px;
        height: 4px;
        background: #2c3e50;
        margin: 0 auto;
        border-radius: 2px;
    }

    .btn-filter {
        background: transparent;
        border: 2px solid #2c3e50;
        color: #2c3e50;
        padding: 10px 25px;
        margin: 0 8px 15px;
        border-radius: 30px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-filter:hover,
    .btn-filter.active {
        background: #2c3e50;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(44, 62, 80, 0.3);
    }

    .gallery-card {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        background: white;
    }

    .gallery-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .gallery-image {
        position: relative;
        overflow: hidden;
        aspect-ratio: 4/3;
    }

    .gallery-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .gallery-card:hover .gallery-image img {
        transform: scale(1.1);
    }

    .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(44, 62, 80, 0.9);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: all 0.4s ease;
        padding: 20px;
    }

    .gallery-card:hover .gallery-overlay {
        opacity: 1;
    }

    .gallery-info {
        text-align: center;
        color: white;
        transform: translateY(20px);
        transition: all 0.4s ease;
    }

    .gallery-card:hover .gallery-info {
        transform: translateY(0);
    }

    .gallery-info h4 {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 10px;
        color: #fff;
    }

    .gallery-info p {
        font-size: 14px;
        margin-bottom: 12px;
        opacity: 0.9;
        color: #e9ecef;
    }

    .gallery-actions {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 20px;
    }

    .gallery-actions a {
        width: 45px;
        height: 45px;
        background: #3498db;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 18px;
    }

    .gallery-actions a:hover {
        background: white;
        color: #2c3e50;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(255, 255, 255, 0.2);
    }

    .view-all-btn {
        padding: 15px 40px;
        font-weight: 600;
        border: 2px solid #2c3e50;
        color: #2c3e50;
        transition: all 0.3s ease;
        font-size: 18px;
        border-radius: 50px;
    }

    .view-all-btn:hover {
        background: #2c3e50;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(44, 62, 80, 0.3);
    }

    @media (max-width: 768px) {
        .galleries-section {
            padding: 60px 15px;
        }

        .btn-filter {
            padding: 8px 20px;
            margin: 0 5px 10px;
            font-size: 14px;
        }

        .gallery-image {
            height: 250px;
        }

        .gallery-info h4 {
            font-size: 18px;
        }

        .view-all-btn {
            padding: 12px 30px;
            font-size: 16px;
        }
    }

    @media (max-width: 576px) {
        .gallery-actions a {
            width: 40px;
            height: 40px;
            font-size: 16px;
        }

        .gallery-info h4 {
            font-size: 16px;
        }

        .gallery-info p {
            font-size: 12px;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<script>
    // Inisialisasi Fancybox
    Fancybox.bind("[data-fancybox]", {
        // Options
    });

    // Simple filter functionality
    document.addEventListener('DOMContentLoaded', function() {
        const filterButtons = document.querySelectorAll('.btn-filter');
        const galleryItems = document.querySelectorAll('.gallery-item');

        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                filterButtons.forEach(btn => btn.classList.remove('active'));

                // Add active class to clicked button
                this.classList.add('active');

                const filterValue = this.getAttribute('data-filter');

                galleryItems.forEach(item => {
                    if (filterValue === 'all' || item.classList.contains(filterValue)) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    });
</script>