// Konsep: File ini adalah halaman admin untuk mengelola akun admin dalam sistem perpustakaan.
// Menggunakan PHP untuk logika backend, HTML untuk struktur, CSS untuk styling, dan JavaScript untuk interaktivitas.
// Konsep utama: CRUD (Create, Read, Update, Delete) untuk akun admin, dengan validasi dan pencegahan penghapusan akun yang sedang digunakan.

<?php
// Fungsi: Memulai sesi untuk menyimpan data pengguna selama navigasi.
// Konsep: Session adalah cara menyimpan data di server untuk pengguna tertentu, digunakan untuk autentikasi.
session_start();

// Fungsi: Menyertakan file konfigurasi yang berisi koneksi database dan fungsi helper.
// Konsep: Include memungkinkan penggunaan kode dari file lain, memisahkan konfigurasi untuk reusability.
include '../config.php';

// Fungsi: Memeriksa apakah pengguna adalah admin.
// Alur: Jika bukan admin, redirect ke halaman utama untuk mencegah akses tidak sah.
// Konsep: Kontrol akses berbasis role, penting untuk keamanan aplikasi web.
if (!is_admin()) {
redirect('../login.php');
}

// Fungsi: Menangani operasi CRUD (Create, Read, Update, Delete) untuk akun admin.
// Konsep: Variabel untuk menyimpan pesan feedback kepada pengguna setelah operasi.
$message = '';
$message_type = '';

// Alur: Memeriksa apakah request adalah POST (form submission).
// Konsep: $_SERVER['REQUEST_METHOD'] menentukan metode HTTP, POST digunakan untuk mengirim data form.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Alur: Jika tombol 'add' diklik, tambahkan admin baru.
    if (isset($_POST['add'])) {
        // Fungsi: Membersihkan input untuk mencegah XSS dan SQL injection.
        // Konsep: clean_input() adalah fungsi custom (kemungkinan di config.php) yang melakukan sanitasi input.
        $username = clean_input($_POST['username']);
        // Fungsi: Hash password menggunakan MD5 untuk keamanan.
        // Konsep: MD5 adalah algoritma hashing satu arah, meskipun tidak aman untuk password modern, digunakan di sini untuk kesederhanaan.
        $password = md5($_POST['password']);
        $nama = clean_input($_POST['nama']);

        // Fungsi: Mengecek apakah username sudah digunakan.
        // Konsep: Unikness username mencegah konflik login.
        $check_query = "SELECT * FROM admin WHERE username='$username'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $message = 'Username sudah digunakan!';
            $message_type = 'warning';
        } else {
            // Fungsi: Query INSERT untuk menambahkan admin baru ke database.
            // Konsep: Menyimpan data admin dengan password yang sudah di-hash.
            $insert_query = "INSERT INTO admin (username, password, nama_admin)
                            VALUES ('$username', '$password', '$nama')";

            if (mysqli_query($conn, $insert_query)) {
                $message = 'Admin berhasil ditambahkan!';
                $message_type = 'success';
            } else {
                $message = 'Gagal menambahkan admin: ' . mysqli_error($conn);
                $message_type = 'danger';
            }
        }
    // Alur: Jika tombol 'edit' diklik, update admin yang ada.
    } elseif (isset($_POST['edit'])) {
        $id_admin = (int)$_POST['id_admin'];
        $username = clean_input($_POST['username']);
        $nama = clean_input($_POST['nama']);
        // Fungsi: Hash password baru jika disediakan, null jika tidak.
        // Konsep: Password opsional saat edit, hanya diupdate jika diisi.
        $password = isset($_POST['password']) && !empty($_POST['password']) ? md5($_POST['password']) : null;

        // Fungsi: Mengecek apakah username sudah digunakan oleh admin lain.
        // Konsep: Mengecualikan ID admin sendiri untuk menghindari false positive.
        $check_query = "SELECT * FROM admin WHERE username='$username' AND id_admin != $id_admin";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $message = 'Username sudah digunakan!';
            $message_type = 'warning';
        } else {
            // Fungsi: Query UPDATE untuk mengubah data admin.
            // Konsep: Update password hanya jika disediakan, menggunakan conditional query.
            if ($password) {
                $update_query = "UPDATE admin SET username='$username', password='$password', nama_admin='$nama' WHERE id_admin=$id_admin";
            } else {
                $update_query = "UPDATE admin SET username='$username', nama_admin='$nama' WHERE id_admin=$id_admin";
            }

            if (mysqli_query($conn, $update_query)) {
                $message = 'Admin berhasil diupdate!';
                $message_type = 'success';
            } else {
                $message = 'Gagal mengupdate admin: ' . mysqli_error($conn);
                $message_type = 'danger';
            }
        }
    // Alur: Jika tombol 'delete' diklik, hapus admin dengan validasi.
    } elseif (isset($_POST['delete'])) {
        $id_admin = (int)$_POST['id_admin'];

        // Fungsi: Mengecek apakah admin yang sedang login.
        // Konsep: Mencegah admin menghapus akun sendiri untuk menghindari lockout sistem.
        if ($id_admin == $_SESSION['user_id']) {
            $message = 'Tidak dapat menghapus akun admin yang sedang digunakan!';
            $message_type = 'warning';
        } else {
            // Fungsi: Query DELETE untuk menghapus admin dari database.
            // Konsep: Menghapus data admin secara permanen.
            $query = "DELETE FROM admin WHERE id_admin=$id_admin";
            if (mysqli_query($conn, $query)) {
                $message = 'Admin berhasil dihapus!';
                $message_type = 'success';
            } else {
                $message = 'Gagal menghapus admin: ' . mysqli_error($conn);
                $message_type = 'danger';
            }
        }
    }
}

// Fungsi: Menangani pencarian admin berdasarkan input GET.
// Konsep: GET digunakan untuk query string, memungkinkan bookmarking dan sharing URL.
$search = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = clean_input($_GET['search']);
    // Fungsi: Query SELECT dengan LIKE untuk pencarian fuzzy berdasarkan nama_admin atau username.
    // Konsep: LIKE operator memungkinkan pencarian partial, ORDER BY untuk sorting alfabetis.
    $query = "SELECT * FROM admin WHERE nama_admin LIKE '%$search%' OR username LIKE '%$search%' ORDER BY nama_admin ASC";
} else {
    // Fungsi: Query default untuk menampilkan semua admin.
    $query = "SELECT * FROM admin ORDER BY nama_admin ASC";
}
// Fungsi: Eksekusi query dan simpan hasil untuk ditampilkan di HTML.
$result = mysqli_query($conn, $query);

$pageTitle = 'Kelola Admin';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Sistem Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../views/admin.css?v=4" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'includes/sidebar.php'; ?>

            <?php include 'includes/header.php'; ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                            <i class="fas fa-plus me-2"></i>Tambah Admin
                        </button>
                    </div>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Search Form -->
                <div class="card mb-3">
                    <div class="card-body">
                        <form method="GET" action="" class="row g-3">
                            <div class="col-md-8">
                                <label for="search" class="form-label">Cari Admin</label>
                                <input type="text" class="form-control" id="search" name="search" placeholder="Masukkan nama atau username..." value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fas fa-search me-2"></i>Cari
                                </button>
                                <?php if (!empty($search)): ?>
                                    <a href="admin.php" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Reset
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Admin Table -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?php echo $row['id_admin']; ?></td>
                                            <td><?php echo $row['nama_admin']; ?></td>
                                            <td><?php echo $row['username']; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-warning btn-action" onclick="editAdmin(<?php echo $row['id_admin']; ?>, '<?php echo addslashes($row['nama_admin']); ?>', '<?php echo addslashes($row['username']); ?>')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <?php if ($row['id_admin'] != $_SESSION['user_id']): ?>
                                                    <button class="btn btn-sm btn-danger btn-action" onclick="confirmDeleteAdmin(<?php echo $row['id_admin']; ?>, '<?php echo addslashes($row['nama_admin']); ?>')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                <?php endif; ?>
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
    </div>

    <!-- Add Admin Modal -->
    <div class="modal fade" id="addAdminModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Admin Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="admin.php" id="addAdminForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap *</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username *</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password *</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="add" class="btn btn-primary">Tambah Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Admin Modal -->
    <div class="modal fade" id="editAdminModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="admin.php" id="editAdminForm">
                    <input type="hidden" id="edit_id_admin" name="id_admin">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_nama" class="form-label">Nama Lengkap *</label>
                            <input type="text" class="form-control" id="edit_nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_username" class="form-label">Username *</label>
                            <input type="text" class="form-control" id="edit_username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_password" class="form-label">Password Baru (kosongkan jika tidak diubah)</label>
                            <input type="password" class="form-control" id="edit_password" name="password">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="edit" class="btn btn-primary">Update Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Admin Modal -->
    <div class="modal fade" id="deleteAdminModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus admin "<span id="delete_admin_name"></span>"?</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Admin yang dihapus tidak dapat dikembalikan.
                    </div>
                </div>
                <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <form method="POST" action="admin.php" style="display: inline;">
                            <input type="hidden" id="delete_id_admin" name="id_admin">
                            <button type="submit" name="delete" class="btn btn-danger">Hapus Admin</button>
                        </form>
                    </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../views/common.js?v=2"></script>
    <script>
        function editAdmin(id_admin, nama, username) {
            document.getElementById('edit_id_admin').value = id_admin;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_username').value = username;
            document.getElementById('edit_password').value = '';

            new bootstrap.Modal(document.getElementById('editAdminModal')).show();
        }

        function confirmDeleteAdmin(id_admin, nama) {
            document.getElementById('delete_id_admin').value = id_admin;
            document.getElementById('delete_admin_name').textContent = nama;

            new bootstrap.Modal(document.getElementById('deleteAdminModal')).show();
        }
    </script>
</body>
</html>
