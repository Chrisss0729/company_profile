<?php
include '../../app.php';

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus data dari database
    $qDelete = "DELETE FROM contacts WHERE id = '$id'";
    $result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

    if ($result) {
        echo "<script>alert('Data Kontak Berhasil dihapus');window.location.href='../../pages/contacts/index.php';</script>";
    } else {
        echo "<script>alert('Data Kontak Gagal Dihapus');window.location.href='../../pages/contacts/index.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan');window.location.href='../../pages/contacts/index.php';</script>";
}
