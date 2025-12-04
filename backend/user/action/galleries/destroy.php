<?php
include '../../app.php';

$storages = '../../../../storages/galleries/';

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data dulu untuk hapus file
    $qSelect = "SELECT * FROM galleries WHERE id = '$id'";
    $resSelect = mysqli_query($connect, $qSelect);
    $gallery = mysqli_fetch_object($resSelect);

    if (!empty($gallery->image) && file_exists($storages . $gallery->image)) {
        unlink($storages . $gallery->image);
    }

    // Hapus data dari database
    $qDelete = "DELETE FROM galleries WHERE id = '$id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    if ($result) {
        echo "<script>alert('Data Berhasil dihapus');window.location.href='../../pages/galleries/index.php';</script>";
    } else {
        echo "<script>alert('Data Gagal Dihapus');window.location.href='../../pages/galleries/index.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan');window.location.href='../../pages/galleries/index.php';</script>";
}
