<?php
// Fungsi untuk mencatat aktivitas (dengan parameter koneksi)
function logActivity($connect, $action, $description = '', $table_name = null, $record_id = null)
{
    // Pastikan koneksi valid
    if (!$connect) {
        error_log("Koneksi database tidak valid dalam logActivity");
        return false;
    }

    // Pastikan session sudah started
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // Data user dari session
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
    $username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Unknown';
    $role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'guest';

    // Data client
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

    // Escape string untuk keamanan
    $action = mysqli_real_escape_string($connect, $action);
    $description = mysqli_real_escape_string($connect, $description);
    $table_name = $table_name ? mysqli_real_escape_string($connect, $table_name) : null;
    $username = mysqli_real_escape_string($connect, $username);
    $user_agent = mysqli_real_escape_string($connect, $user_agent);

    // Query insert log
    $query = "INSERT INTO activity_logs 
              (user_id, username, role, action, description, table_name, record_id, ip_address, user_agent) 
              VALUES 
              ('$user_id', '$username', '$role', '$action', '$description', " .
        ($table_name ? "'$table_name'" : "NULL") . ", " .
        ($record_id ? "'$record_id'" : "NULL") . ", 
              '$ip_address', '$user_agent')";

    $result = mysqli_query($connect, $query);

    if (!$result) {
        error_log("Error logActivity: " . mysqli_error($connect));
        return false;
    }

    return true;
}
