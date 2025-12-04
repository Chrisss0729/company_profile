<?php
include '../../app.php';

// Pastikan ID ada di URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>
        alert('ID tidak valid');
        window.location.href='../../pages/announcements/index.php';
    </script>";
    exit;
}

$id = (int) $_GET['id'];

// Query ambil data
$qSelect = "SELECT * FROM announcements WHERE id = $id";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$announcement = mysqli_fetch_object($result);

if (!$announcement) {
    echo "<script>
        alert('Data tidak ditemukan');
        window.location.href='../../pages/announcements/index.php';
    </script>";
    exit;
}
