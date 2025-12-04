<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $school_name = escapeString($_POST['school_name']);
    $school_phone = escapeString($_POST['school_phone']);
    $school_email = escapeString($_POST['school_email']);
    $school_tagline = escapeString($_POST['school_tagline']);
    $school_description = escapeString($_POST['school_description']);
    $since = escapeString($_POST['since']);
    $alamat = escapeString($_POST['alamat']);
    $imageOld = $_FILES['school_logo']['tmp_name'];
    $imageNew = time() . ".png";

    $bannerOld = $_FILES['school_banner']['tmp_name'];
    $bannerNew = "banner_" . time() . ".png";

    $storages = "../../../storages/about/";

    if (move_uploaded_file($imageOld, $storages . $imageNew) && move_uploaded_file($bannerOld, $storages . $bannerNew)) {
        $qInsert = "INSERT INTO abouts(school_name, school_phone, school_email, school_logo, school_banner, school_tagline, school_description, since, alamat) 
        VALUES('$school_name', '$school_phone', '$school_email', '$imageNew', '$bannerNew', '$school_tagline', '$school_description', '$since', '$alamat')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo "
        <script>
            alert('Data berhasil ditambah');
            window.location.href = '../../pages/about/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal ditambah');
            window.location.href = '../../pages/about/create.php';
        </script>
        ";
    }
}
