<?php
include "../../../config/koneksi.php"; // file koneksi ke database
include "../../partials/header.php";

// query ambil data guru
$qTeachers = "SELECT * FROM teachers ORDER BY id DESC";
$resultTeachers = mysqli_query($connect, $qTeachers) or die(mysqli_error($connect));
?>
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
        --success: #4cc9f0;
        --warning: #f9c74f;
    }

    body {
        background-color: #f0f2f5;
        font-family: 'Poppins', sans-serif;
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
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .page-title {
        font-weight: 800;
        font-size: 2.8rem;
        margin-bottom: 15px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
    }

    .page-subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto;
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

    .btn-back {
        background: #6c757d;
    }

    .btn-back:hover {
        background: #5a6268;
    }

    .teachers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        /* lebih kecil */
        gap: 20px;
        /* jarak antar card */
        margin: 30px 0;
    }

    .teacher-card {
        max-width: 250px;
        /* Batas lebar card */
        margin: 0 auto;
        /* Biar tetap center */
        background: white;
        border-radius: 12px;
        /* lebih kecil dari 16px */
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        text-align: center;
    }

    .teacher-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    /* Container untuk gambar dengan rasio 9:16 */
    .card-image-container {
        position: relative;
        width: 100%;
        padding-top: 125%;
        /* 4:5 Aspect Ratio */
        overflow: hidden;
    }


    .card-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .teacher-card:hover .card-image img {
        transform: scale(1.05);
    }

    .card-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        z-index: 10;
    }

    .badge-math {
        background: linear-gradient(135deg, #FFD700 0%, #DAA520 100%);
    }

    .badge-science {
        background: linear-gradient(135deg, #4cc9f0 0%, #3a0ca3 100%);
    }

    .badge-language {
        background: linear-gradient(135deg, #f72585 0%, #7209b7 100%);
    }

    .badge-other {
        background: var(--accent);
        box-shadow: 0 4px 10px rgba(247, 37, 133, 0.3);
    }

    .card-content {
        padding: 25px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .card-title {
        font-size: 1.1rem;
        margin-bottom: 8px;
    }

    .card-major {
        font-size: 0.9rem;
        margin-bottom: 10px;
    }

    .teacher-meta {
        display: flex;
        justify-content: center;
        margin-bottom: 15px;
        font-size: 0.9rem;
        color: #6c757d;
    }

    .teacher-id {
        display: flex;
        align-items: center;
    }

    .teacher-id i {
        margin-right: 5px;
    }

    .social-links {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 20px;
    }

    .social-links a {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--gradient);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .social-links a:hover {
        transform: translateY(-3px);
        background: var(--gradient-hover);
    }

    .no-teachers {
        text-align: center;
        padding: 60px 20px;
        grid-column: 1 / -1;
    }

    .no-teachers i {
        font-size: 5rem;
        margin-bottom: 20px;
        color: #dee2e6;
        background: var(--gradient);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .no-teachers h3 {
        color: #6c757d;
        margin-bottom: 15px;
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

    .ribbon {
        position: absolute;
        top: 15px;
        left: -5px;
        z-index: 1;
        overflow: hidden;
        width: 75px;
        height: 75px;
        text-align: right;
    }

    .ribbon span {
        font-size: 0.8rem;
        font-weight: bold;
        color: #FFF;
        text-transform: uppercase;
        text-align: center;
        line-height: 20px;
        transform: rotate(-45deg);
        width: 100px;
        display: block;
        background: var(--accent);
        box-shadow: 0 3px 10px -5px rgba(0, 0, 0, 1);
        position: absolute;
        top: 19px;
        left: -21px;
    }

    .ribbon span::before {
        content: "";
        position: absolute;
        left: 0px;
        top: 100%;
        z-index: -1;
        border-left: 3px solid transparent;
        border-right: 3px solid var(--accent);
        border-bottom: 3px solid transparent;
        border-top: 3px solid var(--accent);
    }

    .ribbon span::after {
        content: "";
        position: absolute;
        right: 0px;
        top: 100%;
        z-index: -1;
        border-left: 3px solid var(--accent);
        border-right: 3px solid transparent;
        border-bottom: 3px solid transparent;
        border-top: 3px solid var(--accent);
    }

    @media (max-width: 768px) {
        .teachers-grid {
            grid-template-columns: 1fr;
        }

        .page-title {
            font-size: 2.2rem;
        }

        .hero-section {
            padding: 60px 0 40px;
        }

        /* Untuk mobile, ubah rasio menjadi 3:4 agar lebih sesuai */
        .card-image-container {
            padding-top: 133.33%;
            /* 3:4 Aspect Ratio */
        }
    }
</style>

<body>
    <section class="hero-section">
        <div class="container-custom">
            <div class="hero-content text-center">
                <h1 class="page-title"><i class="fas fa-chalkboard-teacher me-3"></i>Daftar Guru</h1>
                <p class="page-subtitle">Semua guru dan pengajar yang mengajar di sekolah</p>
            </div>
        </div>
    </section>

    <div class="container-custom">
        <div class="text-center mb-5">
            <a href="../../#teachers" class="btn-modern btn-back">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Beranda
            </a>
        </div>

        <div class="teachers-grid">
            <?php if (mysqli_num_rows($resultTeachers) > 0): ?>
                <?php while ($teacher = mysqli_fetch_assoc($resultTeachers)):
                    // Ambil nilai dari database
                    $name = isset($teacher['teachers_name']) ? $teacher['teachers_name'] : 'Nama Guru Tidak Tersedia';
                    $photo = isset($teacher['teachers_photo']) ? $teacher['teachers_photo'] : '';
                    $major = isset($teacher['teachers_major']) ? $teacher['teachers_major'] : '';

                    // Tentukan badge berdasarkan mata pelajaran
                    $badgeClass = 'badge-other';
                    $badgeText = 'Guru';

                    $majorLower = strtolower($major);
                    if (strpos($majorLower, 'matematika') !== false || strpos($majorLower, 'math') !== false) {
                        $badgeClass = 'badge-math';
                        $badgeText = 'Matematika';
                    } elseif (strpos($majorLower, 'ipa') !== false || strpos($majorLower, 'science') !== false) {
                        $badgeClass = 'badge-science';
                        $badgeText = 'IPA';
                    } elseif (strpos($majorLower, 'bahasa') !== false || strpos($majorLower, 'language') !== false) {
                        $badgeClass = 'badge-language';
                        $badgeText = 'Bahasa';
                    }
                ?>
                    <div class="teacher-card">
                        <?php if (strpos(strtolower($name), 'kepala') !== false || strpos($majorLower, 'koordinator') !== false): ?>
                            <div class="ribbon"><span>Staff</span></div>
                        <?php endif; ?>

                        <div class="card-image-container">
                            <div class="card-image">
                                <img src="<?= !empty($photo)
                                                ? '../../../storages/teachers/' . $photo
                                                : 'https://via.placeholder.com/300x533?text=No+Photo' ?>"
                                    alt="<?= htmlspecialchars($name) ?>">
                                <div class="card-badge <?= $badgeClass ?>"><?= $badgeText ?></div>
                            </div>
                        </div>
                        <div class="card-content">
                            <h3 class="card-title"><?= $name ?></h3>
                            <div class="card-major"><?= !empty($major) ? $major : 'Guru' ?></div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-teachers">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <h3>Belum Ada Data Guru</h3>
                    <p>Silakan kembali lagi nanti untuk melihat informasi guru.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <a href="../../#teachers" class="floating-btn">
        <i class="fas fa-home"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>