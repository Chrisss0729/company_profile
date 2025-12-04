<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['user_role'] !== 'admin') {
    $_SESSION['error'] = "Anda tidak memiliki akses ke halaman ini!";
    header("Location: ../auth/login.php");
    exit();
}

include "../../../config/koneksi.php";

// Query untuk mengambil log aktivitas
$qLog = "SELECT * FROM activity_logs ORDER BY created_at DESC";
$result = mysqli_query($connect, $qLog) or die(mysqli_error($connect));
?>

<?php include '../../partials/header.php'; ?>
<?php $page = 'log'; ?>
<?php include '../../partials/sidebar.php'; ?>

<style>
    .table-log {
        font-size: 14px;
    }

    .badge-admin {
        background-color: #dc3545;
    }

    .badge-user {
        background-color: #28a745;
    }
</style>

<div class="container-fluid page-body-wrapper">
    <div id="main" class="p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>📝 Log Aktivitas Sistem</h4>
            <button onclick="window.location.reload()" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-log">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>User</th>
                                <th>Role</th>
                                <th>Aksi</th>
                                <th>Deskripsi</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($log = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= date('d M Y H:i:s', strtotime($log['created_at'])) ?></td>
                                    <td>
                                        <span class="fw-bold"><?= htmlspecialchars($log['username']) ?></span>
                                        <br>
                                        <small class="text-muted">ID: <?= $log['user_id'] ?></small>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?= $log['role'] ?>">
                                            <?= strtoupper($log['role']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-primary"><?= htmlspecialchars($log['action']) ?></span>
                                        <?php if ($log['table_name']): ?>
                                            <br>
                                            <small class="text-muted">Tabel: <?= $log['table_name'] ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($log['description']) ?></td>
                                    <td>
                                        <code><?= $log['ip_address'] ?></code>
                                        <br>
                                        <small class="text-muted"><?= substr($log['user_agent'], 0, 50) ?>...</small>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../partials/footer.php'; ?>
<?php include '../../partials/script.php'; ?>