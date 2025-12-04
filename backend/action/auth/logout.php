<?php
session_start();
include "../../../config/koneksi.php"; // Include koneksi database
include "../activity/log_activity.php"; // Include fungsi log

// Catat aktivitas logout sebelum session dihancurkan
if (isset($_SESSION['user_id'])) {
    logActivity($connect, 'LOGOUT', 'User logout dari sistem', 'users', $_SESSION['user_id']);
}

session_unset();
session_destroy();

echo "
<script>
    alert('Anda berhasil logout');
    window.location.href='../../pages/auth/login.php';
</script>";
exit();
