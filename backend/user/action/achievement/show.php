<?php
include '../../app.php';

// Pastikan ID ada di URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>
        alert('ID tidak valid');
        window.location.href='../../pages/achievement/index.php';
    </script>";
    exit;
}

$id = (int) $_GET['id'];

// Query ambil data
$qSelect = "SELECT * FROM achievements WHERE id = $id";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$data = mysqli_fetch_object($result);

if (!$data) {
    echo "<script>
        alert('Data tidak ditemukan');
        window.location.href='../../pages/achievement/index.php';
    </script>";
    exit;
}
