<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $headmaster_name = escapeString($_POST['headmaster_name']);
    $headmaster_description = escapeString($_POST['headmaster_description']);

    $imageNew = $headmaster->headmaster_photo;
    $storages = "../../../../storages/headmasters/";

    if (!empty($_FILES['headmaster_photo']['tmp_name'])) {
        $imageOld = $_FILES['headmaster_photo']['tmp_name'];
        $imageNew = time() . '.png';

        if (!empty($headmaster->headmaster_photo) && file_exists($storages . $headmaster->headmaster_photo)) {
            unlink($storages . $headmaster->headmaster_photo);
        }

        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE headmasters SET headmaster_name = '$headmaster_name', headmaster_photo='$imageNew', 
    headmaster_description='$headmaster_description' WHERE id ='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
           <script>
            alert('Data Berhasil di Ubah');
            window.location.href='../../pages/headmasters/index.php'; 
            </script>";
    } else {
        echo "
            <script>
            alert('Data Gagal di Ubah');
            window.location.href='../../pages/headmasters/edit.php'; 
            </script>";
    }
}
