<?php
include '../../app.php';

$storages = '../../../../storages/corporations/';

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data dulu untuk hapus file
    $qSelect = "SELECT * FROM corporations WHERE id = '$id'";
    $resSelect = mysqli_query($connect, $qSelect);
    $corporation = mysqli_fetch_object($resSelect);

    if (!empty($corporation->image) && file_exists($storages . $corporation->image)) {
        unlink($storages . $corporation->image);
    }

    // Hapus data dari database
    $qDelete = "DELETE FROM corporations WHERE id = '$id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    if ($result) {
        echo "<script>alert('Data Berhasil dihapus');window.location.href='../../pages/corporations/index.php';</script>";
    } else {
        echo "<script>alert('Data Gagal Dihapus');window.location.href='../../pages/corporations/index.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan');window.location.href='../../pages/corporations/index.php';</script>";
}
