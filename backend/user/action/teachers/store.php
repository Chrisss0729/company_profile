<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $teachers_name = escapeString($_POST['teachers_name']);
    $teachers_major = escapeString($_POST['teachers_major']);
    $imageOld = $_FILES['teachers_photo']['tmp_name'];
    $imageNew = time() . ".png";

    $storages = "../../../../storages/teachers/";
    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
        $qInsert = "INSERT INTO teachers(teachers_name, teachers_photo, teachers_major) 
        VALUES('$teachers_name', '$imageNew', '$teachers_major')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
        <script>
            alert('Data berhasil ditambah');
            window.location.href = '../../pages/teachers/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal ditambah');
            window.location.href = '../../pages/teachers/create.php';
        </script>
        ";
    }
}
