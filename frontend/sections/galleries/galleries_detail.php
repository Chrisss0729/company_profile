<?php
include "../../../config/koneksi.php"; // koneksi database
include "../../partials/header.php";

$id = $_GET["id"] ?? 0;

// Ambil data gallery berdasarkan ID
$qGallery = "SELECT * FROM galleries WHERE id = $id";
$result = mysqli_query($connect, $qGallery);
$item = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan
if (!$item) {
    $item = [
        "title" => "Tidak ditemukan",
        "description" => "Data tidak tersedia"
    ];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $item["title"] ?></title>

    <link rel="icon" type="image/png" href="../../../storages/about/1755832991.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --accent: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gradient: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            --gradient-hover: linear-gradient(135deg, #3a56d4 0%, #2d0a82 100%);
        }

        body {
            background-color: #f0f2f5;
            font-family: 'Poppins', sans-serif;
            color: #333;
            padding: 0;
            margin: 0;
        }

        .hero-section {
            background: var(--gradient);
            color: white;
            padding: 80px 0 60px;
            position: relative;
            overflow: hidden;
            margin-bottom: 50px;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23ffffff' fill-opacity='0.1' d='M0,128L48,117.3C96,107,192,85,288,112C384,139,480,213,576,218.7C672,224,768,160,864,128C960,96,1056,96,1152,117.3C1248,139,1344,181,1392,202.7L1440,224L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E");
            background-size: cover;
            background-position: center bottom;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .container-custom {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .page-title {
            font-weight: 800;
            font-size: 2.8rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .gallery-detail {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            margin-top: -40px;
            position: relative;
            z-index: 10;
        }

        .gallery-header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 25px;
            border-bottom: 2px solid #f0f0f0;
            position: relative;
        }

        .gallery-header h1 {
            color: var(--dark);
            font-weight: 800;
            margin-bottom: 15px;
            font-size: 2.2rem;
        }

        .gallery-job {
            font-style: italic;
            color: #6c757d;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .gallery-icon {
            font-size: 3rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }

        .gallery-image {
            max-width: 100%;
            margin: 30px 0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .gallery-image img {
            width: 100%;
            height: auto;
            transition: transform 0.5s ease;
        }

        .gallery-image:hover img {
            transform: scale(1.03);
        }

        .image-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--accent);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(247, 37, 133, 0.3);
        }

        .gallery-meta {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .gallery-category {
            font-weight: 600;
            color: var(--primary);
            display: flex;
            align-items: center;
        }

        .gallery-category i {
            margin-right: 8px;
        }

        .gallery-content {
            line-height: 1.8;
            color: #444;
            font-size: 1.1rem;
            margin-bottom: 40px;
            padding: 0 10px;
        }

        .gallery-content p {
            margin-bottom: 20px;
        }

        .btn-modern {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .btn-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
            color: white;
            background: var(--gradient-hover);
        }

        .btn-modern:hover::before {
            transform: translateX(0);
        }

        .btn-modern i {
            margin-right: 8px;
        }

        .not-found {
            text-align: center;
            padding: 60px 40px;
        }

        .not-found i {
            font-size: 5rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
            display: inline-block;
        }

        .not-found h2 {
            color: var(--dark);
            font-weight: 700;
            margin-bottom: 15px;
        }

        .not-found p {
            color: #6c757d;
            margin-bottom: 30px;
        }

        .floating-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--gradient);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
            z-index: 100;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .floating-btn:hover {
            transform: translateY(-5px) rotate(5deg);
            color: white;
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.5);
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 2.2rem;
            }

            .hero-section {
                padding: 60px 0 40px;
            }

            .gallery-detail {
                padding: 25px;
                margin-top: -30px;
            }

            .gallery-header h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>
    <section class="hero-section">
        <div class="container-custom">
            <div class="hero-content text-center">
                <h1 class="page-title"><i class="fas fa-images me-3"></i>Detail Galeri</h1>
                <p class="page-subtitle">Informasi lengkap tentang item galeri</p>
            </div>
        </div>
    </section>

    <div class="container-custom">
        <div style="height: 20px;"></div>

        <?php if ($item && $item["title"] !== "Tidak ditemukan"): ?>
            <div class="gallery-detail">
                <div class="gallery-header">
                    <div class="gallery-icon">
                        <i class="fas fa-image"></i>
                    </div>
                    <h1><?= $item["title"] ?></h1>
                    <?php if (!empty($item['job'])): ?>
                        <div class="gallery-job"><?= $item['job'] ?></div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($item['image'])): ?>
                    <div class="gallery-image">
                        <img src="../../../storages/galleries/<?= $item['image'] ?>" alt="<?= $item['title'] ?>">
                        <div class="image-badge">Galeri</div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($item['category'])): ?>
                    <div class="gallery-meta">
                        <span class="gallery-category">
                            <i class="fas fa-tag"></i> Kategori: <?= $item['category'] ?>
                        </span>
                    </div>
                <?php endif; ?>

                <div class="gallery-content">
                    <?= nl2br($item["description"]) ?>
                </div>

                <div class="text-center">
                    <a href="galleries_list.php" class="btn-modern">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Galeri
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="gallery-detail not-found">
                <i class="fas fa-exclamation-triangle"></i>
                <h2>Galeri Tidak Ditemukan</h2>
                <p>Maaf, item galeri yang Anda cari tidak ditemukan.</p>
                <a href="galleries_list.php" class="btn-modern">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Galeri
                </a>
            </div>
        <?php endif; ?>
    </div>

    <a href="galleries_list.php" class="floating-btn">
        <i class="fas fa-list"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>