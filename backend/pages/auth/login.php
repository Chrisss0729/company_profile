<?php
session_start();
if (isset($_SESSION['admin_logged_in'])) {
    header('Location: ../../pages/dashboard/index.php');
    exit();
}

// Tampilkan pesan error jika ada
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal Admin Perusahaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="shortcut icon" type="image/png"
        href="../../templates-admin/templates/src/assets/images/logos/favicon.png" />
    <link href="./login.css" rel="stylesheet" />
</head>

<body>
    <!-- Partikel latar belakang -->
    <div class="particles" id="particles"></div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card">

                    <div class="text-center mb-4">
                        <h3 class="login-title">🔐 Login Administrator</h3>
                        <p class="login-subtitle">Masukkan kredensial Anda untuk mengakses panel admin</p>
                        <?php if ($error): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <form action="../../action/auth/login_proses.php" method="POST">
                        <div class="mb-4">
                            <label for="emailInput" class="form-label">
                                <i class="fas fa-envelope me-2"></i>Alamat Email
                            </label>
                            <div class="input-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" class="form-control" id="emailInput"
                                    placeholder="nama@perusahaan.com" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="passwordInput" class="form-label">
                                <i class="fas fa-lock me-2"></i>Kata Sandi
                            </label>
                            <div class="input-icon password-container">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" class="form-control" id="passwordInput"
                                    placeholder="Masukkan kata sandi Anda" required>
                                <span class="password-toggle" onclick="togglePassword()">
                                    <i class="fas fa-eye" id="eyeIcon" style="margin-left: -40px;"></i>
                                </span>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mb-4">
                            <button type="submit" class="btn btn-primary py-3" name="tombol">
                                <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Dashboard
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Fungsi untuk toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('passwordInput');
            const eyeIcon = document.getElementById('eyeIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        // Membuat partikel latar belakang
        document.addEventListener('DOMContentLoaded', function() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 25;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');

                // Random size between 5 and 15px
                const size = Math.random() * 10 + 5;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;

                // Random position
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100}%`;

                // Random animation duration between 10 and 30s
                const duration = Math.random() * 20 + 10;
                particle.style.animationDuration = `${duration}s`;

                // Random delay
                particle.style.animationDelay = `${Math.random() * 5}s`;

                particlesContainer.appendChild(particle);
            }
        });
    </script>
</body>

</html>