<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $majors_name = escapeString($_POST['majors_name']);
    $head = escapeString($_POST['head']);
    $majors_description = escapeString($_POST['majors_description']);

    $imageNew = $majors->majors_image;
    $storages = "../../../../storages/majors/";

    if (!empty($_FILES['majors_image']['tmp_name'])) {
        $imageOld = $_FILES['majors_image']['tmp_name'];
        $imageNew = time() . '.png';

        if (!empty($majors->majors_image) && file_exists($storages . $majors->majors_image)) {
            unlink($storages . $majors->majors_image);
        }

        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE majors SET majors_name = '$majors_name', majors_image='$imageNew', 
    majors_description= '$majors_description', head='$head' WHERE id ='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
           <script>
            alert('Data Berhasil di Ubah');
            window.location.href='../../pages/majors/index.php'; 
            </script>";
    } else {
        echo "
            <script>
            alert('Data Gagal di Ubah');
            window.location.href='../../pages/majors/edit.php'; 
            </script>";
    }
}
