<?php
include "../config/koneksi.php"; // file koneksi ke database

// query ambil data blog

$qBlogs =  "SELECT * FROM blogs ORDER BY id DESC LIMIT 3";
$result = mysqli_query($connect, $qBlogs) or die(mysqli_error($connect));
?>

<section id="blog" class="blog-section" class="section-after-navbar">
    <div class="container">
        <!-- Heading -->
        <div class="row text-center">
            <h1 class="display-4 fw-bold text-capitalize">Blog</h1>
            <div class="heading-line mb-4"></div>
            <p class="lead mb-5">
                Artikel terbaru seputar kegiatan sekolah, tips belajar, dan informasi pendidikan
            </p>
        </div>

        <!-- Blog Cards -->
        <div class="row g-4">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-lg-4 col-md-6">
                    <div class="blog-card h-100">
                        <div class="blog-image">
                            <img src="../storages/blogs/<?php echo $row['image']; ?>" class="img-fluid">
                        </div>
                        <div class="blog-content">
                            <div class="blog-category">Blog</div>
                            <h3 class="blog-title"><?php echo $row['title']; ?></h3>
                            <p class="blog-excerpt">
                                <?php echo substr(strip_tags($row['content']), 0, 100) . "..."; ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="row mt-5">
            <div class="col-12 text-center">
                <a href="./sections/blog/blog_list.php" class="btn btn-purple btn-lg rounded-pill px-5 py-3 fw-semibold view-all-btn"">
                    Lihat Semua Blog <i class=" fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>

    </div>
</section>

<!-- STYLE -->
<style>
    .blog-section {
        margin-top: 100px;
        padding: 80px 20px;
        background: #fff;
    }

    .blog-card {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        display: flex;
        flex-direction: column;
    }

    .blog-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .blog-image {
        position: relative;
        overflow: hidden;
    }

    .blog-image img {
        width: 100%;
        aspect-ratio: 1 / 1;
        /* bikin persegi */
        object-fit: cover;
        /* crop biar rapi */
        transition: transform 0.5s ease;
    }

    .blog-card:hover .blog-image img {
        transform: scale(1.05);
    }

    .blog-date {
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

    .blog-content {
        padding: 25px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .blog-category {
        font-size: 13px;
        color: #3498db;
        font-weight: 600;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .blog-title {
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

    .blog-excerpt {
        font-size: 15px;
        color: #555;
        margin-bottom: 20px;
        line-height: 1.6;
        flex-grow: 1;
    }

    .blog-read-more {
        color: #2c3e50;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .blog-read-more:hover {
        color: #3498db;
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
        .blog-section {
            padding: 60px 15px;
        }

        .blog-content {
            padding: 20px;
        }
    }
</style>