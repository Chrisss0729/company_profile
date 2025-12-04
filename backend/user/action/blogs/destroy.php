<?php
include '../../app.php';

$storages = '../../../../storages/blogs/';

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data dulu untuk hapus file
    $qSelect = "SELECT * FROM blogs WHERE id = '$id'";
    $resSelect = mysqli_query($connect, $qSelect);
    $blog = mysqli_fetch_object($resSelect);

    if (!empty($blog->image) && file_exists($storages . $blog->image)) {
        unlink($storages . $blog->image);
    }

    // Hapus data dari database
    $qDelete = "DELETE FROM blogs WHERE id = '$id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    if ($result) {
        echo "<script>alert('Data Berhasil dihapus');window.location.href='../../pages/blogs/index.php';</script>";
    } else {
        echo "<script>alert('Data Gagal Dihapus');window.location.href='../../pages/blogs/index.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan');window.location.href='../../pages/blogs/index.php';</script>";
}
