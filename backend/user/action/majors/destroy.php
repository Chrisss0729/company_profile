<?php
include '../../app.php';

$storages = '../../../../storages/majors/';

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data dulu untuk hapus file
    $qSelect = "SELECT * FROM majors WHERE id = '$id'";
    $resSelect = mysqli_query($connect, $qSelect);
    $majors = mysqli_fetch_object($resSelect);

    if (!empty($majors->majors_image) && file_exists($storages . $majors->majors_image)) {
        unlink($storages . $majors->majors_image);
    }

    // Hapus data dari database
    $qDelete = "DELETE FROM majors WHERE id = '$id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    if ($result) {
        echo "<script>alert('Data Berhasil dihapus');window.location.href='../../pages/majors/index.php';</script>";
    } else {
        echo "<script>alert('Data Gagal Dihapus');window.location.href='../../pages/majors/index.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan');window.location.href='../../pages/majors/index.php';</script>";
}
