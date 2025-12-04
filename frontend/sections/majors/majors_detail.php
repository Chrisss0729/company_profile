<?php
include "../../../config/koneksi.php"; // koneksi database
include "../../partials/header.php";

$id = $_GET["id"] ?? 0;

// Ambil data jurusan berdasarkan ID
$qMajor = "SELECT * FROM majors WHERE id = $id";
$result = mysqli_query($connect, $qMajor);
$item = mysqli_fetch_assoc($result);

// Jika data tidak ditemukan
if (!$item) {
    $item = [
        "majors_name" => "Tidak ditemukan",
        "majors_description" => "Data tidak tersedia"
    ];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $item["majors_name"] ?></title>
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

        .major-detail {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
            margin-top: -40px;
            position: relative;
            z-index: 10;
        }

        .major-header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 25px;
            border-bottom: 2px solid #f0f0f0;
            position: relative;
        }

        .major-header h1 {
            color: var(--dark);
            font-weight: 800;
            margin-bottom: 15px;
            font-size: 2.2rem;
        }

        .major-head {
            font-style: italic;
            color: #6c757d;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        .major-icon {
            font-size: 3rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }

        .major-image {
            max-width: 100%;
            margin: 30px 0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .major-image img {
            width: 100%;
            height: auto;
            transition: transform 0.5s ease;
        }

        .major-image:hover img {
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

        .major-content {
            line-height: 1.8;
            color: #444;
            font-size: 1.1rem;
            margin-bottom: 40px;
            padding: 0 10px;
        }

        .major-content p {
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

            .major-detail {
                padding: 25px;
                margin-top: -30px;
            }

            .major-header h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>
    <section class="hero-section">
        <div class="container-custom">
            <div class="hero-content text-center">
                <h1 class="page-title"><i class="fas fa-graduation-cap me-3"></i>Detail Jurusan</h1>
                <p class="page-subtitle">Informasi lengkap tentang jurusan</p>
            </div>
        </div>
    </section>

    <div class="container-custom">
        <div style="height: 20px;"></div>

        <?php if ($item && $item["majors_name"] !== "Tidak ditemukan"): ?>
            <div class="major-detail">
                <div class="major-header">
                    <div class="major-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h1><?= $item["majors_name"] ?></h1>
                    <?php if (!empty($item['head'])): ?>
                        <div class="major-head">Kepala Jurusan: <?= $item['head'] ?></div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($item['majors_image'])): ?>
                    <div class="major-image">
                        <img src="../../../storages/majors/<?= $item['majors_image'] ?>" alt="<?= $item['majors_name'] ?>">
                        <div class="image-badge">Jurusan</div>
                    </div>
                <?php endif; ?>

                <div class="major-content">
                    <?= nl2br($item["majors_description"]) ?>
                </div>

                <div class="text-center">
                    <a href="majors_list.php" class="btn-modern">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Jurusan
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="major-detail not-found">
                <i class="fas fa-exclamation-triangle"></i>
                <h2>Jurusan Tidak Ditemukan</h2>
                <p>Maaf, jurusan yang Anda cari tidak ditemukan.</p>
                <a href="majors_list.php" class="btn-modern">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Jurusan
                </a>
            </div>
        <?php endif; ?>
    </div>

    <a href="majors_list.php" class="floating-btn">
        <i class="fas fa-list"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>