    <!-- ///////////////////////////////////////////////////////////////////////////////////////////
                           START SECTION 9 - THE FOOTER  
///////////////////////////////////////////////////////////////////////////////////////////////-->
    <?php
    include "../config/koneksi.php";
    $qAbout = "SELECT * FROM abouts";
    $result = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
    $qSosmed = "SELECT * FROM social_media";
    $resultSosmed = mysqli_query($connect, $qSosmed) or die(mysqli_error($connect));
    $item = $result->fetch_object();
    ?>

    <footer class="footer">
        <section id="footer">
            <!-- START THE CONTENT FOR THE CAMPANY INFO -->
            <div class="container mt-5">
                <div class="row text-white justify-content-center mt-3 pb-3">
                    <div class="col-12 col-sm-6 col-lg-6 mx-auto">
                        <h5 class="text-capitalize fw-bold">Website SMKN 1 Sanden</h5>
                        <hr class="bg-white d-inline-block mb-4" style="width: 60px; height: 2px;">
                        <p class="lh-lg">
                            <?= $item->school_description ?>
                        </p>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-2 mb-4 mx-auto">
                        <h5 class="text-capitalize fw-bold">
                            Pintasan</h5>
                        <hr class="bg-white d-inline-block mb-4" style="width: 60px; height: 2px;">
                        <ul class="shortcuts-list">
                            <li><a href="#home">Home</a></li>
                            <li><a href="#about">About</a></li>
                            <li><a href="#kepala-sekolah">Headmasters</a></li>
                            <li><a href="#galleries">Galleries</a></li>
                        </ul>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-2 mb-4 mx-auto">
                        <h5 class="text-capitalize fw-bold">
                            Sosial Media</h5>
                        <hr class="bg-white d-inline-block mb-4" style="width: 60px; height: 2px;">
                        <ul class="list-inline campanyy-list">
                            <?php while ($sos = mysqli_fetch_object($resultSosmed)) : ?>
                                <a href="<?= $sos->link_url ?>" target="_blank">
                                    <i class="<?= $sos->icon ?>"></i>
                                </a>
                            <?php endwhile; ?>
                        </ul>

                    </div>
                </div>
            </div>

            <!-- START THE COPYRIGHT INFO  -->
            <div class="footer-bottom pt-5 pb-5">
                <div class="container">
                    <div class="row text-center text-white">
                        <div class="col-12">
                            <div class="footer-bottom__copyright">
                                &COPY; Copyright 2025 <a href="#home">Company Profile</a> | Created by <a href=#home target="#footer">Chriss</a><br><br>

                                Distributed by <a href="https://smkn1sanden.sch.id/index.php/routing/index" target="#footer">SMKN 1 Sanden</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </footer>

    <style>
        .campanyy-list {
            display: flex;
            justify-content: center;
            /* rata tengah */
            gap: 20px;
            /* jarak antar ikon */
            padding: 0;
            margin: 0;
        }

        .campanyy-list a i {
            font-size: 32px;
            /* ukuran ikon */
            color: #fff;
            transition: transform 0.3s, color 0.3s;
        }

        .campanyy-list a i:hover {
            transform: scale(1.2);
            color: #6b46c1
                /* warna saat hover */
        }

        .shortcuts-list {
            list-style: none;
            /* hilangin bullet */
            padding: 0;
            margin: 0;
        }

        .shortcuts-list li {
            margin-bottom: 10px;
            /* jarak antar item */
        }

        .shortcuts-list li a {
            color: #fff;
            /* warna teks */
            text-decoration: none;
            /* hilangin underline */
            transition: color 0.3s;
        }

        .shortcuts-list li a:hover {
            color: #6b46c1
                /* warna saat hover */
        }
    </style>