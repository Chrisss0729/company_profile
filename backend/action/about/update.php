<?php
include '../../app.php';

include "../activity/log_activity.php"; // Include fungsi log
include './show.php';

if (isset($_POST['tombol'])) {
    $school_name = escapeString($_POST['school_name']);
    $school_phone = escapeString($_POST['school_phone']);
    $school_email = escapeString($_POST['school_email']);
    $school_tagline = escapeString($_POST['school_tagline']);
    $school_description = escapeString($_POST['school_description']);
    $since = escapeString($_POST['since']);
    $alamat = escapeString($_POST['alamat']);

    $imageNew = $about->school_logo;
    $bannerNew = $about->school_banner;
    $storages = "../../../storages/about/";

    if (!empty($_FILES['school_logo']['tmp_name'])) {
        $imageOld = $_FILES['school_logo']['tmp_name'];
        $imageNew = time() . '.png';

        if (!empty($about->school_logo) && file_exists($storages . $about->school_logo)) {
            unlink($storages . $about->school_logo);
        }

        move_uploaded_file($imageOld, $storages . $imageNew);
    }

    if (!empty($_FILES['school_banner']['tmp_name'])) {
        $bannerOld = $_FILES['school_banner']['tmp_name'];
        $bannerNew = "banner_" . time() . '.png';

        if (!empty($about->school_banner) && file_exists($storages . $about->school_banner)) {
            unlink($storages . $about->school_banner);
        }

        move_uploaded_file($bannerOld, $storages . $bannerNew);
    }

    $qUpdate = "UPDATE abouts SET school_name = '$school_name', school_phone = '$school_phone', school_email = '$school_email', school_logo='$imageNew', 
    school_banner='$bannerNew', school_tagline='$school_tagline', school_description= '$school_description', 
    since='$since', alamat='$alamat' WHERE id ='$id'";

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
           <script>
            alert('Data Berhasil di Ubah');
            window.location.href='../../pages/about/index.php'; 
            </script>";
    } else {
        echo "
            <script>
            alert('Data Gagal di Ubah');
            window.location.href='../../pages/about/edit.php'; 
            </script>";
    }
}
