<?php
include "../config/koneksi.php"; // koneksi DB

// query ambil data testimonial
$qTestimonials = "SELECT * FROM testimonials ORDER BY id DESC";
$resultTestimonials = mysqli_query($connect, $qTestimonials) or die(mysqli_error($connect));
?>

<section id="testimonials" class="section-after-navbar">
    <div class="container-fluid testimonials-container">
        <div class="row text-center">
            <h1 class="display-3 fw-bold text-capitalize">Testimonials</h1>
            <div class="heading-line mb-4"></div>
            <p class="lead mb-5">Apa kata mereka tentang sekolah kami</p>
        </div>

        <div class="row justify-content-center">
            <?php while ($testimonial = mysqli_fetch_assoc($resultTestimonials)): ?>
                <?php
                // path gambar (fallback kalau kosong)
                $imagePath = !empty($testimonial['image'])
                    ? "../storages/testimonials/" . $testimonial['image']
                    : "assets/no-avatar.png";
                ?>
                <div class="col-lg-5 col-md-10 mb-4">
                    <div class="testimonial-card">
                        <div class="testimonial-avatar">
                            <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($testimonial['name']) ?>" class="rounded-circle img-fluid">
                        </div>
                        <div class="testimonial-content">
                            <p class="testimonial-text">
                                “<?= htmlspecialchars($testimonial['message']) ?>”
                            </p>
                            <div class="testimonial-meta">
                                <h3 class="testimonial-name"><?= $testimonial['name'] ?></h3>
                                <p class="testimonial-role"><?= $testimonial['status'] ?></p>
                            </div>
                            <div class="testimonial-rating">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>



<style>
    .testimonials-container {
        padding: 80px 20px;
        background: #fff;
    }

    .heading-line {
        width: 80px;
        height: 4px;
        background: #2c3e50;
        margin: 0 auto;
    }

    .testimonial-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        transition: all 0.4s ease;
        padding: 25px;
        text-align: center;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .testimonial-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .testimonial-avatar img {
        width: 90px;
        height: 90px;
        object-fit: cover;
        border: 4px solid #3498db;
        margin-bottom: 15px;
    }

    .testimonial-text {
        font-size: 16px;
        color: #555;
        font-style: italic;
        margin-bottom: 20px;
    }

    .testimonial-meta {
        margin-bottom: 15px;
    }

    .testimonial-name {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        color: #2c3e50;
    }

    .testimonial-role {
        font-size: 14px;
        color: #777;
    }

    .testimonial-rating {
        color: #f39c12;
        font-size: 16px;
    }

    @media (max-width: 768px) {
        .testimonials-container {
            padding: 60px 15px;
        }

        .testimonial-card {
            padding: 20px;
        }
    }
</style>