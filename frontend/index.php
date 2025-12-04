<?php
// Header
include './partials/header.php';
?>

<body class="index-page">

    <!-- Navbar -->
    <?php include './partials/navbar.php'; ?>

    <main class="main">
        <!-- Home Section -->
        <?php include './sections/home.php'; ?>

        <!-- about Section -->
        <?php include './sections/about.php'; ?>

        <!-- visi misi Section -->
        <?php include './sections/visi_misi.php'; ?>

        <!-- headmasters Section -->
        <?php include './sections/headmasters.php'; ?>

        <!-- teachers Section -->
        <?php include './sections/teachers/teachers.php';  ?>

        <!-- majors Section -->
        <?php include './sections/majors/majors.php';  ?>

        <!-- Blog Section -->
        <?php include './sections/blog/blog.php';  ?>

        <!-- achievements Section -->
        <?php include './sections/achievements/achievements.php';  ?>

        <!-- galleries Section -->
        <?php include './sections/galleries/galleries.php';  ?>

        <!-- announcements Section -->
        <?php include './sections/announcements/announcements.php';  ?>

        <!-- corporations Section -->
        <?php include './sections/corporations.php';  ?>

        <!-- testimonials Section -->
        <?php include './sections/testimonials.php';  ?>

        <!-- contact Section -->
        <?php include './sections/contact.php';  ?>
    </main>
    <!-- Script -->
    <?php include './partials/script.php';  ?>

    <!-- Navbar -->
    <?php include './partials/footer.php'; ?>
</body>

</html>