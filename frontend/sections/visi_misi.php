<?php
include "../config/koneksi.php"; // koneksi ke database

// Ambil data visi
$qVisi = "SELECT text FROM visi_misi WHERE category='visi'";
$visiResult = mysqli_query($connect, $qVisi);

// Ambil data misi
$qMisi = "SELECT text FROM visi_misi WHERE category='misi'";
$misiResult = mysqli_query($connect, $qMisi);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Visi & Misi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            margin: 0;
        }

        .container-fluid {
            padding: 80px 20px;
            background: linear-gradient(135deg, #f8f9fa, #eef2f3);
        }

        .section-title {
            text-align: center;
            font-size: 40px;
            font-weight: 700;
            color: black;
            /* Diubah dari gradient ke hitam */
            margin-bottom: 20px;
        }

        .card {
            max-width: 900px;
            margin: 20px auto;
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .1);
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-8px);
        }

        .card h2 {
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .card p {
            color: #555;
            line-height: 1.8;
        }

        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        ul li {
            margin-bottom: 12px;
            color: #444;
            font-size: 15px;
        }
    </style>
</head>

<body>
    <section id="visi-misi" class="section-after-navbar">
        <div class="container-fluid">
            <h1 class="section-title">Visi & Misi Sekolah</h1>
            <div class="heading-line"></div>

            <!-- Visi -->
            <div class="card">
                <h2><i class="fas fa-lightbulb"></i> Visi</h2>
                <?php while ($visi = mysqli_fetch_assoc($visiResult)) { ?>
                    <p><?php echo $visi['text']; ?></p>
                <?php } ?>
            </div>

            <!-- Misi -->
            <div class="card">
                <h2><i class="fas fa-tasks"></i> Misi</h2>
                <?php while ($visi = mysqli_fetch_assoc($misiResult)) { ?>
                    <p><?php echo $visi['text']; ?></p>
                <?php } ?>
            </div>
        </div>
    </section>
</body>

</html>