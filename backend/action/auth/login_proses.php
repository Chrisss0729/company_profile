<?php
session_start();
include "../../app.php"; // Include koneksi database
include "../activity/log_activity.php"; // Include fungsi log

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = escapeString($_POST['email']);
    $password = escapeString($_POST['password']);

    // Ambil user berdasarkan email
    $qLogin = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($connect, $qLogin) or die(mysqli_error($connect));

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Verifikasi password dengan hash
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['user_role'] = $row['role'];
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];

            // Catat aktivitas login - PARAMETER PERTAMA ADALAH $connect
            logActivity($connect, 'LOGIN', 'User login ke sistem', 'users', $row['id']);

            // Redirect berdasarkan role
            if ($row['role'] == 'admin') {
                echo "
                <script>
                    alert('Login berhasil');
                    window.location.href='../../pages/dashboard/index.php';
                </script>";
            } else {
                echo "
                <script>
                    alert('Login berhasil');
                    window.location.href='../../user/pages/about/index.php';
                </script>";
            }
            exit();
        } else {
            // Catat percobaan login gagal
            logActivity($connect, 'LOGIN_FAILED', 'Password salah untuk email: ' . $email, 'users');

            $_SESSION['error'] = 'Password salah';
            header('Location: ../../pages/auth/login.php');
            exit();
        }
    } else {
        // Catat percobaan login dengan email tidak terdaftar
        logActivity($connect, 'LOGIN_FAILED', 'Email tidak ditemukan: ' . $email, 'users');

        $_SESSION['error'] = 'Email tidak ditemukan';
        header('Location: ../../pages/auth/login.php');
        exit();
    }
}
