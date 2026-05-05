<?php
// Tampilkan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Memulai sesi
session_start();

// Koneksi dan helper
include '../config.php';

// Proteksi akses siswa
if (!is_siswa()) {
    redirect('../index.php');
}

$pageTitle = 'Kembalikan Buku';
$message = '';
$message_type = '';

// --- LOGIKA PROSES PENGEMBALIAN ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_pinjam'])) {
    $id_pinjam = (int)$_POST['id_pinjam'];

    // 1. Cek status di tabel transaksi_pinjaman (id_pinjam)
    $query = "SELECT tp.*, b.judul_buku FROM transaksi_pinjaman tp 
              JOIN buku b ON tp.id_buku = b.id_buku 
              WHERE tp.id_pinjam = $id_pinjam AND tp.status = 'dipinjam'";
    
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $peminjaman = mysqli_fetch_assoc($result);
        $id_buku = $peminjaman['id_buku'];
        $tanggal_dikembalikan = date('Y-m-d');
        
        $denda_info = hitung_denda($peminjaman['tgl_kembali'], $tanggal_dikembalikan);
        $denda = $denda_info['denda'];
        $hari_terlambat = $denda_info['hari_terlambat'];

        mysqli_begin_transaction($conn);

        try {
            // A. Update status di tabel transaksi_pinjaman
            mysqli_query($conn, "UPDATE transaksi_pinjaman SET status = 'kembali' WHERE id_pinjam = $id_pinjam") 
            or throw new Exception("Gagal Update Pinjam: " . mysqli_error($conn));

            // B. Simpan riwayat ke transaksi_pengembalian 
            // Menggunakan 'id_transaksi' sesuai field yang kamu sebutkan sebelumnya
            mysqli_query($conn, "INSERT INTO transaksi_pengembalian (id_transaksi, tgl_dikembalikan, denda) VALUES ($id_pinjam, '$tanggal_dikembalikan', $denda)") 
            or throw new Exception("Gagal Insert Pengembalian: " . mysqli_error($conn));

            // C. Update stok buku
            mysqli_query($conn, "UPDATE buku SET jumlah_buku = jumlah_buku + 1 WHERE id_buku = $id_buku") 
            or throw new Exception("Gagal Update Stok: " . mysqli_error($conn));

            mysqli_commit($conn);
            
            $message = 'Buku "' . $peminjaman['judul_buku'] . '" berhasil dikembalikan!';
            if ($denda > 0) {
                $message .= ' Denda: ' . format_rupiah($denda) . ' (' . $hari_terlambat . ' hari).';
            }
            $message_type = 'success';
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $message = $e->getMessage();
            $message_type = 'danger';
        }
    }
}

// Ambil data buku yang sedang dipinjam
$user_id = (int)$_SESSION['user_id'];
$query_peminjaman = "SELECT tp.*, b.judul_buku, b.pengarang 
                    FROM transaksi_pinjaman tp
                    JOIN buku b ON tp.id_buku = b.id_buku
                    WHERE tp.id_anggota = $user_id AND tp.status = 'dipinjam'
                    ORDER BY tp.tgl_kembali ASC";

$result_peminjaman = mysqli_query($conn, $query_peminjaman) or die(mysqli_error($conn));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Sistem Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../views/siswa.css?v=<?php echo time(); ?>" rel="stylesheet">
    <style>
        .return-card { transition: all 0.3s ease; border: none; border-radius: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .return-card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        .container-content { padding: 20px 0; }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <?php include 'includes/sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <?php include 'includes/header.php'; ?>

                <div class="container-content mt-4">
                    <div class="mb-4">
                        <h2 class="fw-bold text-dark"><i class="fas fa-undo-alt me-2 text-primary"></i>Kembalikan Buku</h2>
                        <p class="text-muted">Kelola pengembalian buku pinjaman Anda.</p>
                    </div>

                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show border-0 shadow-sm" role="alert">
                            <?php echo $message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <?php if (mysqli_num_rows($result_peminjaman) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result_peminjaman)): 
                                $denda_info = hitung_denda($row['tgl_kembali']);
                                $is_late = $denda_info['hari_terlambat'] > 0;
                                $modalId = "modalReturn" . $row['id_pinjam'];
                            ?>
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="card return-card h-100 <?php echo $is_late ? 'border-start border-danger border-5' : 'border-start border-primary border-5'; ?>">
                                        <div class="card-body d-flex flex-column">
                                            <h5 class="card-title fw-bold mb-3"><?php echo htmlspecialchars($row['judul_buku']); ?></h5>
                                            
                                            <div class="info-list mb-3 flex-grow-1 small">
                                                <div class="mb-1 text-muted"><i class="fas fa-calendar-alt me-2"></i>Batas: <?php echo date('d M Y', strtotime($row['tgl_kembali'])); ?></div>
                                                <div class="fw-bold <?php echo $is_late ? 'text-danger' : 'text-success'; ?>">
                                                    <i class="fas fa-info-circle me-2"></i>Status: <?php echo ucfirst($row['status']); ?>
                                                </div>
                                            </div>

                                            <button type="button" class="btn <?php echo $is_late ? 'btn-danger' : 'btn-primary'; ?> w-100 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#<?php echo $modalId; ?>">
                                                <i class="fas fa-undo me-2"></i>Kembalikan
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal fade" id="<?php echo $modalId; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header <?php echo $is_late ? 'bg-danger text-white' : 'bg-primary text-white'; ?>">
                                                <h5 class="modal-title">Konfirmasi</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center p-4">
                                                <p>Kembalikan buku <strong>"<?php echo htmlspecialchars($row['judul_buku']); ?>"</strong>?</p>
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <form method="POST" action="">
                                                    <input type="hidden" name="id_pinjam" value="<?php echo $row['id_pinjam']; ?>">
                                                    <button type="submit" class="btn <?php echo $is_late ? 'btn-danger' : 'btn-primary'; ?> px-4 fw-bold">Ya, Kembalikan</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="col-12 text-center py-5">
                                <h4 class="text-muted opacity-50">Tidak ada pinjaman aktif.</h4>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>