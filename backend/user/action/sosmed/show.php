<?php
include '../../app.php';

// Pastikan ID ada di URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>
        alert('ID tidak valid');
        window.location.href='../../pages/sosmed/index.php';
    </script>";
    exit;
}

$id = (int) $_GET['id'];

// Query ambil data
$qSelect = "SELECT * FROM social_media WHERE id = $id";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$sosmed = mysqli_fetch_object($result);

if (!$sosmed) {
    echo "<script>
        alert('Data tidak ditemukan');
        window.location.href='../../pages/sosmed/index.php';
    </script>";
    exit;
}
