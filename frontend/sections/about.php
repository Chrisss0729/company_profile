<?php
include "../config/koneksi.php"; // file koneksi ke database

// Ambil data dari tabel abouts
$qAbout = "SELECT * FROM abouts";
$result = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
?>

<!DOCTYPE html>
<html lang="id">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #f8f9fa;
        margin: 0;
    }

    .container-fluid {
        padding: 80px 20px;
        background: linear-gradient(135deg, #e3f2fd, #f8f9fa);
    }

    .section-title {
        text-align: center;
        font-size: 40px;
        font-weight: 700;
        color: black;
        /* tulisan jadi hitam */
        margin-bottom: 10px;
    }

    .about-card {
        max-width: 1100px;
        margin: 50px auto;
        background: #fff;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        display: flex;
        gap: 40px;
        align-items: center;
        transition: .4s;
    }

    .about-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .about-left {
        flex: 1;
        position: relative;
    }

    .about-left img {
        max-width: 200px;
        margin-bottom: 20px;
    }

    .about-left .banner {
        max-width: 100%;
        border-radius: 15px;
    }

    .about-right {
        flex: 2;
        text-align: left;
    }

    .about-right p {
        color: #555;
        line-height: 1.8;
        margin-bottom: 15px;
    }

    .about-right strong {
        color: #8e44ad;
    }

    .school-header {
        display: flex;
        align-items: center;
        gap: 15px;
        /* jarak antara logo & teks */
        margin-bottom: 20px;
    }

    .school-header .logo-inline {
        width: 60px;
        /* kecil di samping teks */
        height: auto;
        border-radius: 50%;
        background: #fff;
        padding: 5px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .school-header h2 {
        margin: 0;
        font-size: 24px;
        color: #2c3e50;
    }

    .banner-wrapper {
        position: relative;
        display: inline-block;
    }

    .banner {
        max-width: 100%;
        border-radius: 15px;
        max-width: 100%;
        width: auto;
        height: auto;
        display: block;
    }

    .logo-on-banner {
        position: absolute;
        top: -15px;
        /* jarak dari atas */
        left: -15px;
        /* jarak dari kiri */
        width: 50px;
        /* ukuran logo lebih besar */
        height: auto;
        border-radius: 10px;
        background: #fff;
        /* opsional: biar logonya jelas */
        padding: 8px;
        /* opsional */
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }

    h1.section-title {
        color: #000 !important;
    }

    @media (max-width: 768px) {
        .about-card {
            flex-direction: column;
            text-align: center;
        }

        .about-right {
            text-align: center;
        }
    }
</style>

<body>
    <section id="about" class="section-after-navbar">
        <div class="container-fluid">
            <h1 class="section-title" style="color: black !important;">Tentang Kami</h1>
            <div class="heading-line"></div>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="about-card">
                    <!-- Kiri -->
                    <div class="about-left">
                        <div class="banner-wrapper">
                            <img src="../storages/about/<?php echo $row['school_banner']; ?>" class="banner" alt="Banner Sekolah">
                            <img src="../storages/about/<?php echo $row['school_logo']; ?>" class="logo-on-banner" alt="Logo Sekolah">
                        </div>
                    </div>

                    <!-- Kanan -->
                    <div class="about-right">
                        <h2><?php echo $row['school_name']; ?> (Sejak <?php echo $row['since']; ?>)</h2>
                        <p><strong><?php echo $row['school_tagline']; ?></strong></p>
                        <p><?php echo $row['school_description']; ?></p>
                        <p><i class="fas fa-calendar-alt"></i> <?php echo $row['since']; ?> - sekarang</p>
                        <p><i class="fas fa-map-marker-alt"></i> <?php echo $row['alamat']; ?></p>
                        <p><i class="fas fa-mobile-alt"></i> <?php echo $row['school_phone']; ?></p>
                        <p><i class="fas fa-envelope"></i> <?php echo $row['school_email']; ?></p>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
</body>

</html>