<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $icon = escapeString($_POST['icon']);
    $link_url = escapeString($_POST['link_url']);

    $qInsert = "INSERT INTO social_media(icon, link_url) VALUES('$icon', '$link_url')";

    mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
    echo "
    <script>
        alert('Data berhasil ditambah');
        window.location.href = '../../pages/sosmed/index.php';
    </script>
    ";
}
