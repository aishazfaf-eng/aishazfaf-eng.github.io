<?php
error_reporting(E_ALL);

// Menampilkan error ke layar (browser)
ini_set('display_errors', 1);

// Menampilkan error yang terjadi saat startup (misal: salah ketik di php.ini)
ini_set('display_startup_errors', 1);
session_start();
include '../config.php';

if (!is_siswa()) {
    redirect('../index.php');
}

$pageTitle = 'Riwayat Peminjaman - Sistem Perpustakaan';

// Fungsi: Mendapatkan ID anggota yang sedang login
$id_anggota = $_SESSION['user_id'];

// Fungsi: Menangani filter status peminjaman
$status_filter = isset($_GET['status']) ? clean_input($_GET['status']) : '';

// Fungsi: Query untuk mendapatkan riwayat peminjaman siswa
// Konsep: Mengambil semua peminjaman siswa dengan filter status
if ($status_filter == 'dipinjam') {
    $query = "
        SELECT 
            tp.id_transaksi,
            b.judul_buku,
            b.pengarang,
            tp.tgl_pinjam,
            tp.tgl_kembali,
            tpr.tgl_dikembalikan,
            tpr.denda
        FROM transaksi_pinjaman tp
        JOIN buku b ON tp.id_buku = b.id_buku
        LEFT JOIN transaksi_pengembalian tpr ON tp.id_transaksi = tpr.id_transaksi
        WHERE tp.id_anggota = $id_anggota
        AND tpr.id_transaksi IS NULL
        ORDER BY tp.tgl_pinjam DESC
    ";
} elseif ($status_filter == 'dikembalikan') {
    $query = "
        SELECT 
            tp.id_transaksi,
            b.judul_buku,
            b.pengarang,
            tp.tgl_pinjam,
            tp.tgl_kembali,
            tpr.tgl_dikembalikan,
            tpr.denda
        FROM transaksi_pinjaman tp
        JOIN buku b ON tp.id_buku = b.id_buku
        JOIN transaksi_pengembalian tpr ON tp.id_transaksi = tpr.id_transaksi
        WHERE tp.id_anggota = $id_anggota
        ORDER BY tp.tgl_pinjam DESC
    ";
} else {
    $query = "
        SELECT 
            tp.id_transaksi,
            b.judul_buku,
            b.pengarang,
            tp.tgl_pinjam,
            tp.tgl_kembali,
            tpr.tgl_dikembalikan,
            tpr.denda
        FROM transaksi_pinjaman tp
        JOIN buku b ON tp.id_buku = b.id_buku
        LEFT JOIN transaksi_pengembalian tpr ON tp.id_transaksi = tpr.id_transaksi
        WHERE tp.id_anggota = $id_anggota
        ORDER BY tp.tgl_pinjam DESC
    ";
}

$result = mysqli_query($conn, $query);

// Fungsi: Query untuk statistik riwayat peminjaman
$query_statistik = "
    SELECT 
        COUNT(*) as total_peminjaman,
        (SELECT COUNT(*) FROM transaksi_pinjaman 
         WHERE id_anggota = $id_anggota 
         AND id_transaksi NOT IN (SELECT id_transaksi FROM transaksi_pengembalian)) as total_dipinjam,
        (SELECT COUNT(*) FROM transaksi_pinjaman tp
         JOIN transaksi_pengembalian tpr ON tp.id_transaksi = tpr.id_transaksi
         WHERE tp.id_anggota = $id_anggota) as total_dikembalikan,
        (SELECT COALESCE(SUM(denda), 0) FROM transaksi_pengembalian tpr2
         JOIN transaksi_pinjaman tp2 ON tpr2.id_transaksi = tp2.id_transaksi
         WHERE tp2.id_anggota = $id_anggota) as total_denda
";
$result_statistik = mysqli_query($conn, $query_statistik);
$statistik = mysqli_fetch_assoc($result_statistik);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../views/siswa.css?v=4" rel="stylesheet">
    <style>
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-dipinjam {
            background-color: rgba(255, 193, 7, 0.2);
            color: #ffc107;
        }
        .status-dikembalikan {
            background-color: rgba(25, 135, 84, 0.2);
            color: #198754;
        }
        .stat-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .bg-primary-light {
            background-color: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
        }
        .bg-warning-light {
            background-color: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }
        .bg-success-light {
            background-color: rgba(25, 135, 84, 0.1);
            color: #198754;
        }
        .bg-danger-light {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'includes/sidebar.php'; ?>

            <div class="col-md-9 col-lg-10 px-4 content-area">
                <?php include 'includes/header.php'; ?>

                <div class="page-header">
                    <h2 class="page-title"><i class="fas fa-history me-2"></i>Riwayat Peminjaman</h2>
                    <p class="text-muted">Daftar buku yang pernah Anda pinjam dan statusnya</p>
                </div>

                <!-- Statistik Ringkas -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-primary-light me-3">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Total Peminjaman</h6>
                                    <h4 class="mb-0"><?php echo number_format($statistik['total_peminjaman']); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-warning-light me-3">
                                    <i class="fas fa-hand-holding"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Sedang Dipinjam</h6>
                                    <h4 class="mb-0"><?php echo number_format($statistik['total_dipinjam']); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-success-light me-3">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Sudah Dikembalikan</h6>
                                    <h4 class="mb-0"><?php echo number_format($statistik['total_dikembalikan']); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-danger-light me-3">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Total Denda</h6>
                                    <h4 class="mb-0 text-danger"><?php echo format_rupiah($statistik['total_denda']); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Status -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="" class="row g-3">
                            <div class="col-md-6">
                                <label for="status" class="form-label">Filter Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">Semua</option>
                                    <option value="dipinjam" <?php echo $status_filter == 'dipinjam' ? 'selected' : ''; ?>>
                                        Sedang Dipinjam
                                    </option>
                                    <option value="dikembalikan" <?php echo $status_filter == 'dikembalikan' ? 'selected' : ''; ?>>
                                        Sudah Dikembalikan
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-2"></i>Filter
                                </button>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <?php if (!empty($status_filter)): ?>
                                    <a href="riwayat.php" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Reset
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabel Riwayat Peminjaman -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Buku</th>
                                        <th>Pengarang</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Batas Kembali</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Denda</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (mysqli_num_rows($result) > 0) {
                                        $no = 1;
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            // Fungsi: Menentukan status peminjaman
                                            // Konsep: Status berdasarkan keberadaan tanggal pengembalian
                                            $status = $row['tgl_dikembalikan'] ? 'Dikembalikan' : 'Dipinjam';
                                            $status_class = $status == 'Dipinjam' ? 'status-dipinjam' : 'status-dikembalikan';
                                            
                                            // Fungsi: Memformat tanggal untuk tampilan
                                            // Konsep: Mengubah format database ke format Indonesia
                                            $tgl_pinjam = date('d/m/Y', strtotime($row['tgl_pinjam']));
                                            $tgl_kembali = date('d/m/Y', strtotime($row['tgl_kembali']));
                                            $tgl_dikembalikan = $row['tgl_dikembalikan'] ? date('d/m/Y', strtotime($row['tgl_dikembalikan'])) : '-';
                                            
                                            // Fungsi: Menentukan apakah terlambat
                                            // Konsep: Membandingkan tanggal kembali dengan hari ini
                                            $is_late = false;
                                            $denda_display = '-';
                                            if ($status == 'Dipinjam') {
                                                $tgl_kembali_datetime = new DateTime($row['tgl_kembali']);
                                                $today = new DateTime();
                                                $is_late = $today > $tgl_kembali_datetime;
                                                if ($is_late) {
                                                    $denda_info = hitung_denda($row['tgl_kembali']);
                                                    $denda_display = '<span class="text-danger">Est. ' . format_rupiah($denda_info['denda']) . '</span>';
                                                }
                                            } else {
                                                if ($row['denda'] > 0) {
                                                    $denda_display = '<span class="text-danger fw-bold">' . format_rupiah($row['denda']) . '</span>';
                                                } else {
                                                    $denda_display = '<span class="text-success">-</span>';
                                                }
                                            }
                                            
                                            $row_class = $is_late ? 'table-warning' : '';
                                            ?>
                                            <tr class="<?php echo $row_class; ?>">
                                                <td><?php echo $no++; ?></td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($row['judul_buku']); ?></strong>
                                                    <?php if ($is_late): ?>
                                                        <br><small class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i>Terlambat!</small>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($row['pengarang']); ?></td>
                                                <td><?php echo $tgl_pinjam; ?></td>
                                                <td><?php echo $tgl_kembali; ?></td>
                                                <td><?php echo $tgl_dikembalikan; ?></td>
                                                <td><?php echo $denda_display; ?></td>
                                                <td>
                                                    <span class="status-badge <?php echo $status_class; ?>">
                                                        <?php echo $status; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">
                                                <i class="fas fa-inbox fa-2x mb-2"></i>
                                                <p class="mb-0">Anda belum pernah meminjam buku</p>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Informasi Penting -->
                <div class="alert alert-info mt-4">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Informasi:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Batas waktu peminjaman adalah 7 hari sejak tanggal pinjam</li>
                        <li>Pastikan mengembalikan buku tepat waktu untuk menghindari denda</li>
                        <li>Anda dapat meminjam maksimal 5 buku secara bersamaan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../views/common.js?v=2"></script>
</body>
</html>