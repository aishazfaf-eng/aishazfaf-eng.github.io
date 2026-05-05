<?php
// Fitur Laporan Sistem Perpustakaan
// Menampilkan laporan statistik peminjaman, buku terpopuler, dan anggota aktif

session_start();
include '../config.php';

if (!is_admin()) {
redirect('../login.php');
}

$pageTitle = 'Laporan - Sistem Perpustakaan';

// Fungsi: Mendapatkan rentang tanggal untuk filter laporan
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : 0;
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : date('Y');

// Fungsi: Query untuk laporan peminjaman bulanan
// Konsep: Menghitung total peminjaman per bulan berdasarkan filter
$query_peminjaman_bulanan = "
    SELECT 
        DATE_FORMAT(tgl_pinjam, '%Y-%m') as periode,
        DATE_FORMAT(tgl_pinjam, '%M %Y') as nama_periode,
        COUNT(*) as total_peminjaman,
        COUNT(DISTINCT id_anggota) as total_anggota
    FROM transaksi_pinjaman
    WHERE YEAR(tgl_pinjam) = $tahun
    " . ($bulan > 0 ? "AND MONTH(tgl_pinjam) = $bulan" : "") . "
    GROUP BY DATE_FORMAT(tgl_pinjam, '%Y-%m'), DATE_FORMAT(tgl_pinjam, '%M %Y')
    ORDER BY periode ASC
";
$result_peminjaman_bulanan = mysqli_query($conn, $query_peminjaman_bulanan);

// Fungsi: Query untuk laporan buku terpopuler
// Konsep: Menghitung buku yang paling sering dipinjam
$query_buku_populer = "
    SELECT 
        b.id_buku,
        b.judul_buku,
        b.pengarang,
        COUNT(tp.id_transaksi) as total_dipinjam,
        b.jumlah_buku
    FROM buku b
    LEFT JOIN transaksi_pinjaman tp ON b.id_buku = tp.id_buku
    " . ($bulan > 0 ? "WHERE YEAR(tp.tgl_pinjam) = $tahun AND MONTH(tp.tgl_pinjam) = $bulan" : "WHERE YEAR(tp.tgl_pinjam) = $tahun") . "
    GROUP BY b.id_buku, b.judul_buku, b.pengarang, b.jumlah_buku
    HAVING total_dipinjam > 0
    ORDER BY total_dipinjam DESC
    LIMIT 10
";
$result_buku_populer = mysqli_query($conn, $query_buku_populer);

// Fungsi: Query untuk semua buku (untuk cetak laporan buku)
$query_semua_buku = "
    SELECT 
        b.id_buku as kode_buku,
        b.judul_buku,
        b.pengarang,
        b.penerbit,
        b.tahun_terbit,
        b.jumlah_buku,
        COUNT(tp.id_transaksi) as total_dipinjam
    FROM buku b
    LEFT JOIN transaksi_pinjaman tp ON b.id_buku = tp.id_buku
    GROUP BY b.id_buku, b.judul_buku, b.pengarang, b.penerbit, b.tahun_terbit, b.jumlah_buku
    ORDER BY b.judul_buku ASC
";
$result_semua_buku = mysqli_query($conn, $query_semua_buku);

// Fungsi: Query untuk laporan anggota paling aktif
// Konsep: Menghitung anggota yang paling sering meminjam
$query_anggota_aktif = "
    SELECT 
        a.id_anggota,
        a.nama_anggota,
        a.nis,
        a.kelas,
        COUNT(tp.id_transaksi) as total_peminjaman
    FROM anggota a
    LEFT JOIN transaksi_pinjaman tp ON a.id_anggota = tp.id_anggota
    " . ($bulan > 0 ? "WHERE YEAR(tp.tgl_pinjam) = $tahun AND MONTH(tp.tgl_pinjam) = $bulan" : "WHERE YEAR(tp.tgl_pinjam) = $tahun") . "
    GROUP BY a.id_anggota, a.nama_anggota, a.nis, a.kelas
    HAVING total_peminjaman > 0
    ORDER BY total_peminjaman DESC
    LIMIT 10
";
$result_anggota_aktif = mysqli_query($conn, $query_anggota_aktif);

// Fungsi: Query untuk statistik umum
$query_statistik_parts = [
    "(SELECT COUNT(*) FROM buku) as total_buku",
    "(SELECT COUNT(*) FROM anggota) as total_anggota",
    "(SELECT COUNT(*) FROM transaksi_pinjaman WHERE YEAR(tgl_pinjam) = $tahun) as total_peminjaman_tahun"
];

if ($bulan > 0) {
    $query_statistik_parts[] = "(SELECT COUNT(*) FROM transaksi_pinjaman WHERE YEAR(tgl_pinjam) = $tahun AND MONTH(tgl_pinjam) = $bulan) as total_peminjaman_bulan";
} else {
    $query_statistik_parts[] = "0 as total_peminjaman_bulan";
}

$query_statistik_parts[] = "(SELECT COUNT(*) FROM transaksi_pinjaman WHERE id_transaksi NOT IN (SELECT id_transaksi FROM transaksi_pengembalian)) as total_buku_dipinjam";

$query_statistik = "SELECT " . implode(", ", $query_statistik_parts);
$result_statistik = mysqli_query($conn, $query_statistik);
$statistik = mysqli_fetch_assoc($result_statistik);

// Query untuk total denda
$query_total_denda_laporan = "
    SELECT COALESCE(SUM(tp2.denda), 0) as total_denda
    FROM transaksi_pengembalian tp2
    JOIN transaksi_pinjaman tp ON tp2.id_transaksi = tp.id_transaksi
    WHERE YEAR(tp2.tgl_dikembalikan) = $tahun
    " . ($bulan > 0 ? "AND MONTH(tp2.tgl_dikembalikan) = $bulan" : "") . "
";
$result_total_denda_laporan = mysqli_query($conn, $query_total_denda_laporan);
$total_denda_laporan = mysqli_fetch_assoc($result_total_denda_laporan)['total_denda'];

// Query untuk detail denda per siswa
$query_denda_detail = "
    SELECT 
        a.nama_anggota,
        a.kelas,
        b.judul_buku,
        tp.tgl_pinjam,
        tp.tgl_kembali,
        tp2.tgl_dikembalikan,
        tp2.denda,
        DATEDIFF(tp2.tgl_dikembalikan, tp.tgl_kembali) as hari_terlambat
    FROM transaksi_pengembalian tp2
    JOIN transaksi_pinjaman tp ON tp2.id_transaksi = tp.id_transaksi
    JOIN anggota a ON tp.id_anggota = a.id_anggota
    JOIN buku b ON tp.id_buku = b.id_buku
    WHERE tp2.denda > 0 AND YEAR(tp2.tgl_dikembalikan) = $tahun
    " . ($bulan > 0 ? "AND MONTH(tp2.tgl_dikembalikan) = $bulan" : "") . "
    ORDER BY tp2.tgl_dikembalikan DESC
";
$result_denda_detail = mysqli_query($conn, $query_denda_detail);

// Fungsi: Query untuk laporan pengembalian bulanan
$query_pengembalian_bulanan = "
    SELECT 
        DATE_FORMAT(tgl_dikembalikan, '%Y-%m') as periode,
        DATE_FORMAT(tgl_dikembalikan, '%M %Y') as nama_periode,
        COUNT(*) as total_pengembalian
    FROM transaksi_pengembalian
    WHERE YEAR(tgl_dikembalikan) = $tahun
    " . ($bulan > 0 ? "AND MONTH(tgl_dikembalikan) = $bulan" : "") . "
    GROUP BY DATE_FORMAT(tgl_dikembalikan, '%Y-%m'), DATE_FORMAT(tgl_dikembalikan, '%M %Y')
    ORDER BY periode ASC
";
$result_pengembalian_bulanan = mysqli_query($conn, $query_pengembalian_bulanan);

// Query untuk laporan buku per kategori (penerbit)
$query_buku_kategori = "
    SELECT 
        penerbit,
        COUNT(*) as total_buku,
        SUM(jumlah_buku) as total_stok,
        ROUND(AVG(jumlah_buku), 1) as rata_stok
    FROM buku 
    GROUP BY penerbit 
    ORDER BY total_buku DESC
";
$result_buku_kategori = mysqli_query($conn, $query_buku_kategori);

// Query untuk laporan peminjaman per kategori (penerbit)
$query_peminjaman_kategori = "
    SELECT 
        b.penerbit,
        COUNT(tp.id_transaksi) as total_peminjaman,
        COUNT(DISTINCT b.id_buku) as buku_unik
    FROM buku b
    LEFT JOIN transaksi_pinjaman tp ON b.id_buku = tp.id_buku
    " . ($bulan > 0 ? "WHERE YEAR(tp.tgl_pinjam) = $tahun AND MONTH(tp.tgl_pinjam) = $bulan" : "WHERE YEAR(tp.tgl_pinjam) = $tahun") . "
    GROUP BY b.penerbit
    HAVING total_peminjaman > 0
    ORDER BY total_peminjaman DESC
";
$result_peminjaman_kategori = mysqli_query($conn, $query_peminjaman_kategori);
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../views/admin.css?v=4" rel="stylesheet">
    <style>
        .stat-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .bg-primary-light {
            background-color: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
        }
        .bg-success-light {
            background-color: rgba(25, 135, 84, 0.1);
            color: #198754;
        }
        .bg-warning-light {
            background-color: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }
        .bg-info-light {
            background-color: rgba(13, 202, 240, 0.1);
            color: #0dcaf0;
        }
        .bg-danger-light {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }
        .report-section {
            margin-bottom: 30px;
        }
        .report-title {
            border-left: 4px solid #0d6efd;
            padding-left: 15px;
            margin-bottom: 20px;
            font-weight: 600;
            color: #333;
        }
         @media print {
             body * {
                 visibility: hidden;
             }
             #report-print-area, #report-print-area * {
                 visibility: visible;
             }
             #report-print-area {
                 position: absolute;
                 left: 0;
                 top: 0;
                 width: 100%;
                 padding: 20px;
             }
             .no-print {
                 display: none !important;
             }
             .page-header {
                 margin-bottom: 30px;
                 page-break-after: avoid;
             }
             .report-section {
                 page-break-inside: avoid;
                 margin-bottom: 40px;
             }
             .card {
                 box-shadow: none !important;
                 border: 1px solid #000 !important;
                 page-break-inside: avoid;
             }
             .report-title {
                 border-left: 4px solid #000;
                 padding-left: 15px;
                 margin-bottom: 20px;
                 font-weight: 600;
                 color: #000;
                 page-break-after: avoid;
             }
             .stat-card {
                 box-shadow: none !important;
                 border: 1px solid #000 !important;
                 page-break-inside: avoid;
             }
             .table {
                 font-size: 11px;
                 page-break-inside: auto;
             }
             .table thead {
                 page-break-inside: avoid;
                 page-break-after: avoid;
             }
             .table tbody tr {
                 page-break-inside: avoid;
                 page-break-after: auto;
             }
             .badge {
                 border: 1px solid #000;
                 color: #000 !important;
                 background: none !important;
             }
             .bg-primary-light,
             .bg-success-light,
             .bg-warning-light,
             .bg-info-light,
             .bg-danger-light {
                 background: none !important;
                 border: 1px solid #ccc;
                 color: #000 !important;
             }
             .stat-icon {
                 border: 1px solid #000;
                 background: none !important;
                 color: #000 !important;
             }
             h2.page-title,
             h4.report-title {
                 page-break-after: avoid;
             }
             /* Ensure proper page margins */
             @page {
                 margin: 1cm;
             }
         }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'includes/sidebar.php'; ?>

            <div class="col-md-9 col-lg-10 px-4 content-area">
                <?php include 'includes/header.php'; ?>

                <div id="report-print-area">
                <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
                    <div>
                        <h2 class="page-title"><i class="fas fa-chart-bar me-2"></i>Laporan Statistik</h2>
                        <p class="text-muted">Ringkasan statistik peminjaman dan pengembalian buku</p>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="button" class="btn btn-outline-primary" onclick="printBukuReports()">
                            <i class="fas fa-book me-2"></i>Cetak Laporan Buku
                        </button>
                        <button type="button" class="btn btn-outline-success" onclick="printPeminjamReports()">
                            <i class="fas fa-users me-2"></i>Cetak Laporan Peminjam
                        </button>
                        <button type="button" class="btn btn-primary" onclick="window.print();">
                            <i class="fas fa-file-pdf me-2"></i>Cetak Semua
                        </button>
                    </div>
                </div>

                <!-- Filter Tahun -->
                <div class="card mb-4 no-print">
                    <div class="card-body">
                        <form method="GET" action="" class="row g-3">
                            <div class="col-md-3">
                                <label for="tahun" class="form-label">Tahun</label>
                                <select class="form-select" id="tahun" name="tahun">
                                    <?php
                                    for ($y = date('Y'); $y >= date('Y') - 5; $y--) {
                                        $selected = ($y == $tahun) ? 'selected' : '';
                                        echo "<option value='$y' $selected>$y</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="bulan" class="form-label">Bulan</label>
                                <select class="form-select" id="bulan" name="bulan">
                                    <option value="0" <?php echo $bulan == 0 ? 'selected' : ''; ?>>Semua Bulan</option>
                                    <option value="1" <?php echo $bulan == 1 ? 'selected' : ''; ?>>Januari</option>
                                    <option value="2" <?php echo $bulan == 2 ? 'selected' : ''; ?>>Februari</option>
                                    <option value="3" <?php echo $bulan == 3 ? 'selected' : ''; ?>>Maret</option>
                                    <option value="4" <?php echo $bulan == 4 ? 'selected' : ''; ?>>April</option>
                                    <option value="5" <?php echo $bulan == 5 ? 'selected' : ''; ?>>Mei</option>
                                    <option value="6" <?php echo $bulan == 6 ? 'selected' : ''; ?>>Juni</option>
                                    <option value="7" <?php echo $bulan == 7 ? 'selected' : ''; ?>>Juli</option>
                                    <option value="8" <?php echo $bulan == 8 ? 'selected' : ''; ?>>Agustus</option>
                                    <option value="9" <?php echo $bulan == 9 ? 'selected' : ''; ?>>September</option>
                                    <option value="10" <?php echo $bulan == 10 ? 'selected' : ''; ?>>Oktober</option>
                                    <option value="11" <?php echo $bulan == 11 ? 'selected' : ''; ?>>November</option>
                                    <option value="12" <?php echo $bulan == 12 ? 'selected' : ''; ?>>Desember</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-2"></i>Filter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Statistik Ringkas -->
                <div class="row mb-4">
                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card stat-card h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-primary-light me-3">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Total Buku</h6>
                                    <h4 class="mb-0"><?php echo number_format($statistik['total_buku']); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card stat-card h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-success-light me-3">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Total Anggota</h6>
                                    <h4 class="mb-0"><?php echo number_format($statistik['total_anggota']); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card stat-card h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-warning-light me-3">
                                    <i class="fas fa-exchange-alt"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Peminjaman <?php echo $tahun; ?></h6>
                                    <h4 class="mb-0"><?php echo number_format($statistik['total_peminjaman_tahun']); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card stat-card h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-danger-light me-3">
                                    <i class="fas fa-hand-holding"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Buku Dipinjam</h6>
                                    <h4 class="mb-0"><?php echo number_format($statistik['total_buku_dipinjam']); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card stat-card h-100">
                            <div class="card-body d-flex align-items-center">
                                <div class="stat-icon bg-info-light me-3">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div>
                                    <h6 class="text-muted mb-1">Total Denda</h6>
                                    <h4 class="mb-0"><?php echo format_rupiah($total_denda_laporan); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                 <!-- Laporan Peminjaman Bulanan -->
                 <div class="report-section" id="peminjaman-bulanan-section">
                     <h4 class="report-title">Laporan Peminjaman Bulanan <?php echo $tahun; ?></h4>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Periode</th>
                                            <th>Total Peminjaman</th>
                                            <th>Total Anggota</th>
                                            <th>Rata-rata per Anggota</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (mysqli_num_rows($result_peminjaman_bulanan) > 0) {
                                            while ($row = mysqli_fetch_assoc($result_peminjaman_bulanan)) {
                                                $rata_rata = $row['total_anggota'] > 0 ? round($row['total_peminjaman'] / $row['total_anggota'], 2) : 0;
                                                ?>
                                                <tr>
                                                    <td><?php echo $row['nama_periode']; ?></td>
                                                    <td>
                                                        <span class="badge bg-primary"><?php echo number_format($row['total_peminjaman']); ?></span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info"><?php echo number_format($row['total_anggota']); ?></span>
                                                    </td>
                                                    <td><?php echo $rata_rata; ?></td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">
                                                    <i class="fas fa-inbox me-2"></i>Tidak ada data peminjaman pada tahun <?php echo $tahun; ?>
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
                </div>

                 <!-- Laporan Pengembalian Bulanan -->
                 <div class="report-section" id="pengembalian-bulanan-section">
                     <h4 class="report-title">Laporan Pengembalian Bulanan <?php echo $tahun; ?></h4>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Periode</th>
                                            <th>Total Pengembalian</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (mysqli_num_rows($result_pengembalian_bulanan) > 0) {
                                            while ($row = mysqli_fetch_assoc($result_pengembalian_bulanan)) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $row['nama_periode']; ?></td>
                                                    <td>
                                                        <span class="badge bg-success"><?php echo number_format($row['total_pengembalian']); ?></span>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="2" class="text-center text-muted">
                                                    <i class="fas fa-inbox me-2"></i>Tidak ada data pengembalian pada tahun <?php echo $tahun; ?>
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
                </div>

                 <!-- Laporan Buku Terpopuler -->
                 <div class="report-section print-buku-section" id="buku-terpopuler-section">
                     <h4 class="report-title">10 Buku Terpopuler</h4>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Peringkat</th>
                                            <th>Judul Buku</th>
                                            <th>Pengarang</th>
                                            <th>Total Dipinjam</th>
                                            <th>Stok</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $peringkat = 1;
                                        if (mysqli_num_rows($result_buku_populer) > 0) {
                                            while ($row = mysqli_fetch_assoc($result_buku_populer)) {
                                                $badge_class = 'bg-secondary';
                                                if ($peringkat == 1) $badge_class = 'bg-warning';
                                                elseif ($peringkat == 2) $badge_class = 'bg-secondary';
                                                elseif ($peringkat == 3) $badge_class = 'bg-info';
                                                ?>
                                                <tr>
                                                    <td>
                                                        <span class="badge <?php echo $badge_class; ?>"><?php echo $peringkat; ?></span>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($row['judul_buku']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['pengarang']); ?></td>
                                                    <td>
                                                        <span class="badge bg-primary"><?php echo number_format($row['total_dipinjam']); ?></span>
                                                    </td>
                                                    <td>
                                                        <span class="badge <?php echo $row['jumlah_buku'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                                            <?php echo number_format($row['jumlah_buku']); ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <?php
                                                $peringkat++;
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">
                                                    <i class="fas fa-inbox me-2"></i>Tidak ada data buku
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
                 </div>

                 <!-- Laporan Semua Buku -->
                 <div class="report-section print-buku-section" id="semua-buku-section">
                    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
                        <h4 class="report-title mb-0">Daftar Semua Buku</h4>
                        <button type="button" class="btn btn-outline-primary no-print" onclick="printSemuaBuku()">
                            <i class="fas fa-print me-1"></i>Cetak
                        </button>
                    </div>
                     <h4 class="report-title">Daftar Semua Buku</h4>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Kode Buku</th>
                                            <th>Judul Buku</th>
                                            <th>Pengarang</th>
                                            <th>Penerbit</th>
                                            <th>Tahun</th>
                                            <th>Total Dipinjam</th>
                                            <th>Stok</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (mysqli_num_rows($result_semua_buku) > 0) {
                                            while ($row = mysqli_fetch_assoc($result_semua_buku)) {
                                                ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($row['kode_buku']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['judul_buku']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['pengarang']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['penerbit']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['tahun_terbit']); ?></td>
                                                    <td>
                                                        <span class="badge bg-primary"><?php echo number_format($row['total_dipinjam']); ?></span>
                                                    </td>
                                                    <td>
                                                        <span class="badge <?php echo $row['jumlah_buku'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                                            <?php echo number_format($row['jumlah_buku']); ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="7" class="text-center text-muted">
                                                    <i class="fas fa-inbox me-2"></i>Tidak ada data buku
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
                </div>

                  <!-- Laporan Anggota Paling Aktif -->
                 <div class="report-section print-peminjam-section" id="anggota-aktif-section">
                     <h4 class="report-title">10 Anggota Paling Aktif</h4>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Peringkat</th>
                                            <th>Nama Anggota</th>
                                            <th>NIS</th>
                                            <th>Kelas</th>
                                            <th>Total Peminjaman</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $peringkat = 1;
                                        if (mysqli_num_rows($result_anggota_aktif) > 0) {
                                            while ($row = mysqli_fetch_assoc($result_anggota_aktif)) {
                                                $badge_class = 'bg-secondary';
                                                if ($peringkat == 1) $badge_class = 'bg-warning';
                                                elseif ($peringkat == 2) $badge_class = 'bg-secondary';
                                                elseif ($peringkat == 3) $badge_class = 'bg-info';
                                                ?>
                                                <tr>
                                                    <td>
                                                        <span class="badge <?php echo $badge_class; ?>"><?php echo $peringkat; ?></span>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($row['nama_anggota']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['nis']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                                                    <td>
                                                        <span class="badge bg-primary"><?php echo number_format($row['total_peminjaman']); ?></span>
                                                    </td>
                                                </tr>
                                                <?php
                                                $peringkat++;
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">
                                                    <i class="fas fa-inbox me-2"></i>Tidak ada data anggota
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
                </div>

                 <!-- Laporan Buku per Kategori (Penerbit) -->
                 <div class="report-section print-buku-section" id="buku-kategori-section">
                    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
                        <h4 class="report-title mb-0">Buku per Kategori (Penerbit)</h4>
                        <button type="button" class="btn btn-outline-primary no-print" onclick="printSection('buku-kategori-section')">
                            <i class="fas fa-print me-1"></i>Cetak
                        </button>
                    </div>
                    <h4 class="report-title">Buku per Kategori (Penerbit)</h4>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Peringkat</th>
                                            <th>Penerbit</th>
                                            <th>Total Buku</th>
                                            <th>Total Stok</th>
                                            <th>Rata-rata Stok</th>
                                            <th>% Stok</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $peringkat_kat = 1;
                                        if (mysqli_num_rows($result_buku_kategori) > 0) {
                                            while ($row = mysqli_fetch_assoc($result_buku_kategori)) {
                                                $persen_stok = $row['total_stok'] > 0 ? round(($row['rata_stok'] / $row['total_stok']) * 100, 1) : 0;
                                                $badge_persen = $persen_stok > 50 ? 'bg-success' : ($persen_stok > 20 ? 'bg-warning' : 'bg-danger');
                                                ?>
                                                <tr>
                                                    <td><span class="badge bg-info"><?php echo $peringkat_kat; ?></span></td>
                                                    <td><?php echo htmlspecialchars($row['penerbit']); ?></td>
                                                    <td><span class="badge bg-primary"><?php echo number_format($row['total_buku']); ?></span></td>
                                                    <td><span class="badge bg-success"><?php echo number_format($row['total_stok']); ?></span></td>
                                                    <td><?php echo number_format($row['rata_stok'], 1); ?></td>
                                                    <td><span class="badge <?php echo $badge_persen; ?>"><?php echo $persen_stok; ?>%</span></td>
                                                </tr>
                                                <?php
                                                $peringkat_kat++;
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="6" class="text-center text-muted">Tidak ada data buku</td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                 <!-- Laporan Denda Keterlambatan -->
                 <div class="report-section" id="denda-section">
                     <h4 class="report-title">Laporan Denda Keterlambatan <?php echo $tahun; ?></h4>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Siswa</th>
                                            <th>Kelas</th>
                                            <th>Judul Buku</th>
                                            <th>Tanggal Pinjam</th>
                                            <th>Batas Kembali</th>
                                            <th>Tanggal Dikembalikan</th>
                                            <th>Hari Terlambat</th>
                                            <th>Denda</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        if (mysqli_num_rows($result_denda_detail) > 0) {
                                            while ($row = mysqli_fetch_assoc($result_denda_detail)) {
                                                ?>
                                                <tr>
                                                    <td><?php echo $no++; ?></td>
                                                    <td><?php echo htmlspecialchars($row['nama_anggota']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['judul_buku']); ?></td>
                                                    <td><?php echo date('d/m/Y', strtotime($row['tgl_pinjam'])); ?></td>
                                                    <td><?php echo date('d/m/Y', strtotime($row['tgl_kembali'])); ?></td>
                                                    <td><?php echo date('d/m/Y', strtotime($row['tgl_dikembalikan'])); ?></td>
                                                    <td>
                                                        <span class="badge bg-danger"><?php echo $row['hari_terlambat']; ?> hari</span>
                                                    </td>
                                                    <td>
                                                        <span class="text-danger fw-bold"><?php echo format_rupiah($row['denda']); ?></span>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="9" class="text-center text-muted">
                                                    <i class="fas fa-inbox me-2"></i>Tidak ada data denda pada periode ini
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
                </div>

                 <!-- Laporan Peminjaman per Kategori (Penerbit) -->
                 <div class="report-section print-peminjam-section" id="peminjaman-kategori-section">
                    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
                        <h4 class="report-title mb-0">Peminjaman per Kategori (Penerbit)</h4>
                        <button type="button" class="btn btn-outline-primary no-print" onclick="printSection('peminjaman-kategori-section')">
                            <i class="fas fa-print me-1"></i>Cetak
                        </button>
                    </div>
                    <h4 class="report-title">Peminjaman per Kategori (Penerbit)</h4>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Peringkat</th>
                                            <th>Penerbit</th>
                                            <th>Total Peminjaman</th>
                                            <th>Buku Unik</th>
                                            <th>Rata-rata per Buku</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $peringkat_pinjam = 1;
                                        if (mysqli_num_rows($result_peminjaman_kategori) > 0) {
                                            while ($row = mysqli_fetch_assoc($result_peminjaman_kategori)) {
                                                $rata_pinjam = $row['buku_unik'] > 0 ? round($row['total_peminjaman'] / $row['buku_unik'], 1) : 0;
                                                ?>
                                                <tr>
                                                    <td><span class="badge bg-warning"><?php echo $peringkat_pinjam; ?></span></td>
                                                    <td><?php echo htmlspecialchars($row['penerbit']); ?></td>
                                                    <td><span class="badge bg-primary"><?php echo number_format($row['total_peminjaman']); ?></span></td>
                                                    <td><span class="badge bg-info"><?php echo number_format($row['buku_unik']); ?></span></td>
                                                    <td><?php echo number_format($rata_pinjam, 1); ?></td>
                                                </tr>
                                                <?php
                                                $peringkat_pinjam++;
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">Tidak ada data peminjaman per kategori</td>
                                            </tr>
                                            <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../views/common.js?v=2"></script>
</body>
</html>