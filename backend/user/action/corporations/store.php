<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $title = escapeString($_POST['title']);
    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew = time() . ".png";

    $storages = "../../../../storages/corporations/";

    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
        $qInsert = "INSERT INTO corporations(title, image) VALUES('$title', '$imageNew')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
        <script>
            alert('Data berhasil ditambah');
            window.location.href = '../../pages/corporations/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal ditambah');
            window.location.href = '../../pages/corporations/create.php';
        </script>
        ";
    }
}
