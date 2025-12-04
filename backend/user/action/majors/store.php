<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $majors_name = escapeString($_POST['majors_name']);
    $head = escapeString($_POST['head']);
    $majors_description = escapeString($_POST['majors_description']);
    $imageOld = $_FILES['majors_image']['tmp_name'];
    $imageNew = time() . ".png";

    $storages = "../../../../storages/majors/";

    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
        $qInsert = "INSERT INTO majors(majors_name, majors_image, majors_description, head) 
        VALUES('$majors_name', '$imageNew', '$majors_description', '$head')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
        <script>
            alert('Data berhasil ditambah');
            window.location.href = '../../pages/majors/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal ditambah');
            window.location.href = '../../pages/majors/create.php';
        </script>
        ";
    }
}
