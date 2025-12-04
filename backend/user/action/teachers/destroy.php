<?php
include '../../app.php';

$storages = '../../../../storages/teachers/';

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data dulu untuk hapus file
    $qSelect = "SELECT * FROM teachers WHERE id = '$id'";
    $resSelect = mysqli_query($connect, $qSelect);
    $teacher = mysqli_fetch_object($resSelect);

    if (!empty($teacher->teachers_photo) && file_exists($storages . $teacher->teachers_photo)) {
        unlink($storages . $teacher->teachers_photo);
    }

    // Hapus data dari database
    $qDelete = "DELETE FROM teachers WHERE id = '$id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    if ($result) {
        echo "<script>alert('Data Berhasil dihapus');window.location.href='../../pages/teachers/index.php';</script>";
    } else {
        echo "<script>alert('Data Gagal Dihapus');window.location.href='../../pages/teachers/index.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan');window.location.href='../../pages/teachers/index.php';</script>";
}
