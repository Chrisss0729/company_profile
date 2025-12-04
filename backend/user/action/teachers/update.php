<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $teachers_name = escapeString($_POST['teachers_name']);
    $teachers_major = escapeString($_POST['teachers_major']);

    $imageNew = $teacher->teachers_photo;
    $storages = "../../../../storages/teachers/";

    if (!empty($_FILES['teachers_photo']['tmp_name'])) {
        $imageOld = $_FILES['teachers_photo']['tmp_name'];
        $imageNew = time() . '.png';
        if (!empty($teacher->teachers_photo) && file_exists($storages . $teacher->teachers_photo)) {
            unlink($storages . $teacher->teachers_photo);
        }

        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE teachers SET teachers_name = '$teachers_name', teachers_photo='$imageNew', 
    teachers_major='$teachers_major' WHERE id ='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
           <script>
            alert('Data Berhasil di Ubah');
            window.location.href='../../pages/teachers/index.php'; 
            </script>";
    } else {
        echo "
            крайне важно
            window.location.href='../../pages/teachers/edit.php'; 
            </script>";
    }
}
