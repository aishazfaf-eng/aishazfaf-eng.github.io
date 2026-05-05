<?php
// Admin Sidebar Component
// Navigasi konsisten untuk semua halaman admin
?>
<!-- Sidebar Overlay for Mobile -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()" aria-hidden="true"></div>

<!-- Sidebar -->
<div class="col-md-3 col-lg-2 px-0 sidebar" id="sidebar" role="navigation" aria-label="Sidebar navigation">
    <div class="d-flex flex-column h-100">
        <!-- Brand -->
        <div class="sidebar-brand p-3">
            <h5 class="mb-0">
                <i class="fas fa-book-open me-2" aria-hidden="true"></i>
                Perpustakaan Aisha
            </h5>
            <small class="text-white-50">Admin Panel</small>
        </div>

        <!-- Navigation -->
        <nav class="nav flex-column flex-grow-1 p-3">
            <a class="nav-link" href="dashboard.php" data-page="dashboard">
                <i class="fas fa-tachometer-alt me-2" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link" href="buku.php" data-page="buku">
                <i class="fas fa-book me-2" aria-hidden="true"></i>
                <span>Kelola Buku</span>
            </a>
            <a class="nav-link" href="anggota.php" data-page="anggota">
                <i class="fas fa-users me-2" aria-hidden="true"></i>
                <span>Kelola Anggota</span>
            </a>
            <a class="nav-link" href="peminjaman.php" data-page="peminjaman">
                <i class="fas fa-exchange-alt me-2" aria-hidden="true"></i>
                <span>Kelola Peminjaman</span>
            </a>
            <a class="nav-link" href="laporan.php" data-page="laporan">
                <i class="fas fa-chart-bar me-2" aria-hidden="true"></i>
                <span>Laporan</span>
            </a>
        </nav>

        <!-- User Info & Logout -->
        <div class="sidebar-footer p-3 mt-auto">
            <div class="user-info mb-3">
                <div class="d-flex align-items-center">
                    <div class="user-avatar me-2">
                        <i class="fas fa-user-circle fa-2x"></i>
                    </div>
                    <div class="user-details">
                        <div class="user-name text-white small fw-bold">
                            <?php echo isset($_SESSION['nama']) ? htmlspecialchars($_SESSION['nama']) : 'Admin'; ?>
                        </div>
                        <div class="user-role text-white-50 small">
                            Administrator
                        </div>
                    </div>
                </div>
            </div>
            <a href="../logout.php" class="btn btn-outline-light btn-sm w-100" aria-label="Logout dari sistem">
                <i class="fas fa-sign-out-alt me-2" aria-hidden="true"></i>
                Logout
            </a>
        </div>
    </div>
</div>