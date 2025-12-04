    <?php
    include "../config/koneksi.php";
    $qAbout = "SELECT * FROM abouts";
    $result = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
    $item = $result->fetch_object();
    ?>

    <body>

        <section id="home" class="intro-section">
            <div class="video-background">
                <iframe
                    src="https://www.youtube.com/embed/hO7fnnJycrY?autoplay=1&mute=1&loop=1&playlist=hO7fnnJycrY&controls=0&showinfo=0&modestbranding=1"
                    frameborder="0"
                    allow="autoplay; fullscreen"
                    allowfullscreen>
                </iframe>
            </div>
            <div class="container">
                <div class="row align-items-center text-white">
                    <!-- START THE CONTENT FOR THE INTRO  -->
                    <div class="col-md-6 intros text-start">
                        <h1 class="display-2">
                            <span class="display-2--intro bordered-title"><?= $item->school_name ?></span>
                            <span class="display-2--description lh-base shadow-text">
                                <?= $item->school_description ?>
                            </span>
                        </h1>
                        <a href="#contact">
                            <button type="button" class="rounded-pill btn-rounded">Kirim Pesan
                                <span><i class="fas fa-arrow-right"></i></span>
                            </button>
                        </a>
                    </div>
                </div>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            </svg>
        </section>


        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
        <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
        <script>
            const lightbox = GLightbox({
                selector: '.glightbox'
            });
        </script>

    </body>

    <style>
        .intro-section {
            position: relative;
            background: url('../storages/about/<?= $item->school_banner ?>') no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
            color: white;
            z-index: 1;
            /* pastikan konten di atas overlay */
        }

        .intro-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            /* ubah angka 0.5 sesuai gelap/terang overlay */
            z-index: -1;
            /* biar overlay di bawah teks */
        }

        .video-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }

        .video-background iframe {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 120%;
            /* lebih lebar biar nutup layar */
            height: 120%;
            /* lebih tinggi biar nutup layar */
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .bordered-title {
            color: #fff;
            -webkit-text-stroke: 1.5px black;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.6);
        }

        .shadow-text {
            color: #fff;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.7);
        }
    </style>