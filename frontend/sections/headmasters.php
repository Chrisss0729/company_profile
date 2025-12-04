<?php
include "../config/koneksi.php"; // koneksi database

// Ambil data dari tabel headmasters
$qHeadmaster = "SELECT * FROM headmasters ORDER BY id DESC LIMIT 1";
$result = mysqli_query($connect, $qHeadmaster);
$headmaster = mysqli_fetch_assoc($result);

// Statistik singkat
$totalGuru = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as total FROM teachers"))['total'];
$totalJurusan = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as total FROM majors"))['total'];
$totalPrestasi = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as total FROM achievements"))['total'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kepala Sekolah</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .container-fluid {
            padding: 80px 20px;
            background: linear-gradient(135deg, #fdfbfb, #ebedee);
            position: relative;
        }

        .container-fluid::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("https://www.transparenttextures.com/patterns/paper-fibers.png");
            opacity: 0.2;
            pointer-events: none;
        }

        .section-title {
            text-align: center;
            font-size: 36px;
            font-weight: 700;
            color: #222;
            margin-bottom: 10px;
        }

        .headmaster-card {
            max-width: 950px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            flex-direction: row;
            /* defaultnya baris */
            gap: 30px;
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: .4s;
            position: relative;
            overflow: hidden;
        }

        .headmaster-text {
            flex: 2;
            color: #444;
            line-height: 1.8;
        }

        /* Biar quote full-width di dalam card */
        .headmaster-quote {
            flex-basis: 100%;
            /* ambil 1 baris penuh */
            margin-top: 20px;
            font-style: italic;
            padding: 15px 20px;
            border-left: 5px solid #6a11cb;
            background: #f9f9ff;
            border-radius: 10px;
            color: #333;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        .headmaster-card::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 120px;
            height: 120px;
            background: radial-gradient(circle, rgba(67, 97, 238, 0.2), transparent 70%);
            border-bottom-left-radius: 100%;
        }

        .headmaster-card:hover {
            transform: translateY(-8px);
        }

        .headmaster-img {
            flex: 1 1 240px;
            text-align: center;
        }

        .headmaster-img img {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .15);
            transition: transform .4s ease;
        }

        .headmaster-img img:hover {
            transform: scale(1.05) rotate(2deg);
        }

        .headmaster-text h3 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #222;
        }

        .headmaster-info {
            margin-top: 15px;
            font-size: 0.95rem;
            color: #555;
        }

        .headmaster-info i {
            color: #6a11cb;
            margin-right: 8px;
        }

        /* Statistik Cards */
        .stats-row {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-bottom: 50px;
            flex-wrap: wrap;
        }

        .stats-card {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            text-align: center;
            padding: 25px;
            border-radius: 15px;
            width: 220px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            transition: transform .3s;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .stats-card i {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .stats-card h3 {
            font-size: 28px;
            margin: 0;
        }

        .stats-card p {
            margin: 0;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <section id="kepala-sekolah" class="section-after-navbar">
        <div class="container-fluid">
            <h1 class="section-title">Kepala Sekolah</h1>
            <div class="heading-line"></div>

            <?php if ($headmaster) { ?>
                <div class="stats-row">
                    <div class="stats-card">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <h3><?= $totalGuru ?></h3>
                        <p>Guru</p>
                    </div>
                    <div class="stats-card">
                        <i class="fas fa-book-open"></i>
                        <h3><?= $totalJurusan ?></h3>
                        <p>Jurusan</p>
                    </div>
                    <div class="stats-card">
                        <i class="fas fa-trophy"></i>
                        <h3><?= $totalPrestasi ?></h3>
                        <p>Prestasi</p>
                    </div>
                </div>
                <div class="headmaster-card">
                    <div class="headmaster-img">
                        <h3><i class="fas fa-user-tie"></i> Kepala Sekolah</h3>
                        <img src="../storages/headmasters/<?php echo $headmaster['headmaster_photo']; ?>" alt="Kepala Sekolah">
                    </div>

                    <div class="headmaster-text">
                        <h3><?php echo $headmaster['headmaster_name']; ?></h3>
                        <p><?php echo nl2br($headmaster['headmaster_description']); ?></p>

                        <div class="headmaster-info">
                            <p><i class="fas fa-calendar"></i> Masa Jabatan: 2023 - Sekarang</p>
                            <p><i class="fas fa-envelope"></i> sekolah@smkn1sanden.sch.id</p>
                            <p><i class="fas fa-phone"></i> 0274 281-2187</p>
                        </div>
                    </div>
                    <div class="headmaster-quote">
                        <i class="fas fa-quote-left"></i>
                        "Belajar bukan hanya mengisi otak dengan ilmu, tetapi juga membentuk hati dengan akhlak."
                        <i class="fas fa-quote-right"></i>
                    </div>
                </div>


            <?php } else { ?>
                <p style="text-align:center; color:#888;">Data kepala sekolah belum tersedia.</p>
            <?php } ?>
        </div>
    </section>
</body>

</html>