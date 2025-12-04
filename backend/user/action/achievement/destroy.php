<?php
include '../../app.php';

$storages = '../../../../storages/achievement/';

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data dulu untuk hapus file
    $qSelect = "SELECT * FROM achievements WHERE id = '$id'";
    $resSelect = mysqli_query($connect, $qSelect);
    $data = mysqli_fetch_object($resSelect);

    if (!empty($data->image) && file_exists($storages . $data->image)) {
        unlink($storages . $data->image);
    }

    // Hapus data dari database
    $qDelete = "DELETE FROM achievements WHERE id = '$id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    if ($result) {
        echo "<script>alert('Data Berhasil dihapus');window.location.href='../../pages/achievement/index.php';</script>";
    } else {
        echo "<script>alert('Data Gagal Dihapus');window.location.href='../../pages/achievement/index.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan');window.location.href='../../pages/achievement/index.php';</script>";
}
