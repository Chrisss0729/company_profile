<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pesan</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .get-started {
            padding: 5rem 0;
            background: linear-gradient(135deg, #f9fafb 50%);
            color: white;
        }

        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            padding: 2.5rem;
            margin-top: 2rem;
            color: #333;
        }

        .btn-primary {
            background: linear-gradient(135deg, #f9fafb 50%);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #2575fc;
            box-shadow: 0 0 0 0.25rem rgba(37, 117, 252, 0.25);
        }

        h1.display-3 {
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .display-3--title {
            color: #2575fc;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
    </style>
</head>

<body>
    <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////
              START SECTION 8 - GET STARTED  
/////////////////////////////////////////////////////////////////////////////////////////////////////////-->
    <section id="contact" class="get-started section-after-navbar">
        <div class="container">
            <div class="row text-center">
                <h1 class="display-3 fw-bold text-dark">Hubungi Kami</h1>
                <div class="heading-line"></div>
                <p class="lh-lg text-dark">
                    Kirim pesan kepada kami dan kami akan membalasnya secepat mungkin.
                </p>
            </div>

            <!-- START THE CTA CONTENT -->
            <div class="row text-white justify-content-center align-items-start">
                <!-- Google Maps -->
                <div class="col-12 col-lg-6 mb-4">
                    <div class="form-container shadow p-0 ratio ratio-1x1 mb-4"> <!-- Tambah mb-4 di sini -->
                        <div class="form w-100 pb-2 text-center">
                            <iframe
                                src="https://www.google.com/maps/@-7.9874864,110.2742686,18.4z?entry=ttu&g_ep=EgoyMDI1MDkwNy4wIKXMDSoASAFQAw%3D%3D"
                                width="100%"
                                height="100%"
                                style="border:0; border-radius:13px;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>
                </div>


                <!-- Formulir -->
                <div class="col-12 col-lg-6">
                    <div class="form-container shadow">
                        <div class="form w-100 pb-2 text-center">
                            <h4 class="display-3--title mb-4">Kirim Pesan</h4>
                            <form action="./../frontend/action/contact/create_contact.php" method="POST" class="row">
                                <div class="col-lg-6 col-md-6 mb-3">
                                    <input type="text" name="name" placeholder="Nama Lengkap" required class="shadow form-control form-control-lg">
                                </div>
                                <div class="col-lg-6 col-md-6 mb-3">
                                    <input type="email" name="email" placeholder="Alamat Email" required class="shadow form-control form-control-lg">
                                </div>
                                <div class="col-lg-6 col-md-6 mb-3">
                                    <input type="text" name="phone" placeholder="Nomor Telepon" class="shadow form-control form-control-lg">
                                </div>
                                <div class="col-lg-6 col-md-6 mb-3">
                                    <input type="text" name="subject" placeholder="Subjek Pesan" class="shadow form-control form-control-lg">
                                </div>
                                <div class="col-12 mb-4">
                                    <textarea name="message" placeholder="Tulis pesan Anda di sini..." rows="6" required class="shadow form-control form-control-lg"></textarea>
                                </div>
                                <div class="text-center d-grid mt-1">
                                    <button type="submit" name="tombol" class="btn btn-primary rounded-pill pt-3 pb-3">
                                        Kirim Pesan
                                        <i class="fas fa-paper-plane ms-2"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Bootstrap & Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>

</html>