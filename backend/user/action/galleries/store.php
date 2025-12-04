<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $title = escapeString($_POST['title']);
    $job = escapeString($_POST['job']);
    $category = escapeString($_POST['category']);
    $description = escapeString($_POST['description']);
    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew = time() . ".png";

    $storages = "../../../../storages/galleries/";

    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
        $qInsert = "INSERT INTO galleries(title, job, category, image, description) 
        VALUES('$title', '$job', '$category', '$imageNew', '$description')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
        <script>
            alert('Data berhasil ditambah');
            window.location.href = '../../pages/galleries/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal ditambah');
            window.location.href = '../../pages/galleries/create.php';
        </script>
        ";
    }
}
