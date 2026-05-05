<?php
session_start();
include '../config.php';

if (!is_admin()) {
redirect('../login.php');
}

// Pastikan kolom cover_image tersedia di tabel buku
$coverColumnCheck = mysqli_query($conn, "SHOW COLUMNS FROM buku LIKE 'cover_image'");
if ($coverColumnCheck && mysqli_num_rows($coverColumnCheck) === 0) {
    mysqli_query($conn, "ALTER TABLE buku ADD COLUMN cover_image VARCHAR(255) DEFAULT NULL AFTER sinopsis");
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $judul_buku = clean_input($_POST['judul_buku']);
        $pengarang = clean_input($_POST['pengarang']);
        $penerbit = clean_input($_POST['penerbit']);
        $tahun_terbit = clean_input($_POST['tahun_terbit']);
        $jumlah_buku = (int)$_POST['jumlah_buku'];
        $sinopsis = clean_input($_POST['sinopsis'] ?? '');
        $cover_image_path = null;

        if (!empty($_FILES['cover_image']['name'])) {
            $uploadDir = __DIR__ . '/../uploads/covers/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileInfo = pathinfo($_FILES['cover_image']['name']);
            $extension = strtolower($fileInfo['extension'] ?? '');
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array($extension, $allowed)) {
                $newFileName = uniqid('cover_') . '.' . $extension;
                $targetPath = $uploadDir . $newFileName;
                if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $targetPath)) {
                    $cover_image_path = 'uploads/covers/' . $newFileName;
                }
            }
        }

        $query = "INSERT INTO buku (judul_buku, pengarang, penerbit, tahun_terbit, jumlah_buku, sinopsis, status, cover_image)
                  VALUES ('$judul_buku', '$pengarang', '$penerbit', '$tahun_terbit', $jumlah_buku, '$sinopsis', 'tersedia', " . ($cover_image_path ? "'" . $cover_image_path . "'" : 'NULL') . ")";

        if (mysqli_query($conn, $query)) {
            $message = 'Buku berhasil ditambahkan!';
            $message_type = 'success';
        } else {
            $message = 'Gagal menambahkan buku: ' . mysqli_error($conn);
            $message_type = 'danger';
        }

    } elseif (isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $judul_buku = clean_input($_POST['judul_buku']);
        $pengarang = clean_input($_POST['pengarang']);
        $penerbit = clean_input($_POST['penerbit']);
        $tahun_terbit = clean_input($_POST['tahun_terbit']);
        $jumlah_buku = (int)$_POST['jumlah_buku'];
        $sinopsis = clean_input($_POST['sinopsis'] ?? '');
        $cover_image_path = null;

        $currentCover = null;
        $existingCoverQuery = mysqli_query($conn, "SELECT cover_image FROM buku WHERE id_buku=$id");
        if ($existingCoverQuery && mysqli_num_rows($existingCoverQuery) > 0) {
            $currentCover = mysqli_fetch_assoc($existingCoverQuery)['cover_image'];
        }

        if (!empty($_FILES['cover_image']['name'])) {
            $uploadDir = __DIR__ . '/../uploads/covers/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileInfo = pathinfo($_FILES['cover_image']['name']);
            $extension = strtolower($fileInfo['extension'] ?? '');
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array($extension, $allowed)) {
                $newFileName = uniqid('cover_', true) . '.' . $extension; // Tambah more_entropy
                $targetPath = $uploadDir . $newFileName;
                if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $targetPath)) {
                    $cover_image_path = 'uploads/covers/' . $newFileName;
                    // Hapus cover lama jika ada
                    if ($currentCover && file_exists(__DIR__ . '/../' . $currentCover)) {
                        if (!unlink(__DIR__ . '/../' . $currentCover)) {
                            // Log error tapi jangan hentikan proses
                            error_log("Gagal menghapus cover lama: " . __DIR__ . '/../' . $currentCover);
                        }
                    }
                } else {
                    $message = 'Gagal mengupload gambar cover.';
                    $message_type = 'danger';
                }
            } else {
                $message = 'Format gambar tidak didukung. Gunakan jpg, jpeg, png, atau gif.';
                $message_type = 'danger';
            }
        }

        $coverSql = '';
        if ($cover_image_path) {
            $coverSql = ", cover_image='$cover_image_path'";
        }

        $query = "UPDATE buku SET judul_buku='$judul_buku', pengarang='$pengarang', penerbit='$penerbit',
                  tahun_terbit='$tahun_terbit', jumlah_buku=$jumlah_buku, sinopsis='$sinopsis'" . $coverSql . " WHERE id_buku=$id";

        if (mysqli_query($conn, $query)) {
            $message = 'Buku berhasil diupdate!';
            $message_type = 'success';
        } else {
            $message = 'Gagal mengupdate buku: ' . mysqli_error($conn);
            $message_type = 'danger';
        }

    } elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        $check_query = "SELECT COUNT(*) as total FROM transaksi_pinjaman WHERE id_buku=$id AND status='Dipinjam'";
        $check_result = mysqli_query($conn, $check_query);
        $check_row = mysqli_fetch_assoc($check_result);

        if ($check_row['total'] > 0) {
            $message = 'Buku tidak dapat dihapus karena sedang dipinjam!';
            $message_type = 'warning';
        } else {
            $query = "DELETE FROM buku WHERE id_buku=$id";
            if (mysqli_query($conn, $query)) {
                $message = 'Buku berhasil dihapus!';
                $message_type = 'success';
            } else {
                $message = 'Gagal menghapus buku: ' . mysqli_error($conn);
                $message_type = 'danger';
            }
        }
    }
}

$search = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = clean_input($_GET['search']);
    $query = "SELECT * FROM buku WHERE judul_buku LIKE '%$search%' OR pengarang LIKE '%$search%' OR penerbit LIKE '%$search%' ORDER BY judul_buku ASC";
} else {
    $query = "SELECT * FROM buku ORDER BY judul_buku ASC";
}
$result = mysqli_query($conn, $query);

if (isset($_GET['ajax']) && $_GET['ajax'] == 'search') {
    $searchTerm = isset($_GET['q']) ? clean_input($_GET['q']) : '';
    $ajaxQuery = !empty($searchTerm) ? 
        "SELECT * FROM buku WHERE judul_buku LIKE '%$searchTerm%' OR pengarang LIKE '%$searchTerm%' OR penerbit LIKE '%$searchTerm%' ORDER BY judul_buku ASC"
        : "SELECT * FROM buku ORDER BY judul_buku ASC";

    $ajaxResult = mysqli_query($conn, $ajaxQuery);
    $html = '';
    while ($row = mysqli_fetch_assoc($ajaxResult)) {
        $html .= '<tr>';
        $html .= '<td>' . $row['id_buku'] . '</td>';
        $html .= '<td>' . htmlspecialchars($row['judul_buku']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['pengarang']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['penerbit']) . '</td>';
        $html .= '<td>' . $row['tahun_terbit'] . '</td>';
        $html .= '<td>' . $row['jumlah_buku'] . '</td>';
        $html .= '<td><span class="badge bg-' . ($row['jumlah_buku'] > 0 ? 'success' : 'danger') . '">' . $row['jumlah_buku'] . '</span></td>';
        $html .= '<td>';
        $html .= '<button class="btn btn-sm btn-warning btn-action" onclick="editBook(' . $row['id_buku'] . ', \'' . addslashes($row['judul_buku']) . '\', \'' . addslashes($row['pengarang']) . '\', \'' . addslashes($row['penerbit']) . '\', \'' . $row['tahun_terbit'] . '\', ' . $row['jumlah_buku'] . ')"><i class="fas fa-edit"></i></button> ';
        $html .= '<button class="btn btn-sm btn-danger btn-action" onclick="confirmDeleteBook(' . $row['id_buku'] . ', \'' . addslashes($row['judul_buku']) . '\')"><i class="fas fa-trash"></i></button>';
        $html .= '</td></tr>';
    }
    echo $html;
    exit;
}

$pageTitle = 'Kelola Buku';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $pageTitle; ?> - Sistem Perpustakaan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<link href="../views/admin.css?v=5" rel="stylesheet">

<style>
/* MODAL MODERN */
.modal-content { border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,0.2); border:none;}
.modal-header { background:linear-gradient(135deg, #4e73df, #224abe); color:white; border-radius:15px 15px 0 0;}
.modal-title { font-weight:600; }
.modal-body input { border-radius:10px; padding:10px; }
.modal-footer { border-top:none; }
.modal.fade .modal-dialog { transform:scale(0.9); transition:0.3s ease; }
.modal.show .modal-dialog { transform:scale(1);}
.btn-primary, .btn-danger { border-radius:10px; }
</style>

</head>
<body>
<div class="container-fluid">
<div class="row">
<?php include 'includes/sidebar.php'; ?>
<?php include 'includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBookModal">
<i class="fas fa-plus me-2"></i>Tambah Buku
</button>
</div>

<?php if ($message): ?>
<div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show">
<?php echo $message; ?>
<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card mb-3">
<div class="card-body">
<form method="GET" action="" class="row g-3">
<div class="col-md-8">
<label for="search" class="form-label">Cari Buku</label>
<input type="text" class="form-control" id="search" name="search" placeholder="Judul, Penulis, atau Penerbit" value="<?php echo htmlspecialchars($search); ?>">
</div>
<div class="col-md-4 d-flex align-items-end">
<button type="submit" class="btn btn-primary me-2"><i class="fas fa-search me-2"></i>Cari</button>
<?php if (!empty($search)): ?>
<a href="buku.php" class="btn btn-secondary"><i class="fas fa-times me-2"></i>Reset</a>
<?php endif; ?>
</div>
</form>
</div>
</div>

<div class="card">
<div class="card-body table-responsive">
<table class="table table-hover" id="booksTable">
<thead>
<tr>
<th>ID</th>
<th>Cover</th>
<th>Judul</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Jumlah</th>
<th>Tersedia</th>
<th>Aksi</th>
</tr>
</thead>
<tbody id="booksTableBody">
<?php while ($row = mysqli_fetch_assoc($result)): ?>
<tr>
<td><?php echo $row['id_buku']; ?></td>
<td>
    <?php if (!empty($row['cover_image'])): ?>
        <img src="../<?php echo htmlspecialchars($row['cover_image']); ?>?t=<?php echo time(); ?>" alt="Cover <?php echo htmlspecialchars($row['judul_buku']); ?>" style="height:60px; width:auto; border-radius:6px; object-fit:cover;">
    <?php else: ?>
        <span class="text-muted">Tidak ada</span>
    <?php endif; ?>
</td>
<td><?php echo $row['judul_buku']; ?></td>
<td><?php echo $row['pengarang']; ?></td>
<td><?php echo $row['penerbit']; ?></td>
<td><?php echo $row['tahun_terbit']; ?></td>
<td><?php echo $row['jumlah_buku']; ?></td>
<td><span class="badge bg-<?php echo $row['jumlah_buku']>0?'success':'danger'; ?>"><?php echo $row['jumlah_buku']; ?></span></td>
<td>
<button class="btn btn-sm btn-warning" onclick="editBook(<?php echo $row['id_buku']; ?>,'<?php echo addslashes($row['judul_buku']); ?>','<?php echo addslashes($row['pengarang']); ?>','<?php echo addslashes($row['penerbit']); ?>','<?php echo $row['tahun_terbit']; ?>',<?php echo $row['jumlah_buku']; ?>,'<?php echo addslashes($row['cover_image']); ?>','<?php echo addslashes($row['sinopsis']); ?>')"><i class="fas fa-edit"></i></button>
<button class="btn btn-sm btn-danger" onclick="confirmDeleteBook(<?php echo $row['id_buku']; ?>,'<?php echo addslashes($row['judul_buku']); ?>')"><i class="fas fa-trash"></i></button>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>

</div></div></div>

<!-- MODAL ADD -->
<div class="modal fade" id="addBookModal">
<div class="modal-dialog">
<form method="POST" enctype="multipart/form-data" class="modal-content">
<div class="modal-header">
<h5 class="modal-title"><i class="fas fa-book me-2"></i>Tambah Buku</h5>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<label>Judul Buku</label><input name="judul_buku" class="form-control mb-2" required>
<label>Pengarang</label><input name="pengarang" class="form-control mb-2" required>
<label>Penerbit</label><input name="penerbit" class="form-control mb-2">
 <div class="row">
<div class="col-md-6"><label>Tahun</label><input name="tahun_terbit" type="number" class="form-control mb-2"></div>
<div class="col-md-6"><label>Jumlah</label><input name="jumlah_buku" type="number" class="form-control mb-2"></div>
</div>
<label class="mt-2"><strong>Sinopsis Buku (Opsional)</strong></label>
<textarea name="sinopsis" class="form-control mb-3" rows="4" placeholder="Masukkan sinopsis singkat tentang buku ini..."></textarea>
<label class="form-label"><strong>Cover Buku</strong> <small class="text-muted">(jpg, jpeg, png, gif)</small></label>
<input type="file" name="cover_image" accept="image/*" class="form-control mb-3">
</div>
<div class="modal-footer">
<button type="submit" name="add" class="btn btn-primary w-100"><i class="fas fa-save me-2"></i>Simpan Buku</button>
</div>
</form>
</div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="editBookModal">
<div class="modal-dialog">
<form method="POST" enctype="multipart/form-data" class="modal-content">
<div class="modal-header">
<h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Buku</h5>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<input type="hidden" id="edit_id" name="id">
<label>Judul Buku</label><input id="edit_judul" name="judul_buku" class="form-control mb-2">
<label>Pengarang</label><input id="edit_pengarang" name="pengarang" class="form-control mb-2">
<label>Penerbit</label><input id="edit_penerbit" name="penerbit" class="form-control mb-2">
<div class="row">
<div class="col-md-6"><label>Tahun</label><input id="edit_tahun" name="tahun_terbit" type="number" class="form-control mb-2"></div>
<div class="col-md-6"><label>Jumlah</label><input id="edit_jumlah" name="jumlah_buku" type="number" class="form-control mb-2"></div>
</div>
<label class="mt-2"><strong>Sinopsis Buku (Opsional)</strong></label>
<textarea id="edit_sinopsis" name="sinopsis" class="form-control mb-3" rows="4" placeholder="Masukkan sinopsis singkat tentang buku ini..."></textarea>
<div id="currentCoverPreview" class="mb-3"></div>
<label class="form-label"><strong>Ganti Cover Buku</strong> <small class="text-muted">(jpg, jpeg, png, gif)</small></label>
<input type="file" name="cover_image" accept="image/*" class="form-control mb-3" id="edit_cover_image">
<div id="newCoverPreview" class="mb-3" style="display: none;">
    <label class="form-label">Preview Cover Baru</label>
    <div><img id="newCoverImg" src="" alt="Preview cover baru" style="max-height:120px; max-width:100%; border-radius:8px;"></div>
</div>
</div>
<div class="modal-footer">
<button type="submit" name="edit" class="btn btn-primary w-100"><i class="fas fa-check me-2"></i>Update Buku</button>
</div>
</form>
</div>
</div>

<!-- MODAL DELETE -->
<div class="modal fade" id="deleteBookModal">
<div class="modal-dialog modal-dialog-centered">
<form method="POST" class="modal-content">
<div class="modal-header bg-danger text-white">
<h5 class="modal-title"><i class="fas fa-trash me-2"></i>Hapus Buku</h5>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body text-center">
<p>Yakin ingin menghapus:</p>
<h5 id="delete_book_title" class="text-danger"></h5>
<input type="hidden" id="delete_id" name="id">
</div>
<div class="modal-footer d-flex">
<button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">Batal</button>
<button type="submit" name="delete" class="btn btn-danger w-50">Hapus</button>
</div>
</form>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editBook(id, judul, pengarang, penerbit, tahun, jumlah, cover, sinopsis){
    document.getElementById('edit_id').value=id;
    document.getElementById('edit_judul').value=judul;
    document.getElementById('edit_pengarang').value=pengarang;
    document.getElementById('edit_penerbit').value=penerbit;
    document.getElementById('edit_tahun').value=tahun;
    document.getElementById('edit_jumlah').value=jumlah;
    document.getElementById('edit_sinopsis').value=sinopsis;
    const coverPreview = document.getElementById('currentCoverPreview');
    if (cover) {
        const timestamp = new Date().getTime();
        coverPreview.innerHTML = '<label class="form-label">Cover Saat Ini</label><div><img src="../' + cover + '?t=' + timestamp + '" alt="Cover saat ini" style="max-height:120px; max-width:100%; border-radius:8px;"></div>';
    } else {
        coverPreview.innerHTML = '<div class="text-muted">Tidak ada cover tersimpan.</div>';
    }
    // Reset new cover preview
    document.getElementById('newCoverPreview').style.display = 'none';
    document.getElementById('edit_cover_image').value = '';
    new bootstrap.Modal(document.getElementById('editBookModal')).show();
}

function confirmDeleteBook(id, judul){
document.getElementById('delete_id').value=id;

// Preview gambar baru yang dipilih
document.getElementById('edit_cover_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('newCoverImg').src = e.target.result;
            document.getElementById('newCoverPreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        document.getElementById('newCoverPreview').style.display = 'none';
    }
});
document.getElementById('delete_book_title').textContent=judul;
new bootstrap.Modal(document.getElementById('deleteBookModal')).show();
}
</script>
</body>
</html>