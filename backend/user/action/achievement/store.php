<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $title = escapeString($_POST['title']);
    $description = escapeString($_POST['description']);
    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew = time() . ".png";

    $storages = "../../../../storages/achievement/";

    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
        $qInsert = "INSERT INTO achievements (title, image, description) 
        VALUES('$title', '$imageNew', '$description')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
        <script>
            alert('Data berhasil ditambah');
            window.location.href = '../../pages/achievement/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal ditambah');
            window.location.href = '../../pages/achievement/create.php';
        </script>
        ";
    }
}
