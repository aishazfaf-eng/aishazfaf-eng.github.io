<?php
// Fungsi: Memulai sesi untuk menyimpan data pengguna selama navigasi.
session_start();

// Fungsi: Menyertakan file konfigurasi yang berisi koneksi database dan fungsi helper.
include '../config.php';

// Fungsi: Memeriksa apakah pengguna adalah siswa.
if (!is_siswa()) {
    redirect('../index.php');
}

// Set page title
$pageTitle = 'Dashboard Siswa';
$user_id = $_SESSION['user_id'];

// 1. Query Statistik Dasar
$query_total_pinjam = "SELECT COUNT(*) as total FROM transaksi_pinjaman WHERE id_anggota = $user_id";
$result_total = mysqli_query($conn, $query_total_pinjam);
$total_pinjam = mysqli_fetch_assoc($result_total)['total'];

$query_dipinjam = "SELECT COUNT(*) as total FROM transaksi_pinjaman WHERE id_anggota = $user_id AND status='dipinjam'";
$result_dipinjam = mysqli_query($conn, $query_dipinjam);
$total_dipinjam = mysqli_fetch_assoc($result_dipinjam)['total'];

$query_terlambat = "SELECT COUNT(*) as total FROM transaksi_pinjaman WHERE id_anggota = $user_id AND status='dipinjam' AND tgl_kembali < CURDATE()";
$result_terlambat = mysqli_query($conn, $query_terlambat);
$total_terlambat = mysqli_fetch_assoc($result_terlambat)['total'];

// 2. Query Total Denda (FIXED: Menggunakan id_pinjam sebagai penghubung)
$query_denda = "SELECT SUM(tp.denda) as total_denda 
                FROM transaksi_pengembalian tp
                JOIN transaksi_pinjaman p ON tp.id_transaksi = p.id_pinjam
                WHERE p.id_anggota = $user_id";
$result_denda = mysqli_query($conn, $query_denda);
$total_denda = mysqli_fetch_assoc($result_denda)['total_denda'] ?? 0;

// 3. Query Aktivitas Terbaru (Limit 5)
$query_peminjaman = "SELECT p.*, b.judul_buku, b.pengarang FROM transaksi_pinjaman p
                     JOIN buku b ON p.id_buku = b.id_buku
                     WHERE p.id_anggota = $user_id
                     ORDER BY p.tgl_pinjam DESC LIMIT 5";
$result_peminjaman = mysqli_query($conn, $query_peminjaman);

// 4. Query Riwayat Lengkap + Data Denda (FIXED: Menggunakan id_pinjam sebagai penghubung)
$query_riwayat_lengkap = "SELECT p.*, b.judul_buku, b.pengarang, tp.denda, tp.tgl_dikembalikan 
                         FROM transaksi_pinjaman p
                         JOIN buku b ON p.id_buku = b.id_buku
                         LEFT JOIN transaksi_pengembalian tp ON p.id_pinjam = tp.id_transaksi
                         WHERE p.id_anggota = $user_id
                         ORDER BY p.tgl_pinjam DESC";
$result_riwayat_lengkap = mysqli_query($conn, $query_riwayat_lengkap);

// Konfigurasi Batas Pinjam
$batas_maksimal = 3;
$persentase_peminjaman = ($total_dipinjam / $batas_maksimal) * 100;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Sistem Perpustakaan</title>
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../views/siswa.css?v=4" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'includes/sidebar.php'; ?>
            
            <main class="col-md-10 ms-sm-auto px-md-4">
                <?php include 'includes/header.php'; ?>

                <div class="row mb-4" id="statsCards">
                    <div class="col-md-3 mb-3">
                        <div class="stat-card stat-card-primary">
                            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-book fa-2x"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value"><?php echo $total_pinjam; ?></div>
                                <div class="stat-label">Total Pinjam</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="stat-card stat-card-success">
                            <div class="stat-icon bg-success bg-opacity-10 text-success">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value"><?php echo $total_dipinjam; ?></div>
                                <div class="stat-label">Sedang Dipinjam</div>
                                <div class="progress mt-2" style="height: 5px;">
                                    <div class="progress-bar bg-success" style="width: <?php echo min($persentase_peminjaman, 100); ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="stat-card stat-card-danger">
                            <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value"><?php echo $total_terlambat; ?></div>
                                <div class="stat-label">Terlambat</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="stat-card" style="border-left: 4px solid #ffc107;">
                            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-money-bill-wave fa-2x"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value">Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></div>
                                <div class="stat-label">Total Denda</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-history me-2 text-primary"></i>Aktivitas Terbaru</h5>
                                <a href="peminjaman.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>Buku</th>
                                                <th>Tgl Pinjam</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (mysqli_num_rows($result_peminjaman) > 0): ?>
                                                <?php while ($row = mysqli_fetch_assoc($result_peminjaman)): ?>
                                                <tr>
                                                    <td>
                                                        <span class="fw-bold d-block"><?php echo $row['judul_buku']; ?></span>
                                                        <small class="text-muted"><?php echo $row['pengarang']; ?></small>
                                                    </td>
                                                    <td><?php echo date('d/m/Y', strtotime($row['tgl_pinjam'])); ?></td>
                                                    <td>
                                                        <?php 
                                                            $status = $row['status'];
                                                            $class = ($status == 'dipinjam') ? 'bg-warning text-dark' : 'bg-success';
                                                            if ($status == 'dipinjam' && strtotime($row['tgl_kembali']) < time()) {
                                                                $status = 'terlambat';
                                                                $class = 'bg-danger';
                                                            }
                                                        ?>
                                                        <span class="badge <?php echo $class; ?>"><?php echo ucfirst($status); ?></span>
                                                    </td>
                                                </tr>
                                                <?php endwhile; ?>
                                            <?php else: ?>
                                                <tr><td colspan="3" class="text-center">Tidak ada aktivitas.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="fas fa-bolt me-2 text-warning"></i>Aksi Cepat</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="peminjaman.php" class="btn btn-primary py-2 text-start">
                                        <i class="fas fa-search me-2"></i> Cari & Pinjam Buku
                                    </a>
                                    <a href="pengembalian.php" class="btn btn-outline-secondary py-2 text-start">
                                        <i class="fas fa-undo me-2"></i> Prosedur Kembali
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-list me-2 text-success"></i>Riwayat Peminjaman & Denda</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Judul Buku</th>
                                        <th>Tgl Pinjam</th>
                                        <th>Tgl Kembali (Plan)</th>
                                        <th>Tgl Dikembalikan</th>
                                        <th>Denda</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($result_riwayat_lengkap) > 0): ?>
                                        <?php while ($row = mysqli_fetch_assoc($result_riwayat_lengkap)): ?>
                                        <tr>
                                            <td><?php echo $row['judul_buku']; ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($row['tgl_pinjam'])); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($row['tgl_kembali'])); ?></td>
                                            <td><?php echo $row['tgl_dikembalikan'] ? date('d/m/Y H:i', strtotime($row['tgl_dikembalikan'])) : '-'; ?></td>
                                            <td class="text-danger fw-bold">
                                                <?php echo ($row['denda'] > 0) ? 'Rp '.number_format($row['denda'], 0, ',', '.') : '-'; ?>
                                            </td>
                                            <td>
                                                <?php 
                                                    $status = $row['status'];
                                                    $badge = ($status == 'dipinjam') ? "bg-warning text-dark" : "bg-success";
                                                ?>
                                                <span class="badge <?php echo $badge; ?>"><?php echo ucfirst($status); ?></span>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="6" class="text-center">Belum ada riwayat.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>