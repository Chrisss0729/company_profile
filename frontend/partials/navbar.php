<!-- ////////////////////////////////////////////////////////////////////////////////////////
                               START SECTION 1 - THE NAVBAR SECTION  
    /////////////////////////////////////////////////////////////////////////////////////////////-->
<?php
include "../config/koneksi.php";
$qAbout = "SELECT * FROM abouts";
$result = mysqli_query($connect, $qAbout) or die(mysqli_error($connect));
$item = $result->fetch_object();
?>
<nav class="navbar navbar-expand-lg navbar-dark menu shadow fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index">
            <img src="../storages/about/<?= $item->school_logo ?>" alt="logo image" class="logo-navbar">
            SMKN 1 Sanden
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav">
                <!-- Menu Utama -->
                <li class="nav-item"><a class="nav-link active" href="#home">Beranda</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarSections" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Info Sekolah
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarSections">
                        <li><a class="dropdown-item" href="#about">Tentang</a></li>
                        <li><a class="dropdown-item" href="#visi-misi">Visi Misi</a></li>
                        <li><a class="dropdown-item" href="#kepala-sekolah">Kepala Sekolah</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarSections2" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Profile Sekolah
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarSections2">
                        <li><a class="dropdown-item" href="#teachers">Guru</a></li>
                        <li><a class="dropdown-item" href="#majors">Jurusan</a></li>
                    </ul>
                </li>

                <li class="nav-item"><a class="nav-link" href="#blog">Berita</a></li>
                <li class="nav-item"><a class="nav-link" href="#achievements">Prestasi</a></li>
                <li class="nav-item"><a class="nav-link" href="#galleries">Galeri</a></li>
                <li class="nav-item"><a class="nav-link" href="#announcements">Pengumuman</a></li>
                <li class="nav-item"><a class="nav-link" href="#testimonials">Testimoni</a></li>
                <!-- Menu Corporations yang Ditambahkan -->
                <li class="nav-item"><a class="nav-link" href="#corporations">Kerjasama</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

<style>
    /* Navbar dengan warna ungu solid */
    .navbar.menu {
        background: #6b46c1;
        /* Warna ungu solid */
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        z-index: 9999;
        padding: 12px 0;
        transition: all 0.3s ease;
    }

    /* Efek ketika di-scroll */
    .navbar.menu.scrolled {
        padding: 8px 0;
        background: #6b46c1;
        /* Warna ungu lebih gelap saat scroll */
    }

    /* Brand styling */
    .navbar-brand {
        font-weight: 700;
        font-size: 1.4rem;
        color: white !important;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .navbar-brand:hover {
        transform: scale(1.05);
    }

    .logo-navbar {
        width: 50px;
        height: 50px;
        object-fit: contain;
        margin-right: 12px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    /* Nav link styling */
    .navbar-nav .nav-link {
        color: white !important;
        font-weight: 500;
        padding: 10px 15px;
        margin: 0 5px;
        border-radius: 8px;
        transition: all 0.3s ease;
        text-align: center;
        white-space: nowrap;
        /* Mencegah text wrapping */
    }

    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link.active {
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-2px);
    }

    /* Dropdown menu styling - WARNA PUTIH */
    .dropdown-menu {
        background: #ffffff;
        /* Warna putih */
        border: none;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        padding: 8px;
        min-width: 200px;
        margin-top: 5px;
    }

    .dropdown-item {
        color: #2d3748 !important;
        /* Warna teks gelap */
        padding: 10px 15px;
        border-radius: 6px;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .dropdown-item:hover {
        background: #f7fafc;
        /* Warna abu-abu sangat muda */
        color: #6b46c1 !important;
        /* Warna ungu saat hover */
    }

    /* Dropdown toggle arrow styling */
    .dropdown-toggle::after {
        border-top-color: white;
        margin-left: 8px;
        transition: transform 0.3s ease;
    }

    .dropdown-toggle:hover::after {
        border-top-color: rgba(255, 255, 255, 0.8);
    }

    .show .dropdown-toggle::after {
        transform: rotate(-180deg);
    }

    /* Toggler button */
    .navbar-toggler {
        border: none;
        padding: 4px 8px;
    }

    .navbar-toggler:focus {
        box-shadow: none;
    }

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 255, 255, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    /* Responsive design */
    @media (max-width: 1200px) {
        .navbar-nav .nav-link {
            padding: 10px 12px;
            margin: 0 3px;
            font-size: 0.95rem;
        }

        .navbar-brand {
            font-size: 1.3rem;
        }
    }

    @media (max-width: 992px) {
        .logo-navbar {
            width: 40px;
            height: 40px;
        }

        .navbar-brand {
            font-size: 1.2rem;
        }

        .navbar-nav {
            text-align: center;
            padding: 10px 0;
        }

        .navbar-nav .nav-link {
            margin: 5px 0;
            padding: 12px 15px;
            white-space: normal;
            /* Izinkan wrapping di mobile */
        }

        .dropdown-menu {
            background: #ffffff;
            text-align: center;
            margin: 5px 0;
            border-radius: 8px;
        }

        .dropdown-item {
            color: #2d3748 !important;
        }

        .dropdown-item:hover {
            background: #f7fafc;
            color: #6b46c1 !important;
        }
    }

    @media (max-width: 768px) {
        .navbar-nav .nav-link {
            font-size: 0.9rem;
            padding: 10px 12px;
        }

        /* Perbaikan khusus untuk text "Kerjasama" di mobile */
        .navbar-nav .nav-link[href="#corporations"] {
            font-size: 0.88rem;
            padding: 10px 10px;
        }
    }

    @media (max-width: 576px) {
        .logo-navbar {
            width: 35px;
            height: 35px;
        }

        .navbar-brand {
            font-size: 1.1rem;
        }

        .container {
            padding: 0 15px;
        }

        .dropdown-menu {
            min-width: 180px;
        }

        .navbar-nav .nav-link {
            font-size: 0.85rem;
            padding: 8px 10px;
        }
    }

    /* Animasi subtle untuk hover effects */
    .nav-link,
    .dropdown-item {
        position: relative;
        overflow: hidden;
    }

    .nav-link::before,
    .dropdown-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .nav-link:hover::before,
    .dropdown-item:hover::before {
        left: 100%;
    }

    /* Animasi dropdown */
    .dropdown-menu {
        animation: dropdownFade 0.3s ease;
    }

    @keyframes dropdownFade {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
    // Efek scroll untuk navbar
    document.addEventListener('DOMContentLoaded', function() {
        const navbar = document.querySelector('.navbar.menu');

        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Tambahkan kelas show pada dropdown saat hover (untuk desktop)
        const dropdowns = document.querySelectorAll('.dropdown');

        dropdowns.forEach(dropdown => {
            dropdown.addEventListener('mouseenter', function() {
                if (window.innerWidth > 992) {
                    this.classList.add('show');
                    this.querySelector('.dropdown-toggle').setAttribute('aria-expanded', 'true');
                    this.querySelector('.dropdown-menu').classList.add('show');
                }
            });

            dropdown.addEventListener('mouseleave', function() {
                if (window.innerWidth > 992) {
                    this.classList.remove('show');
                    this.querySelector('.dropdown-toggle').setAttribute('aria-expanded', 'false');
                    this.querySelector('.dropdown-menu').classList.remove('show');
                }
            });
        });
    });
</script>