<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
session_start();

include '../config.php';

if (!is_admin()) {
    redirect('../login.php');
}

$message = '';
$message_type = '';

if (!function_exists('hitung_denda')) {
    function hitung_denda($tgl_kembali) {
        $tgl_sekarang = new DateTime();
        $tgl_target = new DateTime($tgl_kembali);
        $denda = 0;
        $terlambat = 0;
        if ($tgl_sekarang > $tgl_target) {
            $selisih = $tgl_sekarang->diff($tgl_target);
            $terlambat = $selisih->days;
            $denda = $terlambat * 1000; 
        }
        return ['denda' => $denda, 'hari_terlambat' => $terlambat];
    }
}

// --- FASE 1: PROSES POST (CRUD) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update'])) {
        $id = (int)$_POST['id'];
        $t_pinjam = clean_input($_POST['tanggal_pinjam']);
        $t_kembali = clean_input($_POST['tanggal_kembali']);
        $update_query = "UPDATE transaksi_pinjaman SET tgl_pinjam = '$t_pinjam', tgl_kembali = '$t_kembali' WHERE id_pinjam = $id";
        mysqli_query($conn, $update_query);
    } 
    elseif (isset($_POST['create'])) {
        $id_a = (int)$_POST['id_anggota'];
        $id_b = (int)$_POST['id_buku'];
        $t_pinjam = clean_input($_POST['tanggal_pinjam']);
        $t_kembali = date('Y-m-d', strtotime($t_pinjam . ' + 7 days'));
        $insert_query = "INSERT INTO transaksi_pinjaman (id_anggota, id_buku, tgl_pinjam, tgl_kembali, status) VALUES ($id_a, $id_b, '$t_pinjam', '$t_kembali', 'Dipinjam')";
        if (mysqli_query($conn, $insert_query)) {
            mysqli_query($conn, "UPDATE buku SET jumlah_buku = jumlah_buku - 1 WHERE id_buku = $id_b");
        }
    }
    elseif (isset($_POST['return'])) {
        $id = (int)$_POST['id'];
        $t_skrg = date('Y-m-d');
        $q = mysqli_query($conn, "SELECT tgl_kembali, id_buku FROM transaksi_pinjaman WHERE id_pinjam = $id");
        $data = mysqli_fetch_assoc($q);
        $denda_info = hitung_denda($data['tgl_kembali']);
        if (mysqli_query($conn, "UPDATE transaksi_pinjaman SET status = 'Dikembalikan' WHERE id_pinjam = $id")) {
            mysqli_query($conn, "INSERT INTO transaksi_pengembalian (id_transaksi, tgl_dikembalikan, denda) VALUES ($id, '$t_skrg', ".$denda_info['denda'].")");
            mysqli_query($conn, "UPDATE buku SET jumlah_buku = jumlah_buku + 1 WHERE id_buku = " . $data['id_buku']);
        }
    }
    elseif (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        mysqli_query($conn, "DELETE FROM transaksi_pinjaman WHERE id_pinjam = $id");
    }
}

// --- FASE 2: AJAX ENDPOINTS (Pencarian & View) ---
if (isset($_GET['ajax'])) {
    // 1. AJAX VIEW DETAIL
    if ($_GET['ajax'] == 'view' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $q = "SELECT tp.*, a.nama_anggota, b.judul_buku, tp2.denda, tp2.tgl_dikembalikan 
              FROM transaksi_pinjaman tp 
              JOIN anggota a ON tp.id_anggota = a.id_anggota 
              JOIN buku b ON tp.id_buku = b.id_buku 
              LEFT JOIN transaksi_pengembalian tp2 ON tp.id_pinjam = tp2.id_transaksi 
              WHERE tp.id_pinjam = $id";
        $res = mysqli_query($conn, $q);
        echo json_encode(mysqli_fetch_assoc($res) ?: ["error" => "Data tidak ditemukan"]);
        exit;
    }

    // 2. AJAX SEARCH (Mengembalikan baris tabel)
    if (isset($_GET['ajax']) && $_GET['ajax'] == 'search') {
    $q = isset($_GET['q']) ? clean_input($_GET['q']) : '';
    $query = "SELECT tp.*, a.nama_anggota, a.kelas, b.judul_buku, tp2.tgl_dikembalikan, tp2.denda
              FROM transaksi_pinjaman tp
              LEFT JOIN transaksi_pengembalian tp2 ON tp.id_pinjam = tp2.id_transaksi
              JOIN anggota a ON tp.id_anggota = a.id_anggota
              JOIN buku b ON tp.id_buku = b.id_buku
              WHERE (a.nama_anggota LIKE '%$q%' OR b.judul_buku LIKE '%$q%')
              ORDER BY tp.tgl_pinjam DESC";
    $res = mysqli_query($conn, $query);
    
    $html = '';
    if (mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
            $status_badge = ($row['status'] == 'Dipinjam') ? 'bg-warning text-dark' : 'bg-success';
            
            // Logika tombol kembalikan (hanya muncul jika status masih dipinjam)
            $btn_return = ($row['status'] == 'Dipinjam') ? 
                "<button class='btn btn-sm btn-success return-btn' data-id='{$row['id_pinjam']}' data-book='".htmlspecialchars($row['judul_buku'])."' title='Kembalikan'><i class='fas fa-undo'></i></button>" : "";
            
            $html .= "<tr>
                <td>{$row['id_pinjam']}</td>
                <td>
                    <strong>".htmlspecialchars($row['nama_anggota'])."</strong><br>
                    <small class='text-muted'>".htmlspecialchars($row['kelas'])."</small>
                </td>
                <td>".htmlspecialchars($row['judul_buku'])."</td>
                <td>".date('d/m/Y', strtotime($row['tgl_pinjam']))."</td>
                <td><span class='badge $status_badge'>{$row['status']}</span></td>
                <td>
                    <div class='btn-group'>
                        <button class='btn btn-sm btn-info view-btn' data-id='{$row['id_pinjam']}' title='Lihat'><i class='fas fa-eye'></i></button>
                        <button class='btn btn-sm btn-warning edit-btn' data-id='{$row['id_pinjam']}' title='Edit'><i class='fas fa-edit'></i></button>
                        $btn_return
                        <button class='btn btn-sm btn-danger delete-btn' data-id='{$row['id_pinjam']}' data-book='".htmlspecialchars($row['judul_buku'])."' title='Hapus'><i class='fas fa-trash'></i></button>
                    </div>
                </td>
            </tr>";
        }
    } else {
        $html = "<tr><td colspan='6' class='text-center'>Data tidak ditemukan</td></tr>";
    }
    echo $html;
    exit;
}
}

// --- FASE 3: LOAD AWAL ---
$main_query = "SELECT tp.*, a.nama_anggota, a.kelas, b.judul_buku, tp2.tgl_dikembalikan, tp2.denda
               FROM transaksi_pinjaman tp
               LEFT JOIN transaksi_pengembalian tp2 ON tp.id_pinjam = tp2.id_transaksi
               JOIN anggota a ON tp.id_anggota = a.id_anggota
               JOIN buku b ON tp.id_buku = b.id_buku
               ORDER BY tp.tgl_pinjam DESC";
$result = mysqli_query($conn, $main_query);

$pageTitle = 'Kelola Peminjaman';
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'includes/sidebar.php'; ?>

            <?php include 'includes/header.php'; ?>

                <div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="" class="row g-3" id="searchForm">
            <div class="col-md-8">
                <label for="search" class="form-label">Cari Siswa atau Buku</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" id="search" name="search" 
       placeholder="Masukkan nama siswa atau judul buku..." 
       value="<?php echo htmlspecialchars($search ?? ''); ?>">
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">Cari</button>
                <?php if (!empty($search)): ?>
                    <a href="peminjaman.php" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="peminjamanTable">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Siswa</th>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="peminjamanTableBody">
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $row['id_pinjam']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['nama_anggota']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['kelas']); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($row['judul_buku']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['tgl_pinjam'])); ?></td>
                                <td>
                                    <?php if ($row['status'] == 'Dipinjam'): ?>
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Dikembalikan</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-info view-btn" data-id="<?php echo $row['id_pinjam']; ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning edit-btn" data-id="<?php echo $row['id_pinjam']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <?php if ($row['status'] == 'Dipinjam'): ?>
                                            <button class="btn btn-sm btn-success return-btn" 
                                                    data-id="<?php echo $row['id_pinjam']; ?>" 
                                                    data-book="<?php echo htmlspecialchars($row['judul_buku']); ?>">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        <?php endif; ?>
                                        <button class="btn btn-sm btn-danger delete-btn" 
                                                data-id="<?php echo $row['id_pinjam']; ?>" 
                                                data-book="<?php echo htmlspecialchars($row['judul_buku']); ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data peminjaman.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Daftar Peminjaman Siswa</h2>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                        <?php echo $message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>


                <div class="d-flex justify-content-between align-items-center mb-4">

                <!-- Biodata Table -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="peminjamanTable">
                                <thead>
                                    <tr>
                                        <th data-sort="id_transaksi">ID Peminjaman</th>
                                        <th data-sort="nama_anggota">Nama Siswa</th>
                                        <th data-sort="kelas">Kelas</th>
                                        <th data-sort="judul_buku">Judul Buku</th>
                                        <th data-sort="tgl_pinjam">Tanggal Pinjam</th>
                                        <th data-sort="tgl_kembali">Tanggal Kembali</th>
                                        <th>Tanggal Dikembalikan</th>
                                        <th data-sort="status">Status</th>
                                        <th>Denda</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="peminjamanTableBody">
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?php echo $row['id_transaksi']; ?></td>
                                            <td><?php echo $row['nama_anggota']; ?></td>
                                            <td><?php echo $row['kelas']; ?></td>
                                            <td><?php echo $row['judul_buku']; ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($row['tgl_pinjam'])); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($row['tgl_kembali'])); ?></td>
                                            <td><?php echo $row['tgl_dikembalikan'] ? date('d/m/Y', strtotime($row['tgl_dikembalikan'])) : '-'; ?></td>
                                            <td>
                                                <?php if ($row['status'] == 'Dipinjam'): ?>
                                                    <span class="badge bg-warning">Sedang Dipinjam</span>
                                                <?php elseif ($row['status'] == 'Dikembalikan'): ?>
                                                    <span class="badge bg-success">Dikembalikan</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($row['status'] == 'Dikembalikan' && $row['denda'] > 0): ?>
                                                    <span class="text-danger fw-bold"><?php echo format_rupiah($row['denda']); ?></span>
                                                <?php elseif ($row['status'] == 'Dikembalikan'): ?>
                                                    <span class="text-muted">-</span>
                                                <?php else: ?>
                                                    <?php
                                                    $estimasi = hitung_denda($row['tgl_kembali']);
                                                    if ($estimasi['denda'] > 0):
                                                    ?>
                                                        <span class="text-danger"><i class="fas fa-exclamation-circle me-1"></i>Est. <?php echo format_rupiah($estimasi['denda']); ?></span>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-info view-btn" data-id="<?php echo $row['id_transaksi']; ?>">
                                                        <i class="fas fa-eye"></i> View
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="<?php echo $row['id_transaksi']; ?>">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <?php if ($row['status'] == 'Dipinjam'): ?>
                                                        <button type="button" class="btn btn-sm btn-success return-btn" data-id="<?php echo $row['id_transaksi']; ?>" data-book="<?php echo htmlspecialchars($row['judul_buku']); ?>">
                                                            <i class="fas fa-undo"></i> Kembalikan
                                                        </button>
                                                    <?php endif; ?>
                                                    <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="<?php echo $row['id_transaksi']; ?>" data-book="<?php echo htmlspecialchars($row['judul_buku']); ?>">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </button>
                                                </div>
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

    <!-- View Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">Detail Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="viewModalBody">
                    <!-- Content will be loaded via AJAX -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="editModalBody">
                    <!-- Content will be loaded via AJAX -->
                </div>
            </div>
        </div>
    </div>

<script src="../views/common.js?v=2"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // --- FUNGSI HELPER UNTUK RE-BINDING EVENT ---
        // Ini penting agar tombol View/Edit/Delete tetap jalan SETELAH searching
        function bindActionButtons() {
            // View button click
            document.querySelectorAll('.view-btn').forEach(button => {
                button.onclick = function() { // Menggunakan .onclick agar tidak double bind
                    const id = this.getAttribute('data-id');
                    fetch(`peminjaman.php?ajax=view&id=${id}`)
                        .then(response => response.json())
                        .then(data => {
                            const modalBody = document.getElementById('viewModalBody');
                            let dendaHtml = '';
                            
                            if (data.status === 'Dikembalikan' && data.denda > 0) {
                                dendaHtml = `<div class="row mt-2"><div class="col-sm-4"><strong>Denda:</strong></div><div class="col-sm-8 text-danger fw-bold">Rp ${parseInt(data.denda).toLocaleString('id-ID')}</div></div>`;
                            } else if (data.status === 'Dipinjam') {
                                const today = new Date();
                                const due = new Date(data.tgl_kembali);
                                const diffTime = today - due;
                                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                                if (diffDays > 0) {
                                    const estDenda = diffDays * 1000; // Sesuai logika PHP (1000/hari)
                                    dendaHtml = `<div class="row mt-2"><div class="col-sm-4"><strong>Estimasi Denda:</strong></div><div class="col-sm-8 text-danger">Rp ${estDenda.toLocaleString('id-ID')} (${diffDays} hari terlambat)</div></div>`;
                                }
                            }

                            modalBody.innerHTML = `
                                <div class="row"><div class="col-sm-4"><strong>ID:</strong></div><div class="col-sm-8">${data.id_pinjam}</div></div>
                                <div class="row"><div class="col-sm-4"><strong>Nama Siswa:</strong></div><div class="col-sm-8">${data.nama_anggota}</div></div>
                                <div class="row"><div class="col-sm-4"><strong>Kelas:</strong></div><div class="col-sm-8">${data.kelas}</div></div>
                                <div class="row"><div class="col-sm-4"><strong>Judul Buku:</strong></div><div class="col-sm-8">${data.judul_buku}</div></div>
                                <div class="row"><div class="col-sm-4"><strong>Tgl Pinjam:</strong></div><div class="col-sm-8">${new Date(data.tgl_pinjam).toLocaleDateString('id-ID')}</div></div>
                                <div class="row"><div class="col-sm-4"><strong>Tgl Kembali:</strong></div><div class="col-sm-8">${new Date(data.tgl_kembali).toLocaleDateString('id-ID')}</div></div>
                                <div class="row"><div class="col-sm-4"><strong>Tgl Dikembalikan:</strong></div><div class="col-sm-8">${data.tgl_dikembalikan ? new Date(data.tgl_dikembalikan).toLocaleDateString('id-ID') : '-'}</div></div>
                                <div class="row"><div class="col-sm-4"><strong>Status:</strong></div><div class="col-sm-8">
                                    ${data.status === 'Dipinjam' ? '<span class="badge bg-warning">Sedang Dipinjam</span>' : '<span class="badge bg-success">Dikembalikan</span>'}
                                </div></div>
                                ${dendaHtml}
                            `;
                            const modal = new bootstrap.Modal(document.getElementById('viewModal'));
                            modal.show();
                        });
                };
            });

            // Edit button click
            document.querySelectorAll('.edit-btn').forEach(button => {
                button.onclick = function() {
                    const id = this.getAttribute('data-id');
                    fetch(`peminjaman.php?ajax=view&id=${id}`)
                        .then(response => response.json())
                        .then(data => {
                            const modalBody = document.getElementById('editModalBody');
                            modalBody.innerHTML = `
                                <form method="POST" action="">
                                    <input type="hidden" name="update" value="1">
                                    <input type="hidden" name="id" value="${data.id_pinjam}">
                                    <div class="mb-3">
                                        <label class="form-label">Nama Siswa</label>
                                        <input type="text" class="form-control" value="${data.nama_anggota}" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Pinjam</label>
                                        <input type="date" class="form-control" name="tanggal_pinjam" value="${data.tgl_pinjam}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Kembali</label>
                                        <input type="date" class="form-control" name="tanggal_kembali" value="${data.tgl_kembali}" required>
                                    </div>
                                    <div class="modal-footer px-0 pb-0">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            `;
                            const modal = new bootstrap.Modal(document.getElementById('editModal'));
                            modal.show();
                        });
                };
            });

            // Delete & Return button (tetap menggunakan event listener lama atau helper confirm)
            // ... (logika delete/return Anda sudah oke, pastikan data-id dan data-book terpasang di HTML PHP)
        }

        // Jalankan bind pertama kali
        bindActionButtons();

        // --- FASE 2: Setup real-time search ---
        setupRealtimeSearch('search', 'peminjamanTableBody', async function(query) {
            const response = await fetch('peminjaman.php?ajax=search&q=' + encodeURIComponent(query));
            const html = await response.text();
            
            // Setelah tabel diupdate, panggil kembali bindActionButtons
            setTimeout(bindActionButtons, 100); 
            
            return html;
        }, {
            debounceTime: 500,
            loadingText: '<tr><td colspan="6" class="text-center">Mencari peminjaman...</td></tr>'
        });

        // Setup sortable table
        setupSortableTable('peminjamanTable', {
            saveState: true
        });

        // Show toast notification
        <?php if ($message): ?>
            showToast({
                message: '<?php echo addslashes($message); ?>',
                type: '<?php echo $message_type; ?>',
                position: 'top-right',
                duration: 4000
            });
        <?php endif; ?>
    });
</script>

</body>
</html>
