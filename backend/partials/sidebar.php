<aside
    class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3"
    id="sidenav-main">
    <div class="sidenav-header">
        <i
            class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
            aria-hidden="true"
            id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="#">
            <img
                src="../../templates-admin/assets/img/logo-ct.png"
                class="navbar-brand-img h-100"
                alt="main_logo" />
            <span class="ms-1 font-weight-bold">SMK Negeri 1 Sanden</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0" />
    <div
        class="collapse navbar-collapse w-auto max-height-vh-100 h-100"
        id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <h6 class="text-center">Menu Navigasi</h6>
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link <?= ($page == 'dashboard') ? 'active' : '' ?>"
                    href="../../pages/dashboard/index.php">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-home text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>

            <!-- Dropdown Info Sekolah -->
            <li class="nav-item">
                <a class="nav-link <?= ($page == 'about' || $page == 'visi_misi' || $page == 'headmasters') ? 'active' : '' ?>"
                    data-bs-toggle="collapse"
                    href="#infoSekolah"
                    role="button"
                    aria-expanded="false"
                    aria-controls="infoSekolah">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-info-circle text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Info Sekolah</span>
                </a>
                <div class="collapse <?= ($page == 'about' || $page == 'visi_misi' || $page == 'headmasters') ? 'show' : '' ?>"
                    id="infoSekolah">
                    <ul class="nav">
                        <li class="nav-item">
                            <a class="nav-link <?= ($page == 'about') ? 'active' : '' ?>" href="../../pages/about/index.php">
                                <i class="fas fa-building submenu-icon"></i>
                                <span class="sidenav-normal"> Tentang Sekolah </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page == 'visi_misi') ? 'active' : '' ?>" href="../../pages/visi_misi/index.php">
                                <i class="fas fa-bullseye submenu-icon"></i>
                                <span class="sidenav-normal"> Visi & Misi </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page == 'headmasters') ? 'active' : '' ?>" href="../../pages/headmasters/index.php">
                                <i class="fas fa-user-tie submenu-icon"></i>
                                <span class="sidenav-normal"> Kepala Sekolah </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Profil Sekolah -->
            <li class="nav-item">
                <a class="nav-link <?= ($page == 'teachers' || $page == 'majors') ? 'active' : '' ?>"
                    data-bs-toggle="collapse"
                    href="#profilSekolah"
                    role="button"
                    aria-expanded="false"
                    aria-controls="profilSekolah">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-school text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Profil Sekolah</span>
                </a>
                <div class="collapse <?= ($page == 'teachers' || $page == 'majors') ? 'show' : '' ?>"
                    id="profilSekolah">
                    <ul class="nav">
                        <li class="nav-item">
                            <a class="nav-link <?= ($page == 'teachers') ? 'active' : '' ?>" href="../../pages/teachers/index.php">
                                <i class="fas fa-chalkboard-teacher submenu-icon"></i>
                                <span class="sidenav-normal"> Guru </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= ($page == 'majors') ? 'active' : '' ?>" href="../../pages/majors/index.php">
                                <i class="fas fa-project-diagram submenu-icon"></i>
                                <span class="sidenav-normal"> Jurusan </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- blog -->
            <li class="nav-item">
                <a class="nav-link <?= ($page == 'blogs') ? 'active' : '' ?>" href="../../pages/blogs/index.php">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-newspaper text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Berita</span>
                </a>
            </li>

            <!-- Prestasi -->
            <li class="nav-item">
                <a class="nav-link <?= ($page == 'achievements') ? 'active' : '' ?>" href="../../pages/achievement/index.php">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-trophy text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Prestasi</span>
                </a>
            </li>

            <!-- Galeri -->
            <li class="nav-item">
                <a class="nav-link <?= ($page == 'galleries') ? 'active' : '' ?>" href="../../pages/galleries/index.php">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-images text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Galeri</span>
                </a>
            </li>

            <!-- Pengumuman -->
            <li class="nav-item">
                <a class="nav-link <?= ($page == 'announcements') ? 'active' : '' ?>" href="../../pages/announcements/index.php">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-bullhorn text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Pengumuman</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($page == 'corporations') ? 'active' : '' ?>" href="../../pages/corporations/index.php">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-handshake text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Kerja Sama</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($page == 'sosmed') ? 'active' : '' ?>" href="../../pages/sosmed/index.php">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-hashtag text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Sosial Media</span>
                </a>
            </li>

            <!-- Testimoni -->
            <li class="nav-item">
                <a class="nav-link <?= ($page == 'testimonials') ? 'active' : '' ?>" href="../../pages/testimonials/index.php">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-comment-dots text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Testimoni</span>
                </a>
            </li>

            <!-- Kontak -->
            <li class="nav-item">
                <a class="nav-link <?= ($page == 'contact') ? 'active' : '' ?>" href="../../pages/contacts/index.php">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-envelope text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1">Kontak</span>
                </a>
            </li>

        </ul>
        <br>
        <ul class="navbar-nav">
            <h6 class="text-center">Akun</h6>
            <li class="nav-item">
                <a class="nav-link <?= ($page == 'user') ? 'active' : '' ?>" href="../../pages/user/index.php">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-user text-dark"></i>
                    </div>
                    <span class="nav-link-text ms-1 text-dark">Pengguna</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../../action/auth/logout.php">
                    <div
                        class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-sign-out-alt text-danger"></i>
                    </div>
                    <span class="nav-link-text ms-1 text-danger">Logout</span>
                </a>
            </li>
        </ul>
    </div>
</aside>

<style>
    /* Hilangkan bullet di semua submenu */
    .sidenav .nav .nav {
        list-style: none;
        padding-left: 0;
        margin-left: 0;
    }

    /* Styling icon submenu */
    .submenu-icon {
        font-size: 14px;
        margin-right: 8px;
        color: #6c757d;
    }

    .nav .nav-link.active .submenu-icon {
        color: #000;
    }

    /* Default link */
    .sidenav .nav-link {
        color: #fff;
        border-radius: 0.5rem;
        margin: 2px 8px;
        padding: 8px 12px;
        transition: all 0.2s ease-in-out;
    }

    /* Hover effect */
    .sidenav .nav-link:hover {
        background-color: #f0f2f5;
        color: #111;
    }

    /* Menu utama aktif dengan animasi gradient */
    .sidenav .nav-link.active {
        background: linear-gradient(270deg, #9979d4ff, #9979d4ff);
        background-size: 800% 800%;
        color: #000 !important;
        font-weight: 600;
        box-shadow: 0 4px 6px rgba(50, 50, 93, 0.1);
        position: relative;
        overflow: hidden;
    }

    /* Paksa hapus semua background gradient pada icon aktif */
    .sidenav .nav-link.active .icon.icon-shape[class*="bg-gradient"] {
        background: #ffffff !important;
    }

    /* Paksa icon di dalam tetap hitam */
    .sidenav .nav-link.active .icon.icon-shape[class*="bg-gradient"] i {
        color: #000000 !important;
    }


    /* Submenu aktif (dropdown) */
    .sidenav .nav .nav-link.active {
        background: transparent !important;
        color: #000 !important;
        font-weight: 600;

    }

    .sidenav .nav .nav-link.active i {
        color: #000 !important;
    }

    .submenu-icon {
        font-size: 14px;
        margin-right: 8px;
        color: #6c757d;
        /* abu default */
    }

    .nav .nav-link.active .submenu-icon {
        color: #000;
        /* jadi hitam kalau aktif */
    }

    /* Hilangkan bullet / dot pseudo-element */
    .sidenav .nav .nav-link::before {
        content: none !important;
    }
</style>