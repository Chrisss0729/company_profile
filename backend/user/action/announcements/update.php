<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $announcements_title = escapeString($_POST['announcements_title']);
    $announcements_description = escapeString($_POST['announcements_description']);

    $imageNew = $announcement->announcements_image;
    $storages = "../../../../storages/announcements/";

    if (!empty($_FILES['announcements_image']['tmp_name'])) {
        $imageOld = $_FILES['announcements_image']['tmp_name'];
        $imageNew = time() . '.png';

        if (!empty($announcement->announcements_image) && file_exists($storages . $announcement->announcements_image)) {
            unlink($storages . $announcement->announcements_image);
        }

        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE announcements SET announcements_title = '$announcements_title', announcements_image='$imageNew', 
    announcements_description= '$announcements_description' WHERE id ='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
           <script>
            alert('Data Berhasil di Ubah');
            window.location.href='../../pages/announcements/index.php'; 
            </script>";
    } else {
        echo "
            <script>
            alert('Data Gagal di Ubah');
            window.location.href='../../pages/announcements/edit.php'; 
            </script>";
    }
}
