<?php
include '../../app.php';

$storages = '../../../../storages/testimonials/';

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data dulu untuk hapus file
    $qSelect = "SELECT * FROM testimonials WHERE id = '$id'";
    $resSelect = mysqli_query($connect, $qSelect);
    $testimonial = mysqli_fetch_object($resSelect);

    if (!empty($testimonial->image) && file_exists($storages . $testimonial->image)) {
        unlink($storages . $testimonial->image);
    }

    // Hapus data dari database
    $qDelete = "DELETE FROM testimonials WHERE id = '$id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    if ($result) {
        echo "<script>alert('Data Berhasil dihapus');window.location.href='../../pages/testimonials/index.php';</script>";
    } else {
        echo "<script>alert('Data Gagal Dihapus');window.location.href='../../pages/testimonials/index.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan');window.location.href='../../pages/testimonials/index.php';</script>";
}
