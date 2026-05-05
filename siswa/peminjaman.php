<?php
// File: peminjaman.php
session_start();
include '../config.php';

// Memeriksa apakah pengguna adalah siswa
if (!is_siswa()) {
    redirect('../index.php');
}

$pageTitle = 'Pinjam Buku';
$message = '';
$message_type = '';
$user_id = $_SESSION['user_id'];

// --- LOGIKA BACKEND: PROSES PEMINJAMAN ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pinjam_buku'])) {
    $id_buku = (int)$_POST['id_buku'];
    $jumlah_diminta = isset($_POST['jumlah_pinjam']) ? (int)$_POST['jumlah_pinjam'] : 1;

    // 1. Cek stok buku di database
    $check_buku_query = "SELECT judul_buku, jumlah_buku FROM buku WHERE id_buku = $id_buku";
    $check_buku_result = mysqli_query($conn, $check_buku_query);
    $data_buku = mysqli_fetch_assoc($check_buku_result);

    if (!$data_buku || $data_buku['jumlah_buku'] < $jumlah_diminta) {
        $message = 'Stok buku tidak mencukupi untuk jumlah yang diminta!';
        $message_type = 'danger';
    } else {
        // 2. Cek batas maksimal peminjaman (Total 5 buku)
        $count_pinjam_query = "SELECT COUNT(*) as total FROM transaksi_pinjaman WHERE id_anggota = $user_id AND status = 'Dipinjam'";
        $count_pinjam_result = mysqli_query($conn, $count_pinjam_query);
        $total_pinjam = mysqli_fetch_assoc($count_pinjam_result)['total'];

        if (($total_pinjam + $jumlah_diminta) > 5) {
            $message = 'Gagal! Total peminjaman Anda akan melebihi batas maksimal (5 buku).';
            $message_type = 'warning';
        } else {
            // 3. Proses Insert
            $tanggal_pinjam = date('Y-m-d');
            $tanggal_kembali = date('Y-m-d', strtotime('+7 days'));
            $sukses_insert = true;

            for ($i = 0; $i < $jumlah_diminta; $i++) {
                $insert_query = "INSERT INTO transaksi_pinjaman (id_anggota, id_buku, tgl_pinjam, tgl_kembali, status)
                                 VALUES ($user_id, $id_buku, '$tanggal_pinjam', '$tanggal_kembali', 'Dipinjam')";
                if (!mysqli_query($conn, $insert_query)) {
                    $sukses_insert = false;
                }
            }

            if ($sukses_insert) {
                $update_query = "UPDATE buku SET jumlah_buku = jumlah_buku - $jumlah_diminta WHERE id_buku = $id_buku";
                mysqli_query($conn, $update_query);

                $message = "Berhasil meminjam $jumlah_diminta buku: " . $data_buku['judul_buku'];
                $message_type = 'success';
            } else {
                $message = 'Gagal memproses peminjaman: ' . mysqli_error($conn);
                $message_type = 'danger';
            }
        }
    }
}

// --- LOGIKA PENCARIAN & AJAX ---
$search = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = clean_input($_GET['search']);
    $query = "SELECT * FROM buku WHERE judul_buku LIKE '%$search%' OR pengarang LIKE '%$search%' OR penerbit LIKE '%$search%' ORDER BY judul_buku ASC";
} else {
    $query = "SELECT * FROM buku ORDER BY judul_buku ASC";
}
$result = mysqli_query($conn, $query);

// AJAX Endpoints
if (isset($_GET['ajax']) && $_GET['ajax'] == 'book_detail' && isset($_GET['id'])) {
    $id_buku = (int)$_GET['id'];
    $detail_query = "SELECT * FROM buku WHERE id_buku = $id_buku";
    $detail_result = mysqli_query($conn, $detail_query);
    if (mysqli_num_rows($detail_result) > 0) {
        $data = mysqli_fetch_assoc($detail_result);
        echo json_encode($data);
    }
    exit;
}

if (isset($_GET['ajax']) && $_GET['ajax'] == 'search') {
    $searchTerm = isset($_GET['q']) ? clean_input($_GET['q']) : '';
    $ajaxQuery = "SELECT * FROM buku WHERE judul_buku LIKE '%$searchTerm%' OR pengarang LIKE '%$searchTerm%' OR penerbit LIKE '%$searchTerm%' ORDER BY judul_buku ASC";
    $ajaxResult = mysqli_query($conn, $ajaxQuery);
    
    $html = '';
    if (mysqli_num_rows($ajaxResult) > 0) {
        while ($row = mysqli_fetch_assoc($ajaxResult)) {
            // Gunakan path cover_image yang tersimpan di database
            $foto = !empty($row['cover_image']) ? '../' . $row['cover_image'] : '../assets/img/no-cover.jpg';
            
            // Tentukan apakah buku bisa dipinjam
            $canBorrow = ($row['status'] == 'tersedia' && $row['jumlah_buku'] > 0);
            $availabilityText = $canBorrow ? $row['jumlah_buku'] . ' tersedia' : 'Tidak tersedia';
            $badgeClass = $canBorrow ? 'bg-success' : 'bg-secondary';
            $buttonDisabled = $canBorrow ? '' : 'disabled';
            
            $html .= '<div class="col-md-6 col-lg-4 mb-4">
                        <div class="card book-card position-relative">
                            <div class="card-image text-center" style="height:220px; overflow:hidden;">
                                <img src="'.$foto.'" style="width:100%; height:100%; object-fit:cover;">
                            </div>
                            <div class="availability-badge">
                                <span class="badge ' . $badgeClass . '"><i class="fas fa-' . ($canBorrow ? 'check' : 'times') . ' me-1"></i>' . $availabilityText . '</span>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">' . htmlspecialchars($row['judul_buku']) . '</h5>
                                <div class="mb-3 small text-muted">
                                    <strong>Penulis:</strong> ' . htmlspecialchars($row['pengarang']) . '<br>
                                    <strong>Stok:</strong> ' . $row['jumlah_buku'] . ' buku
                                </div>
                                <div class="mt-auto row g-2">
                                <div class="col-6"><button type="button" class="btn btn-info w-100 detail-btn" data-id="'.$row['id_buku'].'"><i class="fas fa-eye"></i> Detail</button></div>
                                    <div class="col-6"><button type="button" class="btn btn-success w-100 pinjam-btn" data-id="'.$row['id_buku'].'" data-judul="'.addslashes($row['judul_buku']).'" data-stok="'.$row['jumlah_buku'].'" data-status="'.$row['status'].'" ' . $buttonDisabled . '><i class="fas fa-plus"></i> Pinjam</button></div>
                                </div>
                            </div>
                        </div>
                    </div>';
        }
    } else {
        $html = '<div class="col-12 text-center py-5"><h4>Tidak ada buku ditemukan</h4></div>';
    }
    echo $html; exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Buku - Sistem Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../views/siswa.css?v=4" rel="stylesheet">
    <style>
        .modal-content { border-radius: 15px; border: none; }
        .btn-primary-custom { background-color: #63a1e2; border: none; border-radius: 8px; }
        .btn-cancel-custom { background-color: #e9ecef; border: none; border-radius: 8px; color: #333; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'includes/sidebar.php'; ?>
            <?php include 'includes/header.php'; ?>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header"><h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Aturan Baru</h6></div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2 text-success fw-bold"><i class="fas fa-check me-2"></i>Boleh meminjam buku yang sama</li>
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Maksimal total 5 buku</li>
                                <li><i class="fas fa-check me-2"></i>Lama pinjam 7 hari</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <?php
                                $status_query = "SELECT COUNT(*) as dipinjam FROM transaksi_pinjaman WHERE id_anggota = $user_id AND status = 'Dipinjam'";
                                $status_res = mysqli_query($conn, $status_query);
                                $status_data = mysqli_fetch_assoc($status_res);
                                $total_p = $status_data['dipinjam'];
                                $persen = ($total_p / 5) * 100;
                            ?>
                            <h4 class="text-warning"><?php echo $total_p; ?> / 5</h4>
                            <small class="text-muted">Buku Sedang Dipinjam</small>
                            <div class="progress mt-2" style="height: 10px;">
                                <div class="progress-bar bg-warning" style="width: <?php echo $persen; ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-10">
                            <input type="text" class="form-control" id="search" name="search" placeholder="Cari judul atau pengarang..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Cari</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row" id="booksContainer">
                <?php while ($row = mysqli_fetch_assoc($result)): 
                    // Gunakan path cover_image yang tersimpan di database
                    $foto_cover = !empty($row['cover_image']) ? '../' . $row['cover_image'] : '../assets/img/no-cover.jpg';
                    
                    // Tentukan apakah buku bisa dipinjam
                    $canBorrow = ($row['status'] == 'tersedia' && $row['jumlah_buku'] > 0);
                    $availabilityText = $canBorrow ? $row['jumlah_buku'] . ' tersedia' : 'Tidak tersedia';
                    $badgeClass = $canBorrow ? 'bg-success' : 'bg-secondary';
                    $buttonDisabled = $canBorrow ? '' : 'disabled';
                ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card book-card h-100">
                            <div class="card-image text-center bg-light" style="height: 220px; overflow: hidden;">
                                <img src="<?php echo $foto_cover; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div class="availability-badge">
                                <span class="badge <?php echo $badgeClass; ?>"><i class="fas fa-<?php echo $canBorrow ? 'check' : 'times'; ?> me-1"></i><?php echo $availabilityText; ?></span>
                            </div>
                            
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold"><?php echo htmlspecialchars($row['judul_buku']); ?></h5>
                                <p class="small text-muted mb-3">Penulis: <?php echo htmlspecialchars($row['pengarang']); ?></p>
                                <div class="mt-auto row g-2">
            <div class="col-6"><button type="button" class="btn btn-info w-100 detail-btn" data-id="<?php echo $row['id_buku']; ?>"><i class="fas fa-eye"></i> Detail</button></div>
                                    <div class="col-6">
                                        <button type="button" class="btn btn-success w-100 pinjam-btn" data-id="<?php echo $row['id_buku']; ?>" data-judul="<?php echo addslashes($row['judul_buku']); ?>" data-stok="<?php echo $row['jumlah_buku']; ?>" data-status="<?php echo $row['status']; ?>" <?php echo $buttonDisabled; ?>>Pinjam</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalPinjamBaru" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2 text-primary"></i>Pinjam Buku</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="pinjam_buku" value="1">
                        <input type="hidden" name="id_buku" id="id_buku_modal">
                        
                        <div class="mb-3">
                            <label class="text-muted small">Judul Buku</label>
                            <h5 id="judul_buku_modal" class="fw-bold text-dark"></h5>
                        </div>

                        <div class="row mb-3 text-center">
                            <div class="col-6 border-end">
                                <label class="text-muted small d-block">Stok Tersedia</label>
                                <span id="stok_modal" class="fw-bold text-success">0</span> buku
                            </div>
                            <div class="col-6">
                                <label class="text-muted small d-block">Status Buku</label>
                                <span id="status_modal" class="badge bg-success">Tersedia</span>
                            </div>
                        </div>

                        <div class="mb-3 p-3 bg-light rounded">
                            <label class="text-muted small d-block mb-1">Jatuh Tempo Pengembalian</label>
                            <i class="fas fa-calendar-check me-2 text-primary"></i>
                            <strong><?php echo date('d/m/Y', strtotime('+7 days')); ?></strong> 
                            <span class="text-muted small">(7 Hari)</span>
                        </div>

                        <div class="mb-2">
                            <label class="form-label fw-bold">Jumlah Buku yang Dipinjam <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_pinjam" id="input_qty" class="form-control form-control-lg" value="1" min="1" required>
                            <div class="form-text mt-2 text-muted small">
                                <i class="fas fa-info-circle me-1"></i> Anda dapat meminjam hingga sisa kuota Anda.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-cancel-custom px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary-custom px-4 text-white">Ya, Pinjam Buku</button>
                    </div>
                </form>
            </div>
    </div>
</div>

    <div class="modal fade" id="bookDetailModal" tabindex="-1" aria-labelledby="bookDetailLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content shadow">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="bookDetailLabel">
                        <i class="fas fa-book me-2 text-info"></i>Detail Buku
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="bookDetailBody"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../views/common.js"></script>
    <script>
        function confirmPinjamBuku(id, judul, stok, status) {
            if (status !== 'tersedia' || stok <= 0) {
                alert('Buku ini tidak tersedia untuk dipinjam.');
                return;
            }

            document.getElementById('id_buku_modal').value = id;
            document.getElementById('judul_buku_modal').innerText = judul;
            document.getElementById('stok_modal').innerText = stok;
            document.getElementById('status_modal').innerText = status === 'tersedia' ? 'Tersedia' : 'Tidak Tersedia';
            document.getElementById('status_modal').className = 'badge ' + (status === 'tersedia' ? 'bg-success' : 'bg-secondary');

            const pinjamanAktif = <?php echo $total_p; ?>;
            const sisaKuota = 5 - pinjamanAktif;

            const inputQty = document.getElementById('input_qty');
            inputQty.max = Math.min(stok, sisaKuota);
            if (inputQty.value > inputQty.max) {
                inputQty.value = inputQty.max;
            }

            if (sisaKuota <= 0) {
                alert('Batas peminjaman Anda sudah penuh!');
                return;
            }

            const myModal = new bootstrap.Modal(document.getElementById('modalPinjamBaru'));
            myModal.show();
        }

        async function showBookDetail(id) {
            try {
                const response = await fetch(`?ajax=book_detail&id=${id}`);
                const data = await response.json();

                if (data) {
                    const coverDetail = data.cover_image ? `../${data.cover_image}` : '../assets/img/no-cover.jpg';
                    const modalBody = document.getElementById('bookDetailBody');

                    modalBody.innerHTML = `
                        <div class="row mb-4">
                            <div class="col-md-4 text-center">
                                <div class="book-cover mb-3">
                                    <img src="${coverDetail}" class="img-fluid rounded" style="max-height:250px;">
                                </div>
                                <h4 class="fw-bold">${data.judul_buku}</h4>
                                <p class="text-muted mb-1">Oleh ${data.pengarang}</p>
                                <span class="badge ${data.status === 'tersedia' ? 'bg-success' : 'bg-secondary'} fs-6">${data.status === 'tersedia' ? data.jumlah_buku + ' tersedia' : 'Tidak tersedia'}</span>
                            </div>
                            <div class="col-md-8">
                                <table class="table table-borderless">
                                    <tr><td><strong>Penerbit:</strong></td><td>${data.penerbit || '-'}</td></tr>
                                    <tr><td><strong>Tahun:</strong></td><td>${data.tahun_terbit || '-'}</td></tr>
                                    <tr><td><strong>ISBN:</strong></td><td>${data.isbn || '-'}</td></tr>
                                    <tr><td><strong>Status:</strong></td><td><span class="badge ${data.status === 'tersedia' ? 'bg-success' : 'bg-secondary'}">${data.status}</span></td></tr>
                                </table>
                                ${data.sinopsis ? `
                                <div class="mt-4 p-3 bg-light rounded">
                                    <h6 class="fw-bold mb-2"><i class="fas fa-quote-left me-2 text-primary"></i>Sinopsis</h6>
                                    <p class="text-muted mb-0">${data.sinopsis}</p>
                                </div>` : ''}
                            </div>
                        </div>
                        <div class="mt-3 text-center">
                            <button class="btn btn-success me-2" onclick="confirmPinjamBuku(${data.id_buku}, '${data.judul_buku.replace(/'/g, "\\'")}', ${data.jumlah_buku}, '${data.status}')">
                                <i class="fas fa-plus me-1"></i> Pinjam Buku Ini
                            </button>
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    `;

                    const modal = new bootstrap.Modal(document.getElementById('bookDetailModal'));
                    modal.show();
                }
            } catch (error) {
                if (typeof showToast === 'function') {
                    showToast('Gagal memuat detail buku: ' + error.message, 'danger');
                } else {
                    alert('Gagal memuat detail buku.');
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            function attachButtonListeners() {
                document.querySelectorAll('.detail-btn').forEach(btn => {
                    btn.removeEventListener('click', btn._detailHandler);
                    btn._detailHandler = function() {
                        showBookDetail(this.dataset.id);
                    };
                    btn.addEventListener('click', btn._detailHandler);
                });

                document.querySelectorAll('.pinjam-btn').forEach(btn => {
                    btn.removeEventListener('click', btn._borrowHandler);
                    btn._borrowHandler = function() {
                        confirmPinjamBuku(this.dataset.id, this.dataset.judul, parseInt(this.dataset.stok), this.dataset.status);
                    };
                    btn.addEventListener('click', btn._borrowHandler);
                });
            }

            attachButtonListeners();

            setupRealtimeSearch('search', 'booksContainer', async function(query) {
                const response = await fetch(`?ajax=search&q=${encodeURIComponent(query)}`);
                const html = await response.text();
                document.getElementById('booksContainer').innerHTML = html;
                attachButtonListeners();
                return html;
            }, {
                debounceTime: 500,
                loadingText: 'Mencari buku...'
            });
        });

        <?php if ($message): ?>
            if (typeof showToast === 'function') {
                showToast("<?php echo addslashes($message); ?>", '<?php echo $message_type; ?>');
            } else {
                alert("<?php echo addslashes($message); ?>");
            }
        <?php endif; ?>
    </script>
</body>
</html>