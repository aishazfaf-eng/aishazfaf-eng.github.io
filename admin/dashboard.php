<?php
session_start();
include '../config.php';

if (!is_admin()) {
    redirect('../login.php');
}

// Ambil data statistik
$query_buku = "SELECT COUNT(*) as total_buku FROM buku";
$result_buku = mysqli_query($conn, $query_buku);
$total_buku = mysqli_fetch_assoc($result_buku)['total_buku'];

$query_anggota = "SELECT COUNT(*) as total_anggota FROM anggota";
$result_anggota = mysqli_query($conn, $query_anggota);
$total_anggota = mysqli_fetch_assoc($result_anggota)['total_anggota'];

$query_peminjaman = "SELECT COUNT(*) as total_peminjaman FROM transaksi_pinjaman WHERE status='Dipinjam'";
$result_peminjaman = mysqli_query($conn, $query_peminjaman);
$total_peminjaman = mysqli_fetch_assoc($result_peminjaman)['total_peminjaman'];

$query_terlambat = "SELECT COUNT(*) as total_terlambat FROM transaksi_pinjaman WHERE status='Dipinjam' AND tgl_kembali < CURDATE()";
$result_terlambat = mysqli_query($conn, $query_terlambat);
$total_terlambat = mysqli_fetch_assoc($result_terlambat)['total_terlambat'];

$query_total_denda = "SELECT COALESCE(SUM(denda), 0) as total_denda FROM transaksi_pengembalian WHERE denda > 0";
$result_total_denda = mysqli_query($conn, $query_total_denda);
$total_denda = mysqli_fetch_assoc($result_total_denda)['total_denda'];

$query_denda_bulan_ini = "SELECT COALESCE(SUM(denda), 0) as denda_bulan_ini FROM transaksi_pengembalian WHERE denda > 0 AND MONTH(tgl_dikembalikan) = MONTH(CURDATE()) AND YEAR(tgl_dikembalikan) = YEAR(CURDATE())";
$result_denda_bulan_ini = mysqli_query($conn, $query_denda_bulan_ini);
$denda_bulan_ini = mysqli_fetch_assoc($result_denda_bulan_ini)['denda_bulan_ini'];

$pageTitle = 'Dashboard Admin';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Sistem Perpustakaan</title>
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../views/admin.css?v=4" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'includes/sidebar.php'; ?>

            <?php include 'includes/header.php'; ?>

                <!-- Statistics Cards -->
                <div class="row mb-4" id="statsCards">
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                                <i class="fas fa-book fa-2x"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value"><?php echo $total_buku; ?></div>
                                <div class="stat-label">Total Buku</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-success bg-opacity-10 text-success">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value"><?php echo $total_anggota; ?></div>
                                <div class="stat-label">Total Anggota</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value"><?php echo $total_peminjaman; ?></div>
                                <div class="stat-label">Buku Dipinjam</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value"><?php echo $total_terlambat; ?></div>
                                <div class="stat-label">Buku Terlambat</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Denda Statistics -->
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-info bg-opacity-10 text-info">
                                <i class="fas fa-money-bill-wave fa-2x"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value"><?php echo format_rupiah($total_denda); ?></div>
                                <div class="stat-label">Total Denda</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-icon bg-dark bg-opacity-10 text-dark">
                                <i class="fas fa-calendar-alt fa-2x"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value"><?php echo format_rupiah($denda_bulan_ini); ?></div>
                                <div class="stat-label">Denda Bulan Ini</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-history me-2"></i>
                                    Peminjaman Terbaru
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php
                                $query_recent = "SELECT tp.*, b.judul_buku, a.nama_anggota FROM transaksi_pinjaman tp
                                                JOIN buku b ON tp.id_buku = b.id_buku
                                                JOIN anggota a ON tp.id_anggota = a.id_anggota
                                                ORDER BY tp.tgl_pinjam DESC LIMIT 5";
                                $result_recent = mysqli_query($conn, $query_recent);

                                if (mysqli_num_rows($result_recent) > 0) {
                                    while ($row = mysqli_fetch_assoc($result_recent)) {
                                        echo '<div class="d-flex justify-content-between align-items-center mb-2">';
                                        echo '<div>';
                                        echo '<small class="text-muted">' . date('d/m/Y', strtotime($row['tgl_pinjam'])) . '</small><br>';
                                        echo '<strong>' . $row['nama_anggota'] . '</strong> meminjam <em>' . $row['judul_buku'] . '</em>';
                                        echo '</div>';
                                        echo '<span class="badge bg-' . ($row['status'] == 'Dipinjam' ? 'warning' : 'success') . '">' . $row['status'] . '</span>';
                                        echo '</div>';
                                    }
                                } else {
                                    echo '<p class="text-muted mb-0">Belum ada peminjaman</p>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../views/common.js?v=3"></script>
    <script>
        // FASE 2: Demo skeleton loading saat page load
        document.addEventListener('DOMContentLoaded', function() {
            // Simulasi skeleton loading untuk demo
            const statsCards = document.getElementById('statsCards');
            if (statsCards && !sessionStorage.getItem('dashboardLoaded')) {
                // Simpan konten asli
                const originalContent = statsCards.innerHTML;
                
                // Tampilkan skeleton
                statsCards.innerHTML = `
                    <div class="col-md-3 mb-3">
                        <div class="skeleton stat-card">
                            <div class="skeleton skeleton-avatar"></div>
                            <div class="stat-content">
                                <div class="skeleton skeleton-value"></div>
                                <div class="skeleton skeleton-label"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="skeleton stat-card">
                            <div class="skeleton skeleton-avatar"></div>
                            <div class="stat-content">
                                <div class="skeleton skeleton-value"></div>
                                <div class="skeleton skeleton-label"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="skeleton stat-card">
                            <div class="skeleton skeleton-avatar"></div>
                            <div class="stat-content">
                                <div class="skeleton skeleton-value"></div>
                                <div class="skeleton skeleton-label"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="skeleton stat-card">
                            <div class="skeleton skeleton-avatar"></div>
                            <div class="stat-content">
                                <div class="skeleton skeleton-value"></div>
                                <div class="skeleton skeleton-label"></div>
                            </div>
                        </div>
                    </div>
                `;
                
                // Kembalikan konten asli setelah 1.5 detik
                setTimeout(function() {
                    statsCards.innerHTML = originalContent;
                    sessionStorage.setItem('dashboardLoaded', 'true');
                }, 1500);
            }
        });
    </script>
</body>
</html>
