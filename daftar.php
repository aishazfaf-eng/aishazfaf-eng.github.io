<?php
// File untuk halaman pendaftaran anggota baru perpustakaan
// Siswa dapat mendaftar akun baru melalui halaman ini

// Memanggil file config.php untuk koneksi database dan fungsi helper
include 'config.php';

// Variabel untuk menyimpan pesan sukses dan error
$success = '';  // Pesan jika pendaftaran berhasil
$error = '';    // Pesan jika ada kesalahan

// Mengecek apakah form pendaftaran sudah dikirim (method POST)
// $_SERVER['REQUEST_METHOD'] berisi method HTTP yang digunakan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Mengambil data dari form pendaftaran
    // clean_input() membersihkan input dari karakter berbahaya
    $nis = clean_input($_POST['nis']);         // NIS siswa
    $nama = clean_input($_POST['nama']);       // Nama lengkap siswa
    $username = clean_input($_POST['username']); // Username untuk login
    $password = clean_input($_POST['password']); // Password juga di-clean_input
    $kelas = clean_input($_POST['kelas']);     // Kelas siswa

    // Mengecek apakah username sudah digunakan oleh siswa lain
    // Query untuk mencari username yang sama di tabel anggota
    $check_query = "SELECT * FROM anggota WHERE username='$username'";
    $check_result = mysqli_query($conn, $check_query);

    // Jika username sudah ada (ditemukan data)
    if (mysqli_num_rows($check_result) > 0) {
        $error = 'Username sudah digunakan!';
    } else {
        // Username belum ada, lanjutkan pendaftaran
        // Hash password dengan MD5 sebelum disimpan ke database
        $password_hash = md5($password);
        // Query untuk memasukkan data siswa baru ke tabel anggota
        $insert_query = "INSERT INTO anggota (nis, nama_anggota, username, password, kelas)
                        VALUES ('$nis', '$nama', '$username', '$password_hash', '$kelas')";

        // Menjalankan query insert
        if (mysqli_query($conn, $insert_query)) {
            // Pendaftaran berhasil
            $success = 'Pendaftaran berhasil! Silakan login.';
        } else {
            // Ada kesalahan saat insert
            $error = 'Terjadi kesalahan: ' . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota - Sistem Perpustakaan</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="views/daftar.css?v=5" rel="stylesheet">
</head>
<body>
    <div class="register-wrapper">
        <!-- Left Side - Register Form -->
        <div class="register-form-container">
            <div class="register-card">
                <div class="register-header">
                    <div class="register-logo">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h2>Buat Akun Baru</h2>
                    <p>Daftar sebagai anggota perpustakaan</p>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" id="registerForm" aria-label="Form Pendaftaran" novalidate>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="nis" name="nis" required 
                               placeholder="NIS" autocomplete="off" aria-describedby="nisHelp">
                        <label for="nis"><i class="fas fa-id-card me-2"></i>NIS</label>
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle me-1"></i>
                            NIS harus diisi
                        </div>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="nama" name="nama" required 
                               placeholder="Nama Lengkap" autocomplete="name">
                        <label for="nama"><i class="fas fa-user me-2"></i>Nama Lengkap</label>
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle me-1"></i>
                            Nama harus diisi
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="username" name="username" required 
                                       placeholder="Username" autocomplete="username">
                                <label for="username"><i class="fas fa-at me-2"></i>Username</label>
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    Username harus diisi
                                </div>
                            </div>
                            <small class="form-text text-muted username-hint">
                                <i class="fas fa-info-circle me-1"></i>
                                Min. 3 karakter, hanya huruf dan angka
                            </small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-floating password-input-group">
                                <input type="password" class="form-control" id="password" name="password" required 
                                       placeholder="Password" autocomplete="new-password">
                                <label for="password"><i class="fas fa-lock me-2"></i>Password</label>
                                <button type="button" class="password-toggle" id="togglePassword" 
                                        aria-label="Show password" onclick="togglePasswordVisibility('password', 'togglePasswordIcon')">
                                    <i class="fas fa-eye" id="togglePasswordIcon"></i>
                                </button>
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    Password harus diisi
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Password Strength Indicator -->
                    <div class="password-strength mb-3">
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar" id="passwordStrengthBar" role="progressbar" style="width: 0%"></div>
                        </div>
                        <small class="text-muted mt-1 d-block" id="passwordStrengthText">
                            <i class="fas fa-info-circle me-1"></i>
                            Masukkan password
                        </small>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="kelas" name="kelas" required 
                               placeholder="Kelas" autocomplete="off">
                        <label for="kelas"><i class="fas fa-graduation-cap me-2"></i>Kelas</label>
                        <div class="invalid-feedback">
                            <i class="fas fa-exclamation-circle me-1"></i>
                            Kelas harus diisi
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-register" id="registerBtn" aria-label="Daftar sebagai anggota baru">
                            <i class="fas fa-user-plus me-2"></i>
                            <span class="btn-text">Daftar Sekarang</span>
                        </button>
                    </div>
                </form>

                <div class="register-divider">
                    <span>atau</span>
                </div>

                <div class="text-center">
                    <p class="login-link">
                        Sudah punya akun? 
                        <a href="index.php" aria-label="Login ke akun yang sudah ada">Masuk Sekarang</a>
                    </p>
                </div>

                <!-- Benefits -->
                <div class="register-benefits">
                    <div class="benefits-header">
                        <i class="fas fa-gift me-2"></i>
                        <span>Keuntungan Mendaftar</span>
                    </div>
                    <div class="benefits-list">
                        <div class="benefit-item">
                            <i class="fas fa-check-circle text-success"></i>
                            <span>Akses ribuan buku gratis</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-check-circle text-success"></i>
                            <span>Notifikasi pengembalian otomatis</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-check-circle text-success"></i>
                            <span>Riwayat peminjaman terlacak</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-check-circle text-success"></i>
                            <span>Dukungan prioritas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Branding -->
        <div class="register-branding">
            <div class="branding-content">
                <div class="branding-logo">
                    <i class="fas fa-book-open"></i>
                </div>
                <h1 class="branding-title">Bergabung dengan Perpustakaan Kami</h1>
                <p class="branding-subtitle">Nikmati kemudahan akses ke ribuan koleksi buku dan layanan perpustakaan modern</p>
                
                <div class="branding-features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-book-reader"></i>
                        </div>
                        <div class="feature-content">
                            <h3>Koleksi Lengkap</h3>
                            <p>Ribuan buku dari berbagai kategori dan genre</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="feature-content">
                            <h3>Akses Mudah</h3>
                            <p>Pinjam dan kembalikan buku dengan sistem modern</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div class="feature-content">
                            <h3>Notifikasi Cerdas</h3>
                            <p>Pengingat otomatis untuk tanggal pengembalian</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <div class="feature-content">
                            <h3>Riwayat Terlacak</h3>
                            <p>Lihat semua riwayat peminjaman Anda</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="views/common.js"></script>
    <script>
        // Password Strength Checker
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('passwordStrengthBar');
        const strengthText = document.getElementById('passwordStrengthText');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            let message = '';
            let color = '';

            if (password.length === 0) {
                strength = 0;
                message = 'Masukkan password';
                color = '#e2e8f0';
            } else if (password.length < 6) {
                strength = 1;
                message = 'Terlalu pendek (min. 6 karakter)';
                color = '#ef4444';
            } else {
                // Check for various criteria
                if (password.length >= 8) strength++;
                if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
                if (password.match(/\d/)) strength++;
                if (password.match(/[^a-zA-Z\d]/)) strength++;
                
                if (strength < 3) {
                    message = 'Lemah';
                    color = '#f59e0b';
                } else if (strength < 4) {
                    message = 'Sedang';
                    color = '#3b82f6';
                } else {
                    message = 'Kuat';
                    color = '#10b981';
                }
            }

            // Update UI
            const percentage = (strength / 5) * 100;
            strengthBar.style.width = percentage + '%';
            strengthBar.style.backgroundColor = color;
            strengthText.innerHTML = `<i class="fas fa-info-circle me-1"></i>${message}`;
            strengthText.style.color = color;
        });

        // Form validation on submit
        document.getElementById('registerForm').addEventListener('submit', function(event) {
            const form = this;
            const nis = document.getElementById('nis');
            const nama = document.getElementById('nama');
            const username = document.getElementById('username');
            const password = document.getElementById('password');
            const kelas = document.getElementById('kelas');
            let isValid = true;

            // Reset validation states
            [nis, nama, username, password, kelas].forEach(field => {
                field.classList.remove('is-invalid');
            });

            // Validate NIS
            if (nis.value.trim() === '') {
                nis.classList.add('is-invalid');
                isValid = false;
            }

            // Validate Nama
            if (nama.value.trim() === '') {
                nama.classList.add('is-invalid');
                isValid = false;
            }

            // Validate Username
            if (username.value.trim() === '') {
                username.classList.add('is-invalid');
                isValid = false;
            } else if (username.value.length < 3) {
                username.classList.add('is-invalid');
                isValid = false;
            }

            // Validate Password
            if (password.value.trim() === '') {
                password.classList.add('is-invalid');
                isValid = false;
            } else if (password.value.length < 6) {
                password.classList.add('is-invalid');
                isValid = false;
            }

            // Validate Kelas
            if (kelas.value.trim() === '') {
                kelas.classList.add('is-invalid');
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault();
                event.stopPropagation();
            }
        });

        // Input validation on input
        document.querySelectorAll('#registerForm .form-control').forEach(input => {
            input.addEventListener('input', function() {
                this.classList.remove('is-invalid');
            });
        });
    </script>
</body>
</html>
