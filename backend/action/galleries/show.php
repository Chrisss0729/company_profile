<?php
include '../../app.php';

// Pastikan ID ada di URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>
        alert('ID tidak valid');
        window.location.href='../../pages/galleries/index.php';
    </script>";
    exit;
}

$id = (int) $_GET['id'];

// Query ambil data
$qSelect = "SELECT * FROM galleries WHERE id = $id";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$gallery = mysqli_fetch_object($result);

if (!$gallery) {
    echo "<script>
        alert('Data tidak ditemukan');
        window.location.href='../../pages/galleries/index.php';
    </script>";
    exit;
}
