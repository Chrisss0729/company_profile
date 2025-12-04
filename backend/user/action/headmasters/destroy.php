<?php
include '../../app.php';

$storages = '../../../../storages/headmasters/';

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data dulu untuk hapus file
    $qSelect = "SELECT * FROM headmasters WHERE id = '$id'";
    $resSelect = mysqli_query($connect, $qSelect);
    $headmaster = mysqli_fetch_object($resSelect);

    if (!empty($headmaster->headmaster_photo) && file_exists($storages . $headmaster->headmaster_photo)) {
        unlink($storages . $headmaster->headmaster_photo);
    }

    // Hapus data dari database
    $qDelete = "DELETE FROM headmasters WHERE id = '$id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    if ($result) {
        echo "<script>alert('Data Berhasil dihapus');window.location.href='../../pages/headmasters/index.php';</script>";
    } else {
        echo "<script>alert('Data Gagal Dihapus');window.location.href='../../pages/headmasters/index.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan');window.location.href='../../pages/headmasters/index.php';</script>";
}
