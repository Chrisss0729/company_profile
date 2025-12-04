<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    $_SESSION['error'] = "Anda harus login terlebih dahulu!";
    header("Location: ../../pages/auth/login.php");
    exit();
}

include "../../../config/koneksi.php";

$qContact = "SELECT * FROM contacts";
$result = mysqli_query($connect, $qContact) or die(mysqli_error($connect));

// ================= Statistik =================
$totalMajors = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as total FROM majors"))['total'];
$totalTeachers = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as total FROM teachers"))['total'];
$totalAchievements = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as total FROM achievements"))['total'];
$totalBlogs = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as total FROM blogs"))['total'];
$totalContacts = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as total FROM contacts"))['total'];
$totalUsers = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as total FROM users"))['total'];

// ================= Grafik Aktivitas Login =================
// Periksa apakah tabel activity_logs ada sebelum query
$checkActivityTable = mysqli_query($connect, "SHOW TABLES LIKE 'activity_logs'");
if (mysqli_num_rows($checkActivityTable) > 0) {
    $activityChart = mysqli_query($connect, "
        SELECT DATE(created_at) as tanggal, COUNT(*) as jumlah
        FROM activity_logs
        GROUP BY DATE(created_at)
        ORDER BY tanggal ASC
        LIMIT 10
    ");
    $labels = [];
    $dataLogs = [];
    while ($row = mysqli_fetch_assoc($activityChart)) {
        $labels[] = $row['tanggal'];
        $dataLogs[] = $row['jumlah'];
    }
} else {
    // Data dummy jika tabel tidak ada
    $labels = ['01 Jan', '02 Jan', '03 Jan', '04 Jan', '05 Jan'];
    $dataLogs = [5, 8, 3, 7, 6];
}

// ================= Grafik Jenis Kelamin Guru =================
// Cek apakah kolom gender ada di tabel teachers
$checkGenderColumn = mysqli_query($connect, "SHOW COLUMNS FROM teachers LIKE 'gender'");
if (mysqli_num_rows($checkGenderColumn) > 0) {
    // Jika ada kolom gender, ambil data real
    $genderQuery = mysqli_query($connect, "SELECT gender, COUNT(*) as jumlah FROM teachers GROUP BY gender");
    $roles = ["Laki-laki", "Perempuan"];
    $roleCount = [0, 0];

    while ($row = mysqli_fetch_assoc($genderQuery)) {
        if ($row['gender'] == 'L' || $row['gender'] == 'Laki-laki' || $row['gender'] == 'Male') {
            $roleCount[0] = $row['jumlah'];
        } else {
            $roleCount[1] = $row['jumlah'];
        }
    }
} else {
    // Jika tidak ada kolom gender, gunakan data dummy atau hitung semua sebagai "Laki-laki"
    $roles = ["Laki-laki", "Perempuan"];
    // Anggap 70% laki-laki, 30% perempuan dari total guru
    $totalTeachersCount = $totalTeachers;
    $maleCount = round($totalTeachersCount * 0.7);
    $femaleCount = $totalTeachersCount - $maleCount;
    $roleCount = [$maleCount, $femaleCount];
}

// ================= Grafik Kontak (pakai subject) =================
$contactData = mysqli_query($connect, "SELECT subject, COUNT(*) as jumlah FROM contacts GROUP BY subject");
$contactLabels = [];
$contactCount = [];
while ($row = mysqli_fetch_assoc($contactData)) {
    $contactLabels[] = $row['subject'];
    $contactCount[] = $row['jumlah'];
}

// ================= Log Aktivitas =================
// Periksa apakah tabel activity_logs ada
if (mysqli_num_rows($checkActivityTable) > 0) {
    $activity_logs = mysqli_query($connect, "SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 10");
} else {
    $activity_logs = false;
}
?>

<?php include '../../partials/header.php'; ?>
<?php $page = 'dashboard'; ?>
<?php include '../../partials/sidebar.php'; ?>

<div class="container-fluid page-body-wrapper">
    <div id="main" class="p-4" style="margin-left:260px; margin-top:70px;">
        <h2 class="mb-4">📊 Selamat Datang di dashboard Admin SMKN 1 Sanden</h2>

        <!-- Statistik Cards -->
        <div class="row">
            <div class="col-md-2 mb-3">
                <div class="card stat-card bg-primary text-white">
                    <div class="card-body"><i class="fas fa-book fa-2x"></i>
                        <h6>Jurusan</h6>
                        <h3><?= $totalMajors ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-3">
                <div class="card stat-card bg-success text-white">
                    <div class="card-body"><i class="fas fa-chalkboard-teacher fa-2x"></i>
                        <h6>Guru</h6>
                        <h3><?= $totalTeachers ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-3">
                <div class="card stat-card bg-info text-white">
                    <div class="card-body"><i class="fas fa-trophy fa-2x"></i>
                        <h6>Prestasi</h6>
                        <h3><?= $totalAchievements ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-3">
                <div class="card stat-card bg-warning text-white">
                    <div class="card-body"><i class="fas fa-blog fa-2x"></i>
                        <h6>Blog</h6>
                        <h3><?= $totalBlogs ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-3">
                <div class="card stat-card bg-danger text-white">
                    <div class="card-body"><i class="fas fa-envelope fa-2x"></i>
                        <h6>Kontak</h6>
                        <h3><?= $totalContacts ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 mb-3">
                <div class="card stat-card bg-dark text-white">
                    <div class="card-body"><i class="fas fa-users fa-2x"></i>
                        <h6>Pengguna</h6>
                        <h3><?= $totalUsers ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Aktivitas Login</h5>
                        <canvas id="activityChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Distribusi Guru</h5>
                        <canvas id="genderChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart Kontak -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Kontak Berdasarkan Subjek</h5>
                        <canvas id="contactChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kontak Sections -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Data Kontak</h5>
                <div class="table-responsive">
                    <table id="contactsTable" class="table table-modern align-middle table-excel">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Nama</th>
                                <th class="text-center">Email</th>
                                <th class="text-center">Telepon</th>
                                <th class="text-center">Subjek</th>
                                <th class="text-center">Pesan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($item = $result->fetch_object()):
                            ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td class="fw-semibold"><?= $item->name ?></td>
                                    <td><?= $item->email ?></td>
                                    <td><?= $item->phone ?></td>
                                    <td><?= $item->subject ?></td>
                                    <td class="truncate-message" title="<?= htmlspecialchars($item->message) ?>">
                                        <?= strlen($item->message) > 50 ? substr($item->message, 0, 50) . '...' : $item->message ?>
                                    </td>
                                </tr>
                            <?php
                                $no++;
                            endwhile;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Log Aktivitas -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Log Aktivitas Terbaru</h5>
                <div class="table-responsive">
                    <?php if ($activity_logs): ?>
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th class="text-dark">Waktu</th>
                                    <th class="text-dark">User</th>
                                    <th class="text-dark">Role</th>
                                    <th class="text-dark">Aksi</th>
                                    <th class="text-dark">IP</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($log = mysqli_fetch_assoc($activity_logs)): ?>
                                    <tr>
                                        <td><?= date('d M H:i', strtotime($log['created_at'])) ?></td>
                                        <td><?= $log['username'] ?></td>
                                        <td><span class="badge bg-primary"><?= $log['role'] ?></span></td>
                                        <td><?= $log['action'] ?></td>
                                        <td><?= $log['ip_address'] ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Tabel activity_logs belum tersedia.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php include '../../partials/footer.php'; ?>
    </div>
</div>

<?php include '../../partials/script.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<script>
    // Chart Aktivitas Login
    new Chart(document.getElementById('activityChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Jumlah Login',
                data: <?= json_encode($dataLogs) ?>,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0,123,255,.2)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Chart Jenis Kelamin Guru
    new Chart(document.getElementById('genderChart'), {
        type: 'pie',
        data: {
            labels: <?= json_encode($roles) ?>,
            datasets: [{
                data: <?= json_encode($roleCount) ?>,
                backgroundColor: ['#007bff', '#e83e8c'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                datalabels: {
                    color: '#fff',
                    font: {
                        weight: 'bold',
                        size: 14
                    },
                    formatter: function(value, context) {
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                        return value + ' (' + percentage + '%)';
                    }
                }
            }
        },
        plugins: [ChartDataLabels]
    });

    // Chart Kontak
    new Chart(document.getElementById('contactChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($contactLabels) ?>,
            datasets: [{
                label: 'Jumlah Kontak',
                data: <?= json_encode($contactCount) ?>,
                backgroundColor: ['#6f42c1', '#fd7e14', '#20c997', '#e83e8c', '#ffc107'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>

<!-- DataTable -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#contactsTable').DataTable({
            "language": {
                "search": "Cari:",
                "searchPlaceholder": "Cari nama kontak...",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Tidak ada data yang ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data tersedia",
                "infoFiltered": "(disaring dari _MAX_ total data)",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": ">",
                    "previous": "<"
                }
            },
            "responsive": true,
            "autoWidth": false,
            "order": [
                [0, "asc"]
            ]
        });
    });
</script>

<style>
    body {
        background: #f0f2f5;
        font-family: 'Poppins', sans-serif;
    }

    .stat-card {
        border-radius: 15px;
        transition: transform 0.3s, box-shadow 0.3s;
        color: #fff;
    }

    .stat-card .card-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .stat-card i {
        font-size: 2.5rem;
        margin-bottom: 12px;
        background: rgba(255, 255, 255, 0.2);
        padding: 15px;
        border-radius: 50%;
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .card.shadow-sm {
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 20px;
    }

    .table-hover tbody tr:hover {
        background: #e3f2fd;
        transition: background 0.2s;
    }

    table th {
        background: #007bff;
        color: #fff;
    }

    .badge-primary {
        background: #007bff;
        font-size: 0.85rem;
    }

    .bg-primary {
        background: linear-gradient(135deg, #1e3c72, #2a5298);
    }

    .bg-success {
        background: linear-gradient(135deg, #28a745, #85e085);
    }

    .bg-info {
        background: linear-gradient(135deg, #17a2b8, #67d8e4);
    }

    .bg-warning {
        background: linear-gradient(135deg, #ffc107, #ffdd7e);
    }

    .bg-danger {
        background: linear-gradient(135deg, #dc3545, #f68c8c);
    }

    .bg-dark {
        background: linear-gradient(135deg, #343a40, #6c757d);
    }

    canvas {
        max-height: 300px;
    }

    #main {
        margin-left: 260px;
        margin-top: 70px;
        padding: 20px;
        width: calc(100% - 260px);
        box-sizing: border-box;
    }

    .table-modern {
        border-collapse: separate;
        border-spacing: 0 10px;
        width: 100%;
    }

    .table-modern thead th {
        background-color: #f5f7fa;
        color: #6c757d;
        text-transform: uppercase;
        font-size: 12px;
        font-weight: bold;
        border: none;
        padding: 12px;
    }

    .table-modern tbody tr {
        background-color: #ffffff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border-radius: 10px;
        transition: all 0.2s ease-in-out;
    }

    .table-modern tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
    }

    .table-modern td {
        border: none;
        padding: 14px;
        vertical-align: middle;
    }

    .truncate-message {
        max-width: 250px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .dataTables_wrapper {
        margin-top: 20px;
    }

    .dataTables_filter input {
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 6px 12px;
        margin-left: 10px;
    }

    .dataTables_length {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dataTables_length label {
        font-weight: normal;
        margin-bottom: 0;
    }

    .dataTables_length select {
        min-width: 70px;
        text-align: center;
    }

    .dataTables_info {
        margin-top: 15px;
        color: #6c757d;
    }

    .dataTables_paginate .paginate_button {
        padding: 6px 12px;
        margin-left: 2px;
        border: 1px solid #ddd;
        border-radius: 4px;
        color: #6c757d;
    }

    .dataTables_paginate .paginate_button.current {
        background: #0d6efd;
        color: white !important;
        border-color: #0d6efd;
    }

    .table-excel {
        border-collapse: separate !important;
        border-spacing: 0;
        border: 1px solid #d0d0d0;
        border-radius: 12px;
        overflow: hidden;
        width: 100%;
    }

    .table-excel th,
    .table-excel td {
        border: 1px solid #d0d0d0 !important;
        padding: 10px;
    }

    .table-excel tr:first-child th:first-child {
        border-top-left-radius: 12px;
    }

    .table-excel tr:first-child th:last-child {
        border-top-right-radius: 12px;
    }

    .table-excel tr:last-child td:first-child {
        border-bottom-left-radius: 12px;
    }

    .table-excel tr:last-child td:last-child {
        border-bottom-right-radius: 12px;
    }

    .alert-info {
        background-color: #d1ecf1;
        border-color: #bee5eb;
        color: #0c5460;
    }
</style>