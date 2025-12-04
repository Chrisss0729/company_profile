<?php
include '../../app.php';

$storages = '../../../../storages/announcements/';

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data dulu untuk hapus file
    $qSelect = "SELECT * FROM announcements WHERE id = '$id'";
    $resSelect = mysqli_query($connect, $qSelect);
    $announcement = mysqli_fetch_object($resSelect);

    if (!empty($announcement->announcements_image) && file_exists($storages . $announcement->announcements_image)) {
        unlink($storages . $announcement->announcements_image);
    }

    // Hapus data dari database
    $qDelete = "DELETE FROM announcements WHERE id = '$id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    if ($result) {
        echo "<script>alert('Data Berhasil dihapus');window.location.href='../../pages/announcements/index.php';</script>";
    } else {
        echo "<script>alert('Data Gagal Dihapus');window.location.href='../../pages/announcements/index.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan');window.location.href='../../pages/announcements/index.php';</script>";
}
