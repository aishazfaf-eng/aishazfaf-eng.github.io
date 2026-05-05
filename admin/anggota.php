<?php
// Mulai session untuk menyimpan data user yang login
session_start();

// Include file konfigurasi database dan fungsi helper
include '../config.php';

// Cek apakah user adalah admin, jika tidak redirect ke halaman login
if (!is_admin()) {
redirect('../login.php');
}

// Variabel untuk pesan notifikasi
$message = '';
$message_type = '';

// Proses operasi CRUD (Create, Read, Update, Delete) anggota
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Tambah anggota baru
    if (isset($_POST['add'])) {
        // Ambil data dari form dan bersihkan input
        $nama_anggota = clean_input($_POST['nama']);
        $username = clean_input($_POST['username']);
        $password = md5($_POST['password']); // Hash password dengan MD5
        $nis = clean_input($_POST['nis']);
        $kelas = clean_input($_POST['kelas']);

        // Cek apakah username sudah digunakan
        $check_query = "SELECT * FROM anggota WHERE username='$username'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            // Username sudah ada
            $message = 'Username sudah digunakan!';
            $message_type = 'warning';
        } else {
            // Insert data anggota baru ke database
            $insert_query = "INSERT INTO anggota (nama_anggota, username, password, nis, kelas)
                            VALUES ('$nama_anggota', '$username', '$password', '$nis', '$kelas')";

            if (mysqli_query($conn, $insert_query)) {
                // Berhasil tambah anggota
                $message = 'Anggota berhasil ditambahkan!';
                $message_type = 'success';
            } else {
                // Gagal insert
                $message = 'Gagal menambahkan anggota: ' . mysqli_error($conn);
                $message_type = 'danger';
            }
        }
    }
    // Edit anggota yang sudah ada
    elseif (isset($_POST['edit'])) {
        // Ambil data dari form
        $id_anggota = (int)$_POST['id'];
        $nama_anggota = clean_input($_POST['nama']);
        $username = clean_input($_POST['username']);
        $nis = clean_input($_POST['nis']);
        $kelas = clean_input($_POST['kelas']);
        $password = isset($_POST['password']) && !empty($_POST['password']) ? md5($_POST['password']) : null;

        // Cek apakah username sudah digunakan oleh anggota lain
        $check_query = "SELECT * FROM anggota WHERE username='$username' AND id_anggota != $id_anggota";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            // Username sudah digunakan
            $message = 'Username sudah digunakan!';
            $message_type = 'warning';
        } else {
            // Update data anggota
            if ($password) {
                $update_query = "UPDATE anggota SET nama_anggota='$nama_anggota', username='$username', password='$password', nis='$nis', kelas='$kelas' WHERE id_anggota=$id_anggota";
            } else {
                $update_query = "UPDATE anggota SET nama_anggota='$nama_anggota', username='$username', nis='$nis', kelas='$kelas' WHERE id_anggota=$id_anggota";
            }

            if (mysqli_query($conn, $update_query)) {
                // Berhasil update
                $message = 'Anggota berhasil diupdate!';
                $message_type = 'success';
            } else {
                // Gagal update
                $message = 'Gagal mengupdate anggota: ' . mysqli_error($conn);
                $message_type = 'danger';
            }
        }
    }
    // Hapus anggota
    elseif (isset($_POST['delete'])) {
        $id_anggota = (int)$_POST['id'];

        // Cek apakah anggota sedang meminjam buku (tidak boleh dihapus jika masih meminjam)
        $check_query = "SELECT COUNT(*) as total FROM transaksi_pinjaman WHERE id_anggota=$id_anggota AND id_transaksi NOT IN (SELECT id_transaksi FROM transaksi_pengembalian)";
        $check_result = mysqli_query($conn, $check_query);
        $check_row = mysqli_fetch_assoc($check_result);

        if ($check_row['total'] > 0) {
            // Masih ada buku yang dipinjam, tidak boleh dihapus
            $message = 'Anggota tidak dapat dihapus karena sedang meminjam buku!';
            $message_type = 'warning';
        } else {
            // Hapus anggota dari database
            $query = "DELETE FROM anggota WHERE id_anggota=$id_anggota";
            if (mysqli_query($conn, $query)) {
                // Berhasil hapus
                $message = 'Anggota berhasil dihapus!';
                $message_type = 'success';
            } else {
                // Gagal hapus
                $message = 'Gagal menghapus anggota: ' . mysqli_error($conn);
                $message_type = 'danger';
            }
        }
    }
}

// Proses pencarian anggota
$search = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    // Ada parameter search, filter berdasarkan nama_anggota, username, atau nis
    $search = clean_input($_GET['search']);
    $query = "SELECT * FROM anggota WHERE nama_anggota LIKE '%$search%' OR username LIKE '%$search%' OR nis LIKE '%$search%' ORDER BY nama_anggota ASC";
} else {
    // Tidak ada search, tampilkan semua anggota
    $query = "SELECT * FROM anggota ORDER BY nama_anggota ASC";
}
$result = mysqli_query($conn, $query);

// FASE 2: AJAX endpoint untuk pencarian real-time
if (isset($_GET['ajax']) && $_GET['ajax'] == 'search') {
    $searchTerm = isset($_GET['q']) ? clean_input($_GET['q']) : '';
    
    if (!empty($searchTerm)) {
        $ajaxQuery = "SELECT * FROM anggota WHERE nama_anggota LIKE '%$searchTerm%' OR username LIKE '%$searchTerm%' OR nis LIKE '%$searchTerm%' ORDER BY nama_anggota ASC";
    } else {
        $ajaxQuery = "SELECT * FROM anggota ORDER BY nama_anggota ASC";
    }
    
    $ajaxResult = mysqli_query($conn, $ajaxQuery);
    
    // Generate HTML untuk tabel
    $html = '';
    while ($row = mysqli_fetch_assoc($ajaxResult)) {
        $html .= '<tr>';
        $html .= '<td>' . $row['id_anggota'] . '</td>';
        $html .= '<td>' . htmlspecialchars($row['nama_anggota']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['username']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['nis']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['kelas']) . '</td>';
        $html .= '<td>';
        $html .= '<button class="btn btn-sm btn-warning btn-action" onclick="editMember(' . $row['id_anggota'] . ', \'' . addslashes($row['nama_anggota']) . '\', \'' . addslashes($row['username']) . '\', \'' . addslashes($row['nis']) . '\', \'' . addslashes($row['kelas']) . '\')"><i class="fas fa-edit"></i></button> ';
        $html .= '<button class="btn btn-sm btn-danger btn-action" onclick="confirmDeleteMember(' . $row['id_anggota'] . ', \'' . addslashes($row['nama_anggota']) . '\')"><i class="fas fa-trash"></i></button>';
        $html .= '</td>';
        $html .= '</tr>';
    }
    
    echo $html;
    exit;
}

$pageTitle = 'Kelola Anggota';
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
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                            <i class="fas fa-plus me-2"></i>Tambah Anggota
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
                                <label for="search" class="form-label">Cari Anggota</label>
                                <input type="text" class="form-control" id="search" name="search" placeholder="Masukkan nama, username, atau email..." value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fas fa-search me-2"></i>Cari
                                </button>
                                <?php if (!empty($search)): ?>
                                    <a href="anggota.php" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Reset
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Members Table -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="membersTable">
                                <thead>
                                    <tr>
                                        <th data-sort="id_anggota">ID</th>
                                        <th data-sort="nama_anggota">Nama</th>
                                        <th data-sort="username">Username</th>
                                        <th data-sort="nis">NIS</th>
                                        <th data-sort="kelas">Kelas</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="membersTableBody">
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?php echo $row['id_anggota']; ?></td>
                                            <td><?php echo $row['nama_anggota']; ?></td>
                                            <td><?php echo $row['username']; ?></td>
                                            <td><?php echo $row['nis']; ?></td>
                                            <td><?php echo $row['kelas']; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-warning btn-action" onclick="editMember(<?php echo $row['id_anggota']; ?>, '<?php echo addslashes($row['nama_anggota']); ?>', '<?php echo addslashes($row['username']); ?>', '<?php echo addslashes($row['nis']); ?>', '<?php echo addslashes($row['kelas']); ?>')">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger btn-action" onclick="confirmDeleteMember(<?php echo $row['id_anggota']; ?>, '<?php echo addslashes($row['nama_anggota']); ?>')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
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

    <!-- Add Member Modal -->
    <div class="modal fade" id="addMemberModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Anggota Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="anggota.php" id="addMemberForm">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama" class="form-label">Nama Lengkap *</label>
                                <input type="text" class="form-control" id="nama" name="nama" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="username" class="form-label">Username *</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password *</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nis" class="form-label">NIS</label>
                                <input type="text" class="form-control" id="nis" name="nis">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="kelas" class="form-label">Kelas</label>
                                <input type="text" class="form-control" id="kelas" name="kelas">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="add" class="btn btn-primary">Tambah Anggota</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Member Modal -->
    <div class="modal fade" id="editMemberModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Anggota</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="anggota.php" id="editMemberForm">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_nama" class="form-label">Nama Lengkap *</label>
                                <input type="text" class="form-control" id="edit_nama" name="nama" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_username" class="form-label">Username *</label>
                                <input type="text" class="form-control" id="edit_username" name="username" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="edit_password" class="form-label">Password Baru (kosongkan jika tidak diubah)</label>
                            <input type="password" class="form-control" id="edit_password" name="password">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_nis" class="form-label">NIS</label>
                                <input type="text" class="form-control" id="edit_nis" name="nis">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_kelas" class="form-label">Kelas</label>
                                <input type="text" class="form-control" id="edit_kelas" name="kelas">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="edit" class="btn btn-primary">Update Anggota</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Member Modal -->
    <div class="modal fade" id="deleteMemberModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus Anggota</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus anggota "<span id="delete_member_name"></span>"?</p>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Anggota yang dihapus tidak dapat dikembalikan.
                    </div>
                </div>
                <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <form method="POST" action="anggota.php" style="display: inline;">
                            <input type="hidden" id="delete_id" name="id">
                            <button type="submit" name="delete" class="btn btn-danger">Hapus Anggota</button>
                        </form>
                    </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../views/common.js?v=3"></script>
    <script>
        function editMember(id, nama, username, nis, kelas) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_username').value = username;
            document.getElementById('edit_nis').value = nis;
            document.getElementById('edit_kelas').value = kelas;
            document.getElementById('edit_password').value = '';

            new bootstrap.Modal(document.getElementById('editMemberModal')).show();
        }

        function confirmDeleteMember(id, nama) {
            document.getElementById('delete_id').value = id;
            document.getElementById('delete_member_name').textContent = nama;

            new bootstrap.Modal(document.getElementById('deleteMemberModal')).show();
        }

        // FASE 2: Real-time Search dengan debounce
        document.addEventListener('DOMContentLoaded', function() {
            // Setup real-time search
            setupRealtimeSearch('search', 'membersTableBody', async function(query) {
                const response = await fetch('anggota.php?ajax=search&q=' + encodeURIComponent(query));
                return await response.text();
            }, {
                debounceTime: 500,
                loadingText: 'Mencari anggota...'
            });

            // Setup sortable table
            setupSortableTable('membersTable', {
                saveState: true,
                onSort: function(column, order) {
                    console.log('Sorted by:', column, order);
                }
            });

            // Show toast notification setelah operasi CRUD berhasil
            <?php if ($message): ?>
                showToast({
                    message: '<?php echo addslashes($message); ?>',
                    type: '<?php echo $message_type; ?>',
                    position: 'top-right',
                    duration: 4000,
                    showProgress: true
                });
            <?php endif; ?>
        });
    </script>
</body>
</html>
