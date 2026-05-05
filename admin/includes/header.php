<?php
// Admin Header Component
// Header konsisten untuk semua halaman admin
?>
<!-- Header -->
<div class="col-md-9 col-lg-10 px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <button class="sidebar-toggle me-3" id="sidebarToggle" onclick="toggleSidebar()" aria-label="Toggle sidebar navigation">
                <i class="fas fa-bars"></i>
            </button>
            <h2 id="pageTitle"><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Admin Panel'; ?></h2>
        </div>
        <div class="d-flex align-items-center">
            <!-- Notification Badge (Placeholder) -->
            <button class="btn btn-link text-decoration-none position-relative me-3" aria-label="Notifikasi">
                <i class="fas fa-bell fa-lg text-secondary"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; display: none;">
                    0
                </span>
            </button>
            
            <!-- Profile Dropdown -->
            <div class="dropdown">
                <button class="btn btn-link text-decoration-none dropdown-toggle d-flex align-items-center" 
                        type="button" 
                        id="profileDropdown" 
                        data-bs-toggle="dropdown" 
                        aria-expanded="false">
                    <div class="user-avatar me-2">
                        <i class="fas fa-user-circle fa-2x text-secondary"></i>
                    </div>
                    <div class="text-start d-none d-sm-block">
                        <div class="user-name small fw-bold">
                            <?php echo isset($_SESSION['nama']) ? htmlspecialchars($_SESSION['nama']) : 'Admin'; ?>
                        </div>
                        <div class="user-role text-muted" style="font-size: 0.75rem;">
                            Administrator
                        </div>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-user me-2"></i>Profile
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-cog me-2"></i>Pengaturan
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="../logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>