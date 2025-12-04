<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $announcements_title = escapeString($_POST['announcements_title']);
    $announcements_description = escapeString($_POST['announcements_description']);

    $imageOld = $_FILES['announcements_image']['tmp_name'];
    $imageNew = time() . ".png";

    $storages = "../../../../storages/announcements/";

    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
        $qInsert = "INSERT INTO announcements(announcements_title, announcements_image, announcements_description) 
        VALUES('$announcements_title', '$imageNew', '$announcements_description')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
        <script>
            alert('Data berhasil ditambah');
            window.location.href = '../../pages/announcements/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal ditambah');
            window.location.href = '../../pages/announcements/create.php';
        </script>
        ";
    }
}
