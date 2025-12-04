<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $title = escapeString($_POST['title']);
    $content = escapeString($_POST['content']);

    $imageNew = $blog->image;
    $storages = "../../../../storages/blogs/";

    if (!empty($_FILES['image']['tmp_name'])) {
        $imageOld = $_FILES['image']['tmp_name'];
        $imageNew = time() . '.png';

        if (!empty($blog->image) && file_exists($storages . $blog->image)) {
            unlink($storages . $blog->image);
        }

        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    $qUpdate = "UPDATE blogs SET title = '$title', content = '$content', image = '$imageNew' WHERE id = '$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
           <script>
            alert('Data Berhasil di Ubah');
            window.location.href='../../pages/blogs/index.php'; 
            </script>";
    } else {
        echo "
            <script>
            alert('Data Gagal di Ubah');
            window.location.href='../../pages/blogs/edit.php'; 
            </script>";
    }
}
