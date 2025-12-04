<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $username = escapeString($_POST['username']);
    $email = escapeString($_POST['email']);
    $password = escapeString(password_hash($_POST['password'], PASSWORD_DEFAULT));
    $role = escapeString($_POST['role']);

    $qInsert = "INSERT INTO users(username, email, password, role) 
    VALUES('$username', '$email', '$password', '$role')";

    if (mysqli_query($connect, $qInsert)) {
        echo "
        <script>
            alert('Data berhasil ditambah');
            window.location.href = '../../pages/user/index.php';
        </script>
        ";
    } else {
        echo "
        <script>
            alert('Data gagal ditambah');
            window.location.href = '../../pages/user/create.php';
        </script>
        ";
    }
}

// buatkan codingan file path role
// role admin ke ../../pages/dashboard/index.php
// role user ke ../../user/pages/dashboard.index.php
