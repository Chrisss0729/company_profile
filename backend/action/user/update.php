<?php
include '../../app.php';
include './show.php';

if (isset($_POST['tombol'])) {
    $username = escapeString($_POST['username']);
    $email = escapeString($_POST['email']);
    $role = escapeString($_POST['role']);

    // Jika password diisi, update password
    if (!empty($_POST['password'])) {
        $password = escapeString(password_hash($_POST['password'], PASSWORD_DEFAULT));
        $qUpdate = "UPDATE users SET username = '$username', email = '$email', password = '$password', role = '$role' WHERE id ='$id'";
    } else {
        $qUpdate = "UPDATE users SET username = '$username', email = '$email', role = '$role' WHERE id ='$id'";
    }

    $result = mysqli_query($connect, $qUpdate) or die(mysqli_error($connect));
    if ($result) {
        echo "
           <script>
            alert('Data Berhasil di Ubah');
            window.location.href='../../pages/user/index.php'; 
            </script>";
    } else {
        echo "
            <script>
            alert('Data Gagal di Ubah');
            window.location.href='../../pages/user/edit.php'; 
            </script>";
    }
}
