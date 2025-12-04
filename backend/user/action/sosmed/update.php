<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $icon = escapeString($_POST['icon']);
    $link_url = escapeString($_POST['link_url']);

    $qUpdate = "UPDATE social_media SET icon = '$icon', link_url='$link_url' WHERE id ='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
           <script>
            alert('Data Berhasil di Ubah');
            window.location.href='../../pages/sosmed/index.php'; 
            </script>";
    } else {
        echo "
            <script>
            alert('Data Gagal di Ubah');
            window.location.href='../../pages/sosmed/edit.php'; 
            </script>";
    }
}
