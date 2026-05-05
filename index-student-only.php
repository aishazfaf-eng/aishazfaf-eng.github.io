<?php
// STUDENT-ONLY LOGIN - index.php replacement
session_start();
include 'config.php';

if (is_logged_in()) {
    if (is_siswa()) {
        redirect('siswa/dashboard.php');
    } elseif (is_admin()) {
        redirect('admin-panel.php');
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = clean_input($_POST['username']);
    $password = clean_input($_POST['password']);
    $password_hash = md5($password);
    
    $siswa_query = "SELECT * FROM anggota WHERE username='$username' AND password='$password_hash'";
    $siswa_result = mysqli_query($conn, $siswa_query);
    
    if (mysqli_num_rows($siswa_result) > 0) {
        $siswa = mysqli_fetch_assoc($siswa_result);
        $_SESSION['user_id'] = $siswa['id_anggota'];
        $_SESSION['role'] = 'siswa';
        $_SESSION['nama'] = $siswa['nama_anggota'];
        redirect('siswa/dashboard.php');
    }
    
    $error = 'Username atau password salah! <a href="admin-panel.php" class="alert-link">Admin login?</a>';
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa - Perpustakaan</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="views/login.css?v=5" rel="stylesheet">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-branding">
            <div class="branding-content">
                <div class="branding-logo">
                    <i class="fas fa-book-open"></i>
                </div>
                <h1 class="branding-title">Perpustakaan Siswa</h1>
                <p class="branding-subtitle">Pinjam & kelola buku dengan mudah</p>
                <div class="branding-features">
                    <div class="feature-item"><div class="feature-icon"><i class="fas fa-book"></i></div><span>Ribuan Buku</span></div>
                    <div class="feature-item"><div class="feature-icon"><i class="fas fa-clock"></i></div><span>24/7 Akses</span></div>
                    <div class="feature-item"><div class="feature-icon"><i class="fas fa-chart-line"></i></div><span>Tracking</span></div>
                    <div class="feature-item"><div class="feature-icon"><i class="fas fa-shield-alt"></i></div><span>Keamanan</span></div>
                </div>
            </div>
        </div>

        <div class="login-form-container">
            <div class="login-card">
                <div class="login-header">
                    <div class="login-logo"><i class="fas fa-user-graduate"></i></div>
                    <h2>Login Siswa</h2>
                    <p>Masuk ke akun perpustakaan Anda</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" id="loginForm">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="username" name="username" required autocomplete="username">
                        <label for="username"><i class="fas fa-user me-2"></i>Username Siswa</label>
                    </div>
                    <div class="form-floating mb-4 password-input-group">
                        <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                        <label for="password"><i class="fas fa-lock me-2"></i>Password</label>
                        <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password')">
                            <i class="fas fa-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-login">
                            <i class="fas fa-sign-in-alt me-2"></i><span>Masuk</span>
                        </button>
                    </div>
                </form>

                <div class="login-divider"><span>atau</span></div>

                <div class="text-center">
                    <p>Belum punya akun? <a href="daftar.php">Daftar sekarang</a></p>
                </div>

                <div class="demo-accounts">
                    <div class="demo-accounts-header">
                        <i class="fas fa-info-circle me-2"></i><span>Akun Demo Siswa</span>
                    </div>
                    <div class="demo-account-item">
                        <div class="demo-account-role">
                            <i class="fas fa-user-graduate"></i><span>Siswa</span>
                        </div>
                        <div class="demo-account-credentials">
                            <span>Username: <strong>derel</strong></span>
                            <span>Password: <strong>123</strong></span>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <p>Admin? <a href="admin-panel.php" class="btn btn-sm btn-outline-primary">Login Admin</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="views/common.js"></script>
    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const u = document.getElementById('username'), p = document.getElementById('password');
            [u,p].forEach(f => f.value.trim() || (f.classList.add('is-invalid'), e.preventDefault()));
            [u,p].forEach(f => f.addEventListener('input', () => f.classList.remove('is-invalid')));
        });
        
        function togglePasswordVisibility(id) {
            const input = document.getElementById(id), icon = document.getElementById('togglePasswordIcon');
            input.type = input.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        }
    </script>
</body>
</html>
