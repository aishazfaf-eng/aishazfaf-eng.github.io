# Rekomendasi Desain UI/UX Modern
## Sistem Perpustakaan Berbasis Bootstrap 5

---

## 📋 Ringkasan Eksekutif

Dokumen ini menyajikan rekomendasi desain UI/UX komprehensif untuk sistem perpustakaan dengan dua role (admin dan siswa). Rekomendasi berfokus pada perbaikan user experience tanpa menghapus fitur yang sudah ada, hanya menambahkan dan mengimprove fitur eksisting.

### Masalah Utama yang Diidentifikasi
1. **Navigasi sidebar tidak konsisten** di halaman admin
2. **Tabel menampilkan terlalu banyak kolom** tanpa pagination
3. **Form tidak user-friendly** (tidak ada validasi real-time)
4. **UI terlihat outdated** (kurang animasi modern)
5. **Tidak ada loading state** yang jelas
6. **Menggunakan confirm() browser native**
7. **Pencarian tidak real-time**
8. **Dashboard hanya menampilkan angka** tanpa visualisasi

---

## A. Design System

### A.1 Color Palette

#### Admin Theme (Professional & Trustworthy)
```
Primary Color:     #0F172A (Slate 900) - Sidebar & Header
Secondary Color:   #3B82F6 (Blue 500) - Primary Actions
Success Color:     #10B981 (Emerald 500) - Success States
Warning Color:     #F59E0B (Amber 500) - Warning States
Danger Color:      #EF4444 (Red 500) - Error/Danger
Info Color:        #0EA5E9 (Sky 500) - Information
Background:        #F8FAFC (Slate 50)
Surface:           #FFFFFF
Text Primary:      #1E293B (Slate 800)
Text Secondary:    #64748B (Slate 500)
Border:            #E2E8F0 (Slate 200)
```

#### Siswa Theme (Fresh & Modern)
```
Primary Color:     #059669 (Emerald 600) - Sidebar & Header
Secondary Color:   #0EA5E9 (Sky 500) - Primary Actions
Success Color:     #10B981 (Emerald 500) - Success States
Warning Color:     #F59E0B (Amber 500) - Warning States
Danger Color:      #EF4444 (Red 500) - Error/Danger
Info Color:        #3B82F6 (Blue 500) - Information
Background:        #F0FDF4 (Emerald 50)
Surface:           #FFFFFF
Text Primary:      #064E3B (Emerald 900)
Text Secondary:    #64748B (Slate 500)
Border:            #E2E8F0 (Slate 200)
```

#### Grayscale Scale
```
Gray 100: #F1F5F9
Gray 200: #E2E8F0
Gray 300: #CBD5E1
Gray 400: #94A3B8
Gray 500: #64748B
Gray 600: #475569
Gray 700: #334155
Gray 800: #1E293B
Gray 900: #0F172A
```

### A.2 Typography Guidelines

#### Font Family
```
Primary Font:  -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif
Monospace:     'Courier New', Courier, monospace (untuk kode atau data teknis)
```

#### Font Scale
```
H1 (Page Title):         32px / 40px line-height / 700 weight
H2 (Section Title):      24px / 32px line-height / 600 weight
H3 (Card Title):         20px / 28px line-height / 600 weight
H4 (Subsection):         18px / 24px line-height / 500 weight
Body Large:              16px / 24px line-height / 400 weight
Body Regular:            14px / 20px line-height / 400 weight
Body Small:              12px / 16px line-height / 400 weight
Caption:                 11px / 16px line-height / 500 weight
```

#### Typography Rules
- Gunakan title case untuk judul halaman dan section
- Gunakan sentence case untuk form labels dan body text
- Gunakan uppercase dengan letter-spacing 0.05em untuk table headers
- Maximum line length untuk readability: 65-75 karakter

### A.3 Component Library

#### A.3.1 Buttons

**Primary Button**
```css
.btn-primary {
    background: var(--bs-secondary);
    border: none;
    padding: 0.625rem 1.5rem;
    border-radius: 0.5rem;
    font-weight: 500;
    transition: all 0.2s ease;
    box-shadow: 0 2px 4px rgba(59, 130, 246, 0.2);
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
}
.btn-primary:active {
    transform: translateY(0);
}
```

**Secondary Button**
```css
.btn-secondary {
    background: var(--bs-gray-100);
    border: 1px solid var(--bs-gray-300);
    padding: 0.625rem 1.5rem;
    border-radius: 0.5rem;
    font-weight: 500;
    transition: all 0.2s ease;
}
.btn-secondary:hover {
    background: var(--bs-gray-200);
}
```

**Danger Button**
```css
.btn-danger {
    background: var(--bs-danger);
    border: none;
    padding: 0.625rem 1.5rem;
    border-radius: 0.5rem;
    font-weight: 500;
    transition: all 0.2s ease;
}
.btn-danger:hover {
    background: #DC2626;
    transform: translateY(-2px);
}
```

**Icon Button**
```css
.btn-icon {
    width: 40px;
    height: 40px;
    padding: 0;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
```

**Loading State Button**
```css
.btn-loading {
    position: relative;
    color: transparent !important;
    pointer-events: none;
}
.btn-loading::after {
    content: '';
    position: absolute;
    width: 16px;
    height: 16px;
    top: 50%;
    left: 50%;
    margin-left: -8px;
    margin-top: -8px;
    border: 2px solid currentColor;
    border-right-color: transparent;
    border-radius: 50%;
    animation: spin 0.6s linear infinite;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}
```

#### A.3.2 Cards

**Basic Card**
```css
.card {
    background: var(--bs-surface);
    border: 1px solid var(--bs-border);
    border-radius: 0.75rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    transition: all 0.2s ease;
    overflow: hidden;
}
.card:hover {
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}
```

**Stat Card**
```css
.stat-card {
    background: linear-gradient(135deg, var(--bs-surface) 0%, var(--bs-gray-50) 100%);
    border-radius: 0.75rem;
    padding: 1.5rem;
    position: relative;
    overflow: hidden;
}
.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100px;
    height: 100px;
    background: var(--color);
    opacity: 0.1;
    border-radius: 50%;
    transform: translate(30%, -30%);
}
```

**Book Card (Siswa)**
```css
.book-card {
    height: 100%;
    display: flex;
    flex-direction: column;
    border-radius: 0.75rem;
    overflow: hidden;
    transition: all 0.3s ease;
}
.book-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
}
.book-card .card-image {
    height: 160px;
    background: linear-gradient(135deg, var(--bs-primary) 0%, var(--bs-secondary) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
}
```

#### A.3.3 Tables

**Modern Table**
```css
.table-modern {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}
.table-modern thead th {
    background: var(--bs-gray-100);
    color: var(--bs-gray-600);
    font-weight: 600;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 1rem;
    border-bottom: 2px solid var(--bs-border);
    position: sticky;
    top: 0;
    z-index: 10;
}
.table-modern tbody tr {
    transition: background-color 0.2s ease;
}
.table-modern tbody tr:hover {
    background-color: var(--bs-gray-50);
}
.table-modern tbody td {
    padding: 1rem;
    border-bottom: 1px solid var(--bs-border);
    vertical-align: middle;
}
```

**Sortable Header**
```css
.sortable {
    cursor: pointer;
    user-select: none;
    position: relative;
}
.sortable:hover {
    background-color: var(--bs-gray-200);
}
.sortable::after {
    content: '\f0dc';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    margin-left: 0.5rem;
    opacity: 0.3;
}
.sortable.asc::after {
    content: '\f0de';
    opacity: 1;
}
.sortable.desc::after {
    content: '\f0dd';
    opacity: 1;
}
```

#### A.3.4 Forms

**Form Control**
```css
.form-control {
    border: 1px solid var(--bs-border);
    border-radius: 0.5rem;
    padding: 0.625rem 0.875rem;
    font-size: 0.9375rem;
    transition: all 0.2s ease;
    background: var(--bs-surface);
}
.form-control:focus {
    border-color: var(--bs-secondary);
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    outline: none;
}
.form-control.is-invalid {
    border-color: var(--bs-danger);
    background-image: url("data:image/svg+xml,...");
}
.form-control.is-valid {
    border-color: var(--bs-success);
}
```

**Floating Label**
```css
.form-floating {
    position: relative;
}
.form-floating > .form-control {
    padding: 1rem 0.875rem;
    height: calc(3.5rem + 2px);
}
.form-floating > label {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    padding: 1rem 0.875rem;
    pointer-events: none;
    border: 1px solid transparent;
    transform-origin: 0 0;
    transition: opacity 0.1s ease-in-out, transform 0.1s ease-in-out;
}
.form-floating > .form-control:focus ~ label,
.form-floating > .form-control:not(:placeholder-shown) ~ label {
    opacity: 0.65;
    transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
}
```

**Input Group with Icon**
```css
.input-group-icon {
    position: relative;
}
.input-group-icon .form-control {
    padding-left: 2.5rem;
}
.input-group-icon .input-icon {
    position: absolute;
    left: 0.875rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--bs-gray-500);
}
```

#### A.3.5 Modals

**Modern Modal**
```css
.modal {
    backdrop-filter: blur(4px);
}
.modal-content {
    border: none;
    border-radius: 1rem;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    overflow: hidden;
}
.modal-header {
    background: var(--bs-gray-50);
    border-bottom: 1px solid var(--bs-border);
    padding: 1.25rem 1.5rem;
}
.modal-body {
    padding: 1.5rem;
}
.modal-footer {
    background: var(--bs-gray-50);
    border-top: 1px solid var(--bs-border);
    padding: 1rem 1.5rem;
}
```

**Confirmation Modal**
```css
.modal-confirm .modal-icon {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 1.5rem;
}
.modal-confirm .modal-icon.warning {
    background: #FEF3C7;
    color: #F59E0B;
}
.modal-confirm .modal-icon.danger {
    background: #FEE2E2;
    color: #EF4444;
}
.modal-confirm .modal-icon.success {
    background: #D1FAE5;
    color: #10B981;
}
```

#### A.3.6 Alerts

**Modern Alert**
```css
.alert {
    border: none;
    border-radius: 0.75rem;
    padding: 1rem 1.25rem;
    font-size: 0.9375rem;
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
}
.alert-icon {
    font-size: 1.25rem;
    margin-top: 0.125rem;
}
.alert-success {
    background: #F0FDF4;
    color: #059669;
    border-left: 4px solid #10B981;
}
.alert-warning {
    background: #FFFBEB;
    color: #D97706;
    border-left: 4px solid #F59E0B;
}
.alert-danger {
    background: #FEF2F2;
    color: #DC2626;
    border-left: 4px solid #EF4444;
}
.alert-info {
    background: #F0F9FF;
    color: #0284C7;
    border-left: 4px solid #0EA5E9;
}
```

### A.4 Spacing and Layout Rules

#### Spacing Scale
```
0:     0px
1:     4px
2:     8px
3:     12px
4:     16px
5:     20px
6:     24px
7:     28px
8:     32px
10:    40px
12:    48px
16:    64px
20:    80px
24:    96px
```

#### Layout Rules
- **Container Max Width**: 1280px
- **Grid Gap**: 1.5rem (24px)
- **Card Padding**: 1.5rem (24px)
- **Section Spacing**: 3rem (48px)
- **Element Spacing**: 1rem (16px) default
- **Form Field Spacing**: 1.25rem (20px)

#### Breakpoints
```
xs:  0px
sm:  576px
md:  768px
lg:  992px
xl:  1200px
xxl: 1400px
```

### A.5 Icon System

#### Font Awesome 6 (Recommended)
```html
<!-- CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
```

#### Icon Usage Guidelines
- Use solid style for primary actions
- Use regular style for secondary elements
- Use duotone style for dashboard illustrations
- Maintain consistent icon size within components
- Icons should be 16x16px for inline, 24x24px for buttons, 48x48px for stat cards

#### Icon Mapping
```
Dashboard:     fa-tachometer-alt
Buku:          fa-book
Anggota:       fa-users
Admin:         fa-user-shield
Peminjaman:    fa-exchange-alt
Transaksi:     fa-receipt
Biodata:       fa-id-card
Login:         fa-sign-in-alt
Logout:        fa-sign-out-alt
Edit:          fa-edit
Delete:        fa-trash
View:          fa-eye
Add:           fa-plus
Search:        fa-search
Filter:        fa-filter
Sort:          fa-sort
Export:        fa-download
Print:         fa-print
Settings:      fa-cog
```

---

## B. Navigasi Admin

### B.1 Sidebar Consisten

**Struktur Sidebar yang Harus Konsisten di Semua Halaman Admin:**

```html
<div class="col-md-3 col-lg-2 px-0 sidebar" id="sidebar">
    <div class="d-flex flex-column h-100">
        <!-- Brand -->
        <div class="sidebar-brand p-3">
            <h5 class="mb-0">
                <i class="fas fa-book-open me-2"></i>
                Perpustakaan
            </h5>
            <small class="text-white-50">Admin Panel</small>
        </div>

        <!-- Navigation -->
        <nav class="nav flex-column flex-grow-1 p-3">
            <a class="nav-link" href="dashboard.php" data-page="dashboard">
                <i class="fas fa-tachometer-alt me-2"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link" href="buku.php" data-page="buku">
                <i class="fas fa-book me-2"></i>
                <span>Kelola Buku</span>
            </a>
            <a class="nav-link" href="anggota.php" data-page="anggota">
                <i class="fas fa-users me-2"></i>
                <span>Kelola Anggota</span>
            </a>
            <a class="nav-link" href="biodata.php" data-page="biodata">
                <i class="fas fa-id-card me-2"></i>
                <span>Kelola Biodata</span>
            </a>
            <a class="nav-link" href="admin.php" data-page="admin">
                <i class="fas fa-user-shield me-2"></i>
                <span>Kelola Admin</span>
            </a>
            <a class="nav-link" href="peminjaman.php" data-page="peminjaman">
                <i class="fas fa-exchange-alt me-2"></i>
                <span>Kelola Peminjaman</span>
            </a>
            <a class="nav-link" href="transaksi.php" data-page="transaksi">
                <i class="fas fa-receipt me-2"></i>
                <span>Kelola Transaksi</span>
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
                            <?php echo $_SESSION['nama']; ?>
                        </div>
                        <div class="user-role text-white-50 small">
                            Administrator
                        </div>
                    </div>
                </div>
            </div>
            <a href="../logout.php" class="btn btn-outline-light btn-sm w-100">
                <i class="fas fa-sign-out-alt me-2"></i>
                Logout
            </a>
        </div>
    </div>
</div>
```

### B.2 Mobile Responsive Sidebar

**CSS untuk Mobile Sidebar:**
```css
@media (max-width: 991.98px) {
    .sidebar {
        position: fixed;
        left: -280px;
        width: 280px;
        height: 100vh;
        z-index: 1000;
        transition: left 0.3s ease;
        top: 0;
    }
    
    .sidebar.show {
        left: 0;
    }
    
    .sidebar-overlay {
        display: block;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    
    .sidebar-overlay.show {
        opacity: 1;
        visibility: visible;
    }
}
```

### B.3 Active State Indicator

**JavaScript untuk Active State:**
```javascript
// Set active state based on current page
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.sidebar .nav-link');
    
    navLinks.forEach(link => {
        const linkPage = link.getAttribute('data-page');
        if (linkPage === currentPage.replace('.php', '')) {
            link.classList.add('active');
        }
    });
});
```

### B.4 Sidebar Toggle Button

**Toggle Button di Header:**
```html
<button class="sidebar-toggle btn btn-dark" id="sidebarToggle" aria-label="Toggle sidebar">
    <i class="fas fa-bars"></i>
</button>
```

---

## C. Dashboard Redesign

### C.1 Admin Dashboard dengan Chart/Graph

**Layout Dashboard Admin:**

```html
<div class="admin-dashboard">
    <!-- Statistics Row -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-book fa-2x"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?php echo $total_buku; ?></div>
                    <div class="stat-label">Total Buku</div>
                    <div class="stat-trend text-success">
                        <i class="fas fa-arrow-up me-1"></i>
                        <span>+12% dari bulan lalu</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-card-success">
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-users fa-2x"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?php echo $total_anggota; ?></div>
                    <div class="stat-label">Total Anggota</div>
                    <div class="stat-trend text-success">
                        <i class="fas fa-arrow-up me-1"></i>
                        <span>+8% dari bulan lalu</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-card-warning">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-clock fa-2x"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?php echo $total_peminjaman; ?></div>
                    <div class="stat-label">Buku Dipinjam</div>
                    <div class="stat-trend text-warning">
                        <i class="fas fa-minus me-1"></i>
                        <span>Sama dengan bulan lalu</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card stat-card-danger">
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-value"><?php echo $total_terlambat; ?></div>
                    <div class="stat-label">Buku Terlambat</div>
                    <div class="stat-trend text-danger">
                        <i class="fas fa-arrow-down me-1"></i>
                        <span>-5% dari bulan lalu</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Statistik Peminjaman Bulanan</h5>
                    <div class="btn-group btn-group-sm">
                        <button class="btn btn-outline-primary active">7 Hari</button>
                        <button class="btn btn-outline-primary">30 Hari</button>
                        <button class="btn btn-outline-primary">90 Hari</button>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="loanChart" height="300"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Distribusi Kategori Buku</h5>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities & Quick Actions -->
    <div class="row">
        <div class="col-xl-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Peminjaman Terbaru</h5>
                    <a href="peminjaman.php" class="btn btn-sm btn-primary">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Buku</th>
                                    <th>Peminjam</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Recent loans data -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="buku.php" class="btn btn-primary text-start">
                            <i class="fas fa-plus me-2"></i>
                            Tambah Buku Baru
                        </a>
                        <a href="anggota.php" class="btn btn-success text-start">
                            <i class="fas fa-user-plus me-2"></i>
                            Tambah Anggota
                        </a>
                        <a href="peminjaman.php" class="btn btn-info text-start">
                            <i class="fas fa-exchange-alt me-2"></i>
                            Proses Peminjaman
                        </a>
                        <a href="transaksi.php" class="btn btn-warning text-start">
                            <i class="fas fa-undo me-2"></i>
                            Proses Pengembalian
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
```

### C.2 Statistik Card dengan Icon dan Trend Indicators

**CSS untuk Stat Card:**
```css
.stat-card {
    background: white;
    border-radius: 0.75rem;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    opacity: 0.05;
}

.stat-card-primary::before {
    background: var(--bs-primary);
}

.stat-card-success::before {
    background: var(--bs-success);
}

.stat-card-warning::before {
    background: var(--bs-warning);
}

.stat-card-danger::before {
    background: var(--bs-danger);
}

.stat-icon {
    width: 64px;
    height: 64px;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.stat-content {
    flex-grow: 1;
}

.stat-value {
    font-size: 1.875rem;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 0.25rem;
}

.stat-label {
    font-size: 0.875rem;
    color: var(--bs-gray-500);
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.stat-trend {
    font-size: 0.75rem;
    font-weight: 500;
    display: flex;
    align-items: center;
}
```

### C.3 Recent Activities Section

**Recent Activities dengan Timeline:**
```html
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Aktivitas Terbaru</h5>
    </div>
    <div class="card-body">
        <div class="activity-timeline">
            <div class="activity-item">
                <div class="activity-icon bg-success">
                    <i class="fas fa-plus"></i>
                </div>
                <div class="activity-content">
                    <div class="activity-title">Buku baru ditambahkan</div>
                    <div class="activity-desc">"Matematika Dasar" oleh Dr. Ahmad</div>
                    <div class="activity-time">5 menit yang lalu</div>
                </div>
            </div>
            
            <div class="activity-item">
                <div class="activity-icon bg-primary">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div class="activity-content">
                    <div class="activity-title">Peminjaman baru</div>
                    <div class="activity-desc">Budi meminjam "Fisika Modern"</div>
                    <div class="activity-time">15 menit yang lalu</div>
                </div>
            </div>
            
            <div class="activity-item">
                <div class="activity-icon bg-warning">
                    <i class="fas fa-undo"></i>
                </div>
                <div class="activity-content">
                    <div class="activity-title">Pengembalian buku</div>
                    <div class="activity-desc">Ani mengembalikan "Kimia Organik"</div>
                    <div class="activity-time">30 menit yang lalu</div>
                </div>
            </div>
        </div>
    </div>
</div>
```

**CSS untuk Activity Timeline:**
```css
.activity-timeline {
    position: relative;
}

.activity-item {
    display: flex;
    gap: 1rem;
    padding-bottom: 1.5rem;
    position: relative;
}

.activity-item:not(:last-child)::after {
    content: '';
    position: absolute;
    left: 20px;
    top: 40px;
    bottom: 0;
    width: 2px;
    background: var(--bs-gray-200);
}

.activity-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    flex-shrink: 0;
    font-size: 0.875rem;
}

.activity-content {
    flex-grow: 1;
}

.activity-title {
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.activity-desc {
    color: var(--bs-gray-600);
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}

.activity-time {
    color: var(--bs-gray-500);
    font-size: 0.75rem;
}
```

---

## D. Tabel Data Modern

### D.1 Responsive Table dengan Column Toggle

**HTML Structure:**
```html
<div class="table-container">
    <!-- Table Toolbar -->
    <div class="table-toolbar mb-3">
        <div class="row align-items-center">
            <div class="col-md-6 mb-2 mb-md-0">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" class="form-control" id="tableSearch" placeholder="Cari data...">
                </div>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="btn-group">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-columns me-2"></i>Kolom
                    </button>
                    <ul class="dropdown-menu">
                        <li>
                            <label class="dropdown-item">
                                <input type="checkbox" checked data-column="id"> ID
                            </label>
                        </li>
                        <li>
                            <label class="dropdown-item">
                                <input type="checkbox" checked data-column="nama"> Nama
                            </label>
                        </li>
                        <li>
                            <label class="dropdown-item">
                                <input type="checkbox" checked data-column="status"> Status
                            </label>
                        </li>
                    </ul>
                    <button class="btn btn-outline-secondary" id="exportBtn">
                        <i class="fas fa-download"></i>
                    </button>
                    <button class="btn btn-outline-secondary" id="printBtn">
                        <i class="fas fa-print"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-modern" id="dataTable">
            <thead>
                <tr>
                    <th class="sortable" data-sort="id">
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th class="sortable" data-sort="nama">Nama</th>
                    <th class="sortable" data-sort="username">Username</th>
                    <th class="sortable" data-sort="email">Email</th>
                    <th class="sortable" data-sort="status">Status</th>
                    <th class="sortable" data-sort="tanggal">Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data rows -->
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="table-pagination mt-3">
        <div class="row align-items-center">
            <div class="col-md-6 mb-2 mb-md-0">
                <span class="text-muted">Menampilkan 1-10 dari 100 data</span>
            </div>
            <div class="col-md-6 text-md-end">
                <nav>
                    <ul class="pagination pagination-sm justify-content-md-end mb-0">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>
```

### D.2 Pagination Intuitive

**Pagination dengan Page Size Selector:**
```html
<div class="d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center">
        <span class="me-2">Tampilkan:</span>
        <select class="form-select form-select-sm" style="width: auto;">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
            <option value="100">100</option>
        </select>
        <span class="ms-2">per halaman</span>
    </div>
    
    <nav>
        <ul class="pagination pagination-sm mb-0">
            <li class="page-item disabled">
                <button class="page-link" disabled>
                    <i class="fas fa-chevron-left"></i>
                </button>
            </li>
            <li class="page-item active">
                <button class="page-link">1</button>
            </li>
            <li class="page-item">
                <button class="page-link">2</button>
            </li>
            <li class="page-item">
                <button class="page-link">3</button>
            </li>
            <li class="page-item">
                <span class="page-link">...</span>
            </li>
            <li class="page-item">
                <button class="page-link">10</button>
            </li>
            <li class="page-item">
                <button class="page-link">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </li>
        </ul>
    </nav>
</div>
```

### D.3 Sortable Headers

**JavaScript untuk Sorting:**
```javascript
class SortableTable {
    constructor(tableId) {
        this.table = document.getElementById(tableId);
        this.headers = this.table.querySelectorAll('th.sortable');
        this.sortColumn = null;
        this.sortDirection = 'asc';
        
        this.headers.forEach(header => {
            header.addEventListener('click', () => this.sort(header));
        });
    }
    
    sort(header) {
        const column = header.dataset.sort;
        
        if (this.sortColumn === column) {
            this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            this.sortColumn = column;
            this.sortDirection = 'asc';
        }
        
        // Update visual indicators
        this.headers.forEach(h => {
            h.classList.remove('asc', 'desc');
        });
        header.classList.add(this.sortDirection);
        
        // Sort data and re-render
        this.sortData(column, this.sortDirection);
    }
    
    sortData(column, direction) {
        const tbody = this.table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        rows.sort((a, b) => {
            const aVal = a.dataset[column];
            const bVal = b.dataset[column];
            
            let comparison = 0;
            if (aVal > bVal) comparison = 1;
            if (aVal < bVal) comparison = -1;
            
            return direction === 'asc' ? comparison : -comparison;
        });
        
        rows.forEach(row => tbody.appendChild(row));
    }
}
```

### D.4 Search Filter Real-time

**Real-time Search with Debounce:**
```javascript
class RealTimeSearch {
    constructor(searchInputId, tableId) {
        this.searchInput = document.getElementById(searchInputId);
        this.table = document.getElementById(tableId);
        this.tbody = this.table.querySelector('tbody');
        this.originalRows = Array.from(this.tbody.querySelectorAll('tr'));
        
        this.setupSearch();
    }
    
    setupSearch() {
        let timeout;
        
        this.searchInput.addEventListener('input', (e) => {
            clearTimeout(timeout);
            
            timeout = setTimeout(() => {
                this.filter(e.target.value);
            }, 300); // 300ms debounce
        });
    }
    
    filter(query) {
        const normalizedQuery = query.toLowerCase().trim();
        
        this.originalRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const matches = text.includes(normalizedQuery);
            
            row.style.display = matches ? '' : 'none';
        });
        
        this.updateRowCount();
    }
    
    updateRowCount() {
        const visibleRows = this.tbody.querySelectorAll('tr:not([style*="display: none"])');
        const count = visibleRows.length;
        
        // Update "Showing X of Y" text
        const showingText = document.querySelector('.showing-text');
        if (showingText) {
            showingText.textContent = `Menampilkan ${count} dari ${this.originalRows.length} data`;
        }
    }
}
```

### D.5 Bulk Actions

**Bulk Actions Toolbar:**
```html
<div class="bulk-actions-bar" id="bulkActionsBar" style="display: none;">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <span class="text-muted">
                <i class="fas fa-check-square me-2"></i>
                <span id="selectedCount">0</span> data dipilih
            </span>
        </div>
        <div class="btn-group">
            <button class="btn btn-sm btn-outline-primary" onclick="bulkEdit()">
                <i class="fas fa-edit me-1"></i>Edit
            </button>
            <button class="btn btn-sm btn-outline-success" onclick="bulkActivate()">
                <i class="fas fa-check me-1"></i>Aktifkan
            </button>
            <button class="btn btn-sm btn-outline-warning" onclick="bulkDeactivate()">
                <i class="fas fa-ban me-1"></i>Nonaktifkan
            </button>
            <button class="btn btn-sm btn-outline-danger" onclick="bulkDelete()">
                <i class="fas fa-trash me-1"></i>Hapus
            </button>
        </div>
    </div>
</div>
```

**JavaScript untuk Bulk Actions:**
```javascript
class BulkActions {
    constructor(tableId, bulkActionsBarId) {
        this.table = document.getElementById(tableId);
        this.bulkActionsBar = document.getElementById(bulkActionsBarId);
        this.selectAllCheckbox = document.getElementById('selectAll');
        this.rowCheckboxes = this.table.querySelectorAll('tbody input[type="checkbox"]');
        
        this.setupEventListeners();
    }
    
    setupEventListeners() {
        // Select all checkbox
        this.selectAllCheckbox.addEventListener('change', () => {
            this.rowCheckboxes.forEach(cb => cb.checked = this.selectAllCheckbox.checked);
            this.updateBulkActionsBar();
        });
        
        // Individual row checkboxes
        this.rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                this.updateSelectAllState();
                this.updateBulkActionsBar();
            });
        });
    }
    
    updateSelectAllState() {
        const allChecked = Array.from(this.rowCheckboxes).every(cb => cb.checked);
        const someChecked = Array.from(this.rowCheckboxes).some(cb => cb.checked);
        
        this.selectAllCheckbox.checked = allChecked;
        this.selectAllCheckbox.indeterminate = someChecked && !allChecked;
    }
    
    updateBulkActionsBar() {
        const selectedCount = Array.from(this.rowCheckboxes).filter(cb => cb.checked).length;
        const selectedCountEl = document.getElementById('selectedCount');
        
        selectedCountEl.textContent = selectedCount;
        this.bulkActionsBar.style.display = selectedCount > 0 ? 'block' : 'none';
    }
    
    getSelectedIds() {
        return Array.from(this.rowCheckboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.dataset.id);
    }
}
```

### D.6 Row Actions

**Action Buttons in Row:**
```html
<td>
    <div class="btn-group">
        <button class="btn btn-sm btn-outline-primary" onclick="viewRow(<?php echo $row['id']; ?>)" title="View">
            <i class="fas fa-eye"></i>
        </button>
        <button class="btn btn-sm btn-outline-warning" onclick="editRow(<?php echo $row['id']; ?>)" title="Edit">
            <i class="fas fa-edit"></i>
        </button>
        <button class="btn btn-sm btn-outline-danger" onclick="deleteRow(<?php echo $row['id']; ?>)" title="Delete">
            <i class="fas fa-trash"></i>
        </button>
    </div>
</td>
```

**Action Dropdown for Mobile:**
```html
<td>
    <div class="dropdown">
        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-ellipsis-v"></i>
        </button>
        <ul class="dropdown-menu">
            <li>
                <a class="dropdown-item" href="#" onclick="viewRow(<?php echo $row['id']; ?>)">
                    <i class="fas fa-eye me-2"></i>View
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="#" onclick="editRow(<?php echo $row['id']; ?>)">
                    <i class="fas fa-edit me-2"></i>Edit
                </a>
            </li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li>
                <a class="dropdown-item text-danger" href="#" onclick="deleteRow(<?php echo $row['id']; ?>)">
                    <i class="fas fa-trash me-2"></i>Delete
                </a>
            </li>
        </ul>
    </div>
</td>
```

---

## E. Form User-Friendly

### E.1 Form dengan Validasi Real-time

**Form dengan Inline Validation:**
```html
<form id="adminForm" novalidate>
    <div class="mb-3">
        <label for="nama" class="form-label">Nama Lengkap *</label>
        <div class="input-group-icon">
            <i class="fas fa-user input-icon"></i>
            <input type="text" class="form-control" id="nama" name="nama" required
                   data-validation="required" data-error-message="Nama harus diisi">
        </div>
        <div class="invalid-feedback">
            <i class="fas fa-exclamation-circle me-1"></i>
            <span class="error-message"></span>
        </div>
        <div class="valid-feedback">
            <i class="fas fa-check-circle me-1"></i>
            Valid
        </div>
    </div>

    <div class="mb-3">
        <label for="username" class="form-label">Username *</label>
        <div class="input-group-icon">
            <i class="fas fa-at input-icon"></i>
            <input type="text" class="form-control" id="username" name="username" required
                   data-validation="required|minlength:3|maxlength:20|alphanumeric"
                   data-error-message="Username harus 3-20 karakter dan hanya huruf/angka">
        </div>
        <div class="invalid-feedback">
            <i class="fas fa-exclamation-circle me-1"></i>
            <span class="error-message"></span>
        </div>
        <div class="valid-feedback">
            <i class="fas fa-check-circle me-1"></i>
            Valid
        </div>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <div class="input-group-icon">
            <i class="fas fa-envelope input-icon"></i>
            <input type="email" class="form-control" id="email" name="email"
                   data-validation="email"
                   data-error-message="Format email tidak valid">
        </div>
        <div class="invalid-feedback">
            <i class="fas fa-exclamation-circle me-1"></i>
            <span class="error-message"></span>
        </div>
        <div class="valid-feedback">
            <i class="fas fa-check-circle me-1"></i>
            Valid
        </div>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password *</label>
        <div class="input-group">
            <div class="input-group-icon flex-grow-1">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" class="form-control" id="password" name="password" required
                       data-validation="required|minlength:6"
                       data-error-message="Password minimal 6 karakter">
            </div>
            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password')">
                <i class="fas fa-eye" id="passwordToggleIcon"></i>
            </button>
        </div>
        <div class="invalid-feedback">
            <i class="fas fa-exclamation-circle me-1"></i>
            <span class="error-message"></span>
        </div>
        <div class="valid-feedback">
            <i class="fas fa-check-circle me-1"></i>
            Valid
        </div>
        
        <!-- Password Strength Indicator -->
        <div class="password-strength mt-2">
            <div class="progress" style="height: 4px;">
                <div class="progress-bar" id="passwordStrengthBar" role="progressbar" style="width: 0%"></div>
            </div>
            <small class="text-muted mt-1 d-block" id="passwordStrengthText">Masukkan password</small>
        </div>
    </div>

    <div class="mb-3">
        <label for="confirmPassword" class="form-label">Konfirmasi Password *</label>
        <div class="input-group-icon">
            <i class="fas fa-lock input-icon"></i>
            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required
                   data-validation="required|match:password"
                   data-error-message="Password tidak cocok">
        </div>
        <div class="invalid-feedback">
            <i class="fas fa-exclamation-circle me-1"></i>
            <span class="error-message"></span>
        </div>
        <div class="valid-feedback">
            <i class="fas fa-check-circle me-1"></i>
            Cocok
        </div>
    </div>

    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
            <i class="fas fa-save me-2"></i>Simpan
        </button>
        <button type="reset" class="btn btn-outline-secondary">
            <i class="fas fa-undo me-2"></i>Reset
        </button>
    </div>
</form>
```

### E.2 JavaScript untuk Validasi Real-time

```javascript
class FormValidator {
    constructor(formId) {
        this.form = document.getElementById(formId);
        this.fields = this.form.querySelectorAll('[data-validation]');
        this.submitButton = this.form.querySelector('button[type="submit"]');
        
        this.init();
    }
    
    init() {
        // Validate on blur
        this.fields.forEach(field => {
            field.addEventListener('blur', () => this.validateField(field));
            field.addEventListener('input', () => this.clearError(field));
        });
        
        // Validate on submit
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
    }
    
    validateField(field) {
        const rules = field.dataset.validation.split('|');
        const errorMessage = field.dataset.errorMessage;
        const feedback = field.parentElement.querySelector('.invalid-feedback');
        const validFeedback = field.parentElement.querySelector('.valid-feedback');
        
        let isValid = true;
        
        for (const rule of rules) {
            const result = this.validateRule(field, rule);
            
            if (!result.valid) {
                isValid = false;
                field.classList.add('is-invalid');
                field.classList.remove('is-valid');
                
                if (feedback) {
                    feedback.querySelector('.error-message').textContent = result.message || errorMessage;
                    feedback.style.display = 'block';
                }
                
                if (validFeedback) {
                    validFeedback.style.display = 'none';
                }
                
                break;
            }
        }
        
        if (isValid) {
            field.classList.remove('is-invalid');
            field.classList.add('is-valid');
            
            if (feedback) {
                feedback.style.display = 'none';
            }
            
            if (validFeedback) {
                validFeedback.style.display = 'block';
            }
        }
        
        return isValid;
    }
    
    validateRule(field, rule) {
        const value = field.value.trim();
        
        if (rule === 'required' && value === '') {
            return { valid: false, message: 'Field ini harus diisi' };
        }
        
        if (rule.startsWith('minlength:')) {
            const minLength = parseInt(rule.split(':')[1]);
            if (value.length < minLength) {
                return { valid: false, message: `Minimal ${minLength} karakter` };
            }
        }
        
        if (rule.startsWith('maxlength:')) {
            const maxLength = parseInt(rule.split(':')[1]);
            if (value.length > maxLength) {
                return { valid: false, message: `Maksimal ${maxLength} karakter` };
            }
        }
        
        if (rule === 'email' && value !== '') {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                return { valid: false, message: 'Format email tidak valid' };
            }
        }
        
        if (rule === 'alphanumeric' && value !== '') {
            const alphaRegex = /^[a-zA-Z0-9]+$/;
            if (!alphaRegex.test(value)) {
                return { valid: false, message: 'Hanya huruf dan angka' };
            }
        }
        
        if (rule.startsWith('match:')) {
            const matchFieldId = rule.split(':')[1];
            const matchField = document.getElementById(matchFieldId);
            if (value !== matchField.value) {
                return { valid: false, message: 'Tidak cocok' };
            }
        }
        
        return { valid: true };
    }
    
    clearError(field) {
        field.classList.remove('is-invalid');
        const feedback = field.parentElement.querySelector('.invalid-feedback');
        if (feedback) {
            feedback.style.display = 'none';
        }
    }
    
    validateAll() {
        let isValid = true;
        
        this.fields.forEach(field => {
            if (!this.validateField(field)) {
                isValid = false;
            }
        });
        
        return isValid;
    }
    
    handleSubmit(e) {
        e.preventDefault();
        
        if (this.validateAll()) {
            this.showLoadingState();
            // Submit form
            this.form.submit();
        } else {
            // Scroll to first error
            const firstError = this.form.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    }
    
    showLoadingState() {
        this.submitButton.disabled = true;
        this.submitButton.classList.add('btn-loading');
        this.submitButton.dataset.originalText = this.submitButton.innerHTML;
    }
}
```

### E.3 Password Strength Indicator

```javascript
class PasswordStrength {
    constructor(passwordInputId, barId, textId) {
        this.passwordInput = document.getElementById(passwordInputId);
        this.strengthBar = document.getElementById(barId);
        this.strengthText = document.getElementById(textId);
        
        this.init();
    }
    
    init() {
        this.passwordInput.addEventListener('input', () => this.checkStrength());
    }
    
    checkStrength() {
        const password = this.passwordInput.value;
        let strength = 0;
        let message = '';
        let color = '';
        
        if (password.length === 0) {
            strength = 0;
            message = 'Masukkan password';
            color = '#e2e8f0';
        } else if (password.length < 6) {
            strength = 1;
            message = 'Terlalu pendek';
            color = '#ef4444';
        } else {
            // Check for various criteria
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;
            
            if (strength < 3) {
                message = 'Lemah';
                color = '#f59e0b';
            } else if (strength < 4) {
                message = 'Sedang';
                color = '#3b82f6';
            } else {
                message = 'Kuat';
                color = '#10b981';
            }
        }
        
        // Update UI
        const percentage = (strength / 5) * 100;
        this.strengthBar.style.width = percentage + '%';
        this.strengthBar.style.backgroundColor = color;
        this.strengthText.textContent = message;
        this.strengthText.style.color = color;
    }
}
```

### E.4 Loading State pada Tombol Submit

```javascript
function showLoadingState(button, loadingText = 'Memproses...') {
    const originalContent = button.innerHTML;
    const originalDisabled = button.disabled;
    
    button.disabled = true;
    button.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
        ${loadingText}
    `;
    button.dataset.originalContent = originalContent;
    button.dataset.originalDisabled = originalDisabled;
}

function resetLoadingState(button) {
    button.disabled = button.dataset.originalDisabled === 'true';
    button.innerHTML = button.dataset.originalContent;
}
```

### E.5 Floating Labels

```html
<div class="form-floating mb-3">
    <input type="text" class="form-control" id="floatingInput" placeholder="Username">
    <label for="floatingInput">Username</label>
</div>

<div class="form-floating mb-3">
    <input type="email" class="form-control" id="floatingEmail" placeholder="Email">
    <label for="floatingEmail">Email</label>
</div>

<div class="form-floating mb-3">
    <input type="password" class="form-control" id="floatingPassword" placeholder="Password">
    <label for="floatingPassword">Password</label>
</div>
```

---

## F. Modal Redesign

### F.1 Modal untuk Konfirmasi (Ganti confirm())

**Confirmation Modal dengan SweetAlert2:**
```javascript
// Replace confirm() with SweetAlert2
function confirmDelete(id, name) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: `Anda akan menghapus "${name}"`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal',
        showClass: {
            popup: 'swal2-show',
            backdrop: 'swal2-backdrop-show',
            icon: 'swal2-icon-show'
        },
        hideClass: {
            popup: 'swal2-hide',
            backdrop: 'swal2-backdrop-hide',
            icon: 'swal2-icon-hide'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Perform delete action
            deleteItem(id);
        }
    });
}

function confirmReturn(id, bookTitle) {
    Swal.fire({
        title: 'Konfirmasi Pengembalian',
        html: `Anda akan mengembalikan buku "<strong>${bookTitle}</strong>"`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, kembalikan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Perform return action
            returnBook(id);
        }
    });
}
```

**Custom Bootstrap Confirmation Modal:**
```html
<!-- Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-confirm">
        <div class="modal-content">
            <div class="modal-body text-center">
                <div class="modal-icon mb-3">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h4 class="modal-title mb-2" id="confirmTitle">Konfirmasi</h4>
                <p class="modal-text text-muted" id="confirmMessage">Apakah Anda yakin?</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="button" class="btn btn-danger" id="confirmYesBtn">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>
</div>
```

```javascript
class ConfirmModal {
    constructor() {
        this.modal = new bootstrap.Modal(document.getElementById('confirmModal'));
        this.titleEl = document.getElementById('confirmTitle');
        this.messageEl = document.getElementById('confirmMessage');
        this.iconEl = document.querySelector('.modal-confirm .modal-icon');
        this.yesBtn = document.getElementById('confirmYesBtn');
        this.onConfirm = null;
        
        this.setupEventListeners();
    }
    
    setupEventListeners() {
        this.yesBtn.addEventListener('click', () => {
            if (this.onConfirm) {
                this.onConfirm();
            }
            this.modal.hide();
        });
    }
    
    show(options) {
        const {
            title = 'Konfirmasi',
            message = 'Apakah Anda yakin?',
            type = 'warning',
            onConfirm = null
        } = options;
        
        this.titleEl.textContent = title;
        this.messageEl.textContent = message;
        this.onConfirm = onConfirm;
        
        // Set icon type
        this.iconEl.className = 'modal-icon mb-3';
        switch (type) {
            case 'danger':
                this.iconEl.classList.add('bg-danger', 'text-white');
                this.iconEl.innerHTML = '<i class="fas fa-trash"></i>';
                this.yesBtn.className = 'btn btn-danger';
                break;
            case 'warning':
                this.iconEl.classList.add('bg-warning', 'text-white');
                this.iconEl.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
                this.yesBtn.className = 'btn btn-warning';
                break;
            case 'success':
                this.iconEl.classList.add('bg-success', 'text-white');
                this.iconEl.innerHTML = '<i class="fas fa-check"></i>';
                this.yesBtn.className = 'btn btn-success';
                break;
            default:
                this.iconEl.classList.add('bg-info', 'text-white');
                this.iconEl.innerHTML = '<i class="fas fa-question"></i>';
                this.yesBtn.className = 'btn btn-primary';
        }
        
        this.modal.show();
    }
}

// Usage
const confirmModal = new ConfirmModal();

function deleteItem(id, name) {
    confirmModal.show({
        title: 'Hapus Data',
        message: `Anda akan menghapus "${name}". Tindakan ini tidak dapat dibatalkan.`,
        type: 'danger',
        onConfirm: () => {
            // Perform delete
            window.location.href = `delete.php?id=${id}`;
        }
    });
}
```

### F.2 Modal untuk Form Tambah/Edit

**Form Modal:**
```html
<div class="modal fade" id="formModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="formModalTitle">Tambah Data Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="modalForm">
                    <!-- Form fields here -->
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-primary" id="modalSaveBtn">
                    <i class="fas fa-save me-2"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>
```

```javascript
class FormModal {
    constructor(modalId, formId) {
        this.modal = new bootstrap.Modal(document.getElementById(modalId));
        this.form = document.getElementById(formId);
        this.titleEl = document.getElementById('formModalTitle');
        this.saveBtn = document.getElementById('modalSaveBtn');
        this.isEdit = false;
        this.editId = null;
        this.onSave = null;
    }
    
    showAdd(onSave) {
        this.isEdit = false;
        this.editId = null;
        this.onSave = onSave;
        this.titleEl.textContent = 'Tambah Data Baru';
        this.saveBtn.innerHTML = '<i class="fas fa-plus me-2"></i>Tambah';
        this.form.reset();
        
        this.modal.show();
    }
    
    showEdit(data, onSave) {
        this.isEdit = true;
        this.editId = data.id;
        this.onSave = onSave;
        this.titleEl.textContent = 'Edit Data';
        this.saveBtn.innerHTML = '<i class="fas fa-save me-2"></i>Update';
        
        // Populate form with data
        Object.keys(data).forEach(key => {
            const field = this.form.querySelector(`[name="${key}"]`);
            if (field) {
                field.value = data[key];
            }
        });
        
        this.modal.show();
    }
    
    save() {
        if (this.onSave) {
            const formData = new FormData(this.form);
            const data = Object.fromEntries(formData.entries());
            
            if (this.isEdit) {
                data.id = this.editId;
            }
            
            this.onSave(data);
        }
        this.modal.hide();
    }
}
```

### F.3 Modal untuk View Detail

**Detail Modal:**
```html
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="detail-container" id="detailContent">
                    <!-- Content loaded dynamically -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
```

```javascript
async function showDetail(id) {
    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    const content = document.getElementById('detailContent');
    
    // Show loading state
    content.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 text-muted">Memuat data...</p>
        </div>
    `;
    
    modal.show();
    
    try {
        // Fetch data
        const response = await fetch(`api/detail.php?id=${id}`);
        const data = await response.json();
        
        // Render detail
        content.innerHTML = renderDetail(data);
    } catch (error) {
        content.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                Gagal memuat data
            </div>
        `;
    }
}

function renderDetail(data) {
    return `
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <div class="detail-avatar">
                    <i class="fas fa-user-circle fa-5x text-primary"></i>
                </div>
                <h5 class="mt-3">${data.nama}</h5>
                <span class="badge bg-${data.status === 'aktif' ? 'success' : 'secondary'}">
                    ${data.status}
                </span>
            </div>
            <div class="col-md-8">
                <div class="detail-grid">
                    <div class="detail-item">
                        <label>ID:</label>
                        <span>${data.id}</span>
                    </div>
                    <div class="detail-item">
                        <label>Username:</label>
                        <span>${data.username}</span>
                    </div>
                    <div class="detail-item">
                        <label>Email:</label>
                        <span>${data.email || '-'}</span>
                    </div>
                    <div class="detail-item">
                        <label>No. Telepon:</label>
                        <span>${data.no_telepon || '-'}</span>
                    </div>
                    <div class="detail-item">
                        <label>Tanggal Daftar:</label>
                        <span>${formatDateIndo(data.tanggal_daftar)}</span>
                    </div>
                </div>
            </div>
        </div>
    `;
}
```

### F.4 Modal dengan Loading State

**Loading Overlay in Modal:**
```html
<div class="modal fade" id="loadingModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-5">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h5 id="loadingMessage">Memproses...</h5>
                <p class="text-muted">Mohon tunggu sebentar</p>
            </div>
        </div>
    </div>
</div>
```

```javascript
function showLoadingModal(message = 'Memproses...') {
    const modal = new bootstrap.Modal(document.getElementById('loadingModal'));
    document.getElementById('loadingMessage').textContent = message;
    modal.show();
    return modal;
}

function hideLoadingModal(modal) {
    modal.hide();
}

// Usage
const loadingModal = showLoadingModal('Menghapus data...');

// Perform async operation
setTimeout(() => {
    hideLoadingModal(loadingModal);
    showToast('Data berhasil dihapus', 'success');
}, 2000);
```

### F.5 Backdrop Blur Effect

```css
.modal {
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}

.modal-backdrop {
    background-color: rgba(0, 0, 0, 0.5);
}

.modal-backdrop.fade {
    opacity: 0;
}

.modal-backdrop.show {
    opacity: 1;
}
```

---

## L. Mockup/Wireframe Deskriptif

### L.1 Layout Admin Dashboard

```
┌─────────────────────────────────────────────────────────────────┐
│  ┌─────────┐                                                     │
│  │ SIDEBAR │  ┌─────────────────────────────────────────────┐  │
│  │         │  │  HEADER                                     │  │
│  │ ┌─────┐ │  │  ┌──────────┐  Welcome, Admin!  Toggle ▼    │  │
│  │ │Logo │ │  │  │Toggle Btn│                        ┌─┴─┐│  │
│  │ └─────┘ │  │  └──────────┘                        │☀ ││  │
│  │         │  └─────────────────────────────────────────────┘  │
│  │ Menu:   │                                                     │
│  │ • Dashboard                                             │  │
│  │ • Kelola Buku                                           │  │
│  │ • Kelola Anggota                                        │  │
│  │ • Kelola Biodata                                       │  │
│  │ • Kelola Admin                                          │  │
│  │ • Kelola Peminjaman                                     │  │
│  │ • Kelola Transaksi                                      │  │
│  │                                                        │  │
│  │ ┌─────────┐                                            │  │
│  │ │ User    │                                            │  │
│  │ │ Info    │                                            │  │
│  │ └─────────┘                                            │  │
│  │                                                        │  │
│  │ [Logout]                                              │  │
│  └─────────┘  ┌─────────────────────────────────────────────┐  │
│              │  STATISTICS CARDS (4 cols)                    │  │
│              │  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌─────┐│  │
│              │  │ 📚 Total │ │ 👥 Total │ │ ⏰ Dipinjam│ │ ⚠️  ││  │
│              │  │  Buku    │ │ Anggota  │ │           │ │Late ││  │
│              │  │   150    │ │   50     │ │    12     │ │ 3   ││  │
│              │  └──────────┘ └──────────┘ └──────────┘ └─────┘│  │
│              └─────────────────────────────────────────────┘  │
│              ┌─────────────────────────────────────────────┐  │
│              │  CHARTS SECTION                             │  │
│              │  ┌──────────────────────────┐ ┌──────────┐ │  │
│              │  │ Line Chart: Peminjaman    │ │ Pie Chart│ │  │
│              │  │ Bulanan (8 cols)         │ │ Kategori │ │  │
│              │  └──────────────────────────┘ └──────────┘ │  │
│              └─────────────────────────────────────────────┘  │
│              ┌─────────────────────────────────────────────┐  │
│              │  RECENT ACTIVITIES & QUICK ACTIONS          │  │
│              │  ┌──────────────────────┐ ┌──────────────┐ │  │
│              │  │ Table: Recent Loans  │ │ Quick Actions│ │  │
│              │  │                      │ │ [+ Buku]     │ │  │
│              │  │                      │ │ [+ Anggota]  │ │  │
│              │  │                      │ │ [Peminjaman] │ │  │
│              │  │                      │ │ [Pengembalian]│ │  │
│              │  └──────────────────────┘ └──────────────┘ │  │
│              └─────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
```

### L.2 Layout Tabel Data Modern

```
┌─────────────────────────────────────────────────────────────────┐
│  ┌─────────┐                                                     │
│  │ SIDEBAR │  ┌─────────────────────────────────────────────┐  │
│  │         │  │  PAGE HEADER                                 │  │
│  └─────────┘  │  Kelola Buku                    [+ Tambah]   │  │
│              └─────────────────────────────────────────────┘  │
│              ┌─────────────────────────────────────────────┐  │
│              │  TABLE TOOLBAR                               │  │
│              │  ┌────────────────────────┐ ┌────────────┐ │  │
│              │  │ 🔍 [Search Input...]    │ │ [☰] [↓] [🖨]│ │  │
│              │  └────────────────────────┘ └────────────┘ │  │
│              └─────────────────────────────────────────────┘  │
│              ┌─────────────────────────────────────────────┐  │
│              │  DATA TABLE WITH PAGINATION                  │  │
│              │  ┌──┬──────────┬──────────┬────────┬────────┐│  │
│              │  │☑│ Judul    │ Penulis  │ Penerbit│ Aksi   ││  │
│              │  ├──┼──────────┼──────────┼────────┼────────┤│  │
│              │  │☐│ Matematika│ Dr. Ahmad │ Erlangga│[👁][✎]││  │
│              │  │☐│ Dasar    │          │        │[🗑]    ││  │
│              │  ├──┼──────────┼──────────┼────────┼────────┤│  │
│              │  │☐│ Fisika   │ Dr. Budi  │ Grasindo│[👁][✎]││  │
│              │  │☐│ Modern   │          │        │[🗑]    ││  │
│              │  ├──┼──────────┼──────────┼────────┼────────┤│  │
│              │  │☐│ Kimia    │ Dr. Citra│ Andi    │[👁][✎]││  │
│              │  │☐│ Organik  │          │ Offset  │[🗑]    ││  │
│              │  └──┴──────────┴──────────┴────────┴────────┘│  │
│              │  Showing 1-10 of 50  [◀] [1] [2] [3] ... [5] [▶]│  │
│              │  Show: [10▼] per page                           │  │
│              └─────────────────────────────────────────────┘  │
│              ┌─────────────────────────────────────────────┐  │
│              │  BULK ACTIONS BAR (shown when rows selected)│  │
│              │  ☑ 3 data selected  [Edit] [Activate] [Delete]│  │
│              └─────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
```

### L.3 Layout Form dengan Validasi

```
┌─────────────────────────────────────────────────────────────────┐
│  ┌─────────┐                                                     │
│  │ SIDEBAR │  ┌─────────────────────────────────────────────┐  │
│  │         │  │  MODAL: Tambah Data Baru                      │  │
│  └─────────┘  │  ┌─────────────────────────────────────────┐  │
│              │  │  Tambah Data Baru              [✕]        │  │
│              │  ├─────────────────────────────────────────┤  │
│              │  │  Nama Lengkap *                            │  │
│              │  │  ┌─────────────────────────────────────┐  │  │
│              │  │  │ 👤 [Masukkan nama...]               │  │  │
│              │  │  └─────────────────────────────────────┘  │  │
│              │  │  ✓ Valid                                  │  │
│              │  │                                           │  │
│              │  │  Username *                               │  │
│              │  │  ┌─────────────────────────────────────┐  │  │
│              │  │  │ @ [Masukkan username...]           │  │  │
│              │  │  └─────────────────────────────────────┘  │  │
│              │  │  ⚠ Username harus 3-20 karakter         │  │
│              │  │                                           │  │
│              │  │  Email                                    │  │
│              │  │  ┌─────────────────────────────────────┐  │  │
│              │  │  │ ✉ [Masukkan email...]              │  │  │
│              │  │  └─────────────────────────────────────┘  │  │
│              │  │                                           │  │
│              │  │  Password *                               │  │
│              │  │  ┌────────────────────────────────┐ ┌───┐ │  │
│              │  │  │ 🔒 [Masukkan password...]      │ │ 👁│ │  │
│              │  │  └────────────────────────────────┘ └───┘ │  │
│              │  │  ████████░░ 80% (Kuat)                 │  │
│              │  │                                           │  │
│              │  │  Konfirmasi Password *                    │  │
│              │  │  ┌─────────────────────────────────────┐  │  │
│              │  │  │ 🔒 [Masukkan password lagi...]      │  │
│              │  │  └─────────────────────────────────────┘  │  │
│              │  │  ✓ Cocok                                  │  │
│              │  ├─────────────────────────────────────────┤  │
│              │  │  [Batal]                           [Simpan]│  │
│              │  └─────────────────────────────────────────┘  │
│              └─────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────────┘
```

### L.4 Layout Modal Konfirmasi

```
┌─────────────────────────────────────────────────────────────────┐
│                                                                 │
│                    ┌─────────────────────────┐                    │
│                    │                         │                    │
│                    │      ⚠️                 │                    │
│                    │                         │                    │
│                    │   Apakah Anda yakin?    │                    │
│                    │                         │                    │
│                    │  Anda akan menghapus    │                    │
│                    │  "Matematika Dasar"     │                    │
│                    │                         │                    │
│                    │  ⚠️ Tindakan ini tidak   │                    │
│                    │     dapat dibatalkan    │                    │
│                    │                         │                    │
│                    │    [Batal]  [Hapus]    │                    │
│                    │                         │                    │
│                    └─────────────────────────┘                    │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
```

### L.5 Layout Login Page (Split Design)

```
┌─────────────────────────────────────────────────────────────────┐
│                                                                 │
│  ┌─────────────────────────┐  ┌─────────────────────────────┐  │
│  │                         │  │                             │  │
│  │    📚 Perpustakaan      │  │         Login               │  │
│  │                         │  │                             │  │
│  │  Selamat Datang!        │  │  Masuk ke akun Anda        │  │
│  │                         │  │                             │  │
│  │  ✓ Akses ribuan buku    │  │  ┌─────────────────────┐   │  │
│  │    digital              │  │  │ Username *          │   │  │
│  │  ✓ Pinjam buku dengan   │  │  │ ┌─────────────────┐ │   │  │
│  │    mudah                │  │  │ │ 👤 [Masukkan...] │ │   │  │
│  │  ✓ Tracking peminjaman  │  │  │ └─────────────────┘ │   │  │
│  │    real-time            │  │  └─────────────────────┘   │  │
│  │                         │  │                             │  │
│  │                         │  │  ┌─────────────────────┐   │  │
│  │                         │  │  │ Password *          │   │  │
│  │                         │  │  │ ┌─────────────────┐ ┌─┐│  │
│  │                         │  │  │ │ 🔒 [Masukkan...] │ │👁││  │
│  │                         │  │  │ └─────────────────┘ └─┘│  │
│  │                         │  │  └─────────────────────┘   │  │
│  │                         │  │                             │  │
│  │                         │  │  ☑ Ingat saya              │  │
│  │                         │  │  Lupa password?            │  │
│  │                         │  │                             │  │
│  │                         │  │  ┌─────────────────────┐   │  │
│  │                         │  │  │    [Login]          │   │  │
│  │                         │  │  └─────────────────────┘   │  │
│  │                         │  │                             │  │
│  │                         │  │  Belum punya akun?        │  │
│  │                         │  │  Daftar Sekarang →        │  │
│  │                         │  │                             │  │
│  │                         │  │  ┌─────────────────────┐   │  │
│  │                         │  │  │  📋 Akun Demo        │   │  │
│  │                         │  │  │  Admin: admin       │   │  │
│  │                         │  │  │        admin123     │   │  │
│  │                         │  │  │  Siswa: derel        │   │  │
│  │                         │  │  │        123          │   │  │
│  │                         │  │  └─────────────────────┘   │  │
│  └─────────────────────────┘  └─────────────────────────────┘  │
│                                                                 │
└─────────────────────────────────────────────────────────────────┘
```

---

## M. Roadmap Implementasi

### M.1 Fase 1: Perbaikan Critical

**Tujuan:** Memperbaiki masalah paling kritis yang mempengaruhi usability dasar.

**Timeline:** 1-2 minggu

**Tasks:**

1. **Sidebar Konsisten di Semua Halaman Admin**
   - Buat sidebar component yang reusable
   - Implementasikan di semua halaman admin: [`dashboard.php`](admin/dashboard.php:1), [`buku.php`](admin/buku.php:1), [`anggota.php`](admin/anggota.php:1), [`biodata.php`](admin/biodata.php:1), [`admin.php`](admin/admin.php:1), [`peminjaman.php`](admin/peminjaman.php:1), [`transaksi.php`](admin/transaksi.php:1)
   - Tambahkan active state indicator otomatis
   - Implementasikan mobile responsive sidebar

2. **Pagination untuk Tabel**
   - Tambahkan pagination ke semua tabel data
   - Implementasikan page size selector (10, 25, 50, 100)
   - Tambahkan "Showing X of Y" text

3. **Basic Form Validation**
   - Implementasikan validasi client-side pada semua form
   - Tambahkan inline error messages
   - Tambahkan required field indicators

4. **Ganti confirm() dengan Modal Konfirmasi**
   - Buat custom confirmation modal
   - Ganti semua penggunaan confirm() native
   - Tambahkan icon dan warning messages

5. **Loading State pada Tombol**
   - Implementasikan loading spinner pada tombol submit
   - Disable tombol saat loading
   - Restore tombol setelah selesai

**Deliverables:**
- Sidebar component yang konsisten
- Pagination di semua tabel
- Form validation basic
- Custom confirmation modal
- Loading state buttons

### M.2 Fase 2: Enhancement Modern

**Tujuan:** Menambahkan fitur modern untuk meningkatkan user experience.

**Timeline:** 2-3 minggu

**Tasks:**

1. **Real-time Search dengan Debounce**
   - Implementasikan search dengan delay 300ms
   - Update hasil secara dinamis
   - Tampilkan jumlah hasil yang cocok

2. **Skeleton Loading**
   - Tambahkan skeleton untuk tabel saat loading
   - Tambahkan skeleton untuk cards
   - Implementasikan smooth transition dari skeleton ke content

3. **Toast Notification System**
   - Buat toast manager untuk notifikasi
   - Implementasikan auto-dismiss dengan timer
   - Support multiple toast types (success, error, warning, info)

4. **Modal dengan Backdrop Blur**
   - Tambahkan backdrop blur effect
   - Implementasikan smooth animations
   - Tambahkan loading state dalam modal

5. **Password Strength Indicator**
   - Implementasikan real-time password checker
   - Tampilkan visual indicator (progress bar)
   - Berikan feedback text

6. **Sortable Table Headers**
   - Implementasikan sorting klik pada header
   - Tampilkan sort icon indicator
   - Support ascending dan descending

7. **Show/Hide Password Toggle**
   - Tambahkan tombol toggle visibility
   - Update icon sesuai state
   - Implementasikan di semua password field

**Deliverables:**
- Real-time search functionality
- Skeleton loading components
- Toast notification system
- Enhanced modals
- Password strength checker
- Sortable tables
- Password toggle functionality

### M.3 Fase 3: Advanced Features

**Tujuan:** Menambahkan fitur advanced untuk pengalaman pengguna yang lebih kaya.

**Timeline:** 3-4 minggu

**Tasks:**

1. **Dashboard dengan Charts**
   - Integrasikan Chart.js untuk visualisasi
   - Buat line chart untuk peminjaman bulanan
   - Buat pie chart untuk distribusi kategori
   - Tambahkan trend indicators di stat cards

2. **Export Data (Excel/PDF)**
   - Integrasikan SheetJS untuk Excel export
   - Integrasikan jsPDF untuk PDF export
   - Tambahkan tombol export di toolbar tabel
   - Support CSV export

3. **Dark Mode Toggle**
   - Implementasikan dark mode switch
   - Simpan preference ke localStorage
   - Support system preference detection
   - CSS variables untuk theme switching

4. **Bulk Actions**
   - Implementasikan select all checkbox
   - Tambahkan bulk action toolbar
   - Support bulk edit, activate, deactivate, delete

5. **Column Toggle untuk Tabel**
   - Implementasikan dropdown untuk show/hide kolom
   - Simpan preference ke localStorage
   - Update table responsive behavior

6. **Keyboard Shortcuts**
   - Implementasikan shortcut system
   - Ctrl+K untuk search
   - Ctrl+N untuk new form
   - Ctrl+S untuk save
   - Esc untuk close modal
   - Tampilkan help modal

7. **Search History**
   - Simpan riwayat pencarian ke localStorage
   - Tampilkan history dropdown saat focus
   - Support clear history
   - Maximum 10 recent searches

8. **Theme Customizer**
   - Implementasikan color picker
   - Support layout options (default/boxed)
   - Border radius adjustment
   - Save/reset theme preferences

**Deliverables:**
- Interactive dashboard with charts
- Export functionality
- Dark mode support
- Bulk operations
- Advanced table features
- Keyboard shortcuts
- Search history
- Theme customization

---

## N. Rekomendasi Library Tambahan

### N.1 Chart Libraries

#### Chart.js (Recommended for Dashboard)

```html
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
```

**Keuntungan:**
- Ringan (~200KB minified)
- Mudah digunakan
- Responsive secara default
- Animasi built-in
- Support banyak chart types
- Documentation lengkap

**Contoh Implementasi:**
```javascript
// Line Chart untuk Peminjaman Bulanan
const loanChart = new Chart(document.getElementById('loanChart'), {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul'],
        datasets: [{
            label: 'Peminjaman',
            data: [65, 59, 80, 81, 56, 55, 40],
            borderColor: '#3B82F6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Pie Chart untuk Distribusi Kategori
const categoryChart = new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: ['Matematika', 'Fisika', 'Kimia', 'Biologi', 'Lainnya'],
        datasets: [{
            data: [30, 25, 20, 15, 10],
            backgroundColor: [
                '#3B82F6',
                '#10B981',
                '#F59E0B',
                '#EF4444',
                '#8B5CF6'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});
```

### N.2 Table Libraries

#### DataTables (Recommended)

```html
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
```

**Keuntungan:**
- Fitur lengkap (sorting, filtering, pagination)
- Responsive
- Easy integration dengan Bootstrap 5
- Support export plugins
- Large community

**Contoh Implementasi:**
```javascript
$(document).ready(function() {
    $('#dataTable').DataTable({
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        },
        dom: 'Bfrtip',
        buttons: [
            'copy',
            'excel',
            'pdf',
            'print'
        ],
        responsive: true,
        columnDefs: [
            { orderable: false, targets: -1 }
        ]
    });
});
```

#### Bootstrap Table (Alternative)

```html
<link rel="stylesheet" href="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table.min.css">
<script src="https://unpkg.com/bootstrap-table@1.21.2/dist/bootstrap-table.min.js"></script>
```

### N.3 Modal/Alert Libraries

#### SweetAlert2 (Recommended)

```html
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.31/dist/sweetalert2.all.min.js"></script>
```

**Keuntungan:**
- Beautiful UI
- Easy to use
- Customizable
- Support promises
- Animasi smooth

**Contoh Implementasi:**
```javascript
// Success alert
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Data berhasil disimpan',
    timer: 3000,
    timerProgressBar: true,
    showConfirmButton: false
});

// Confirmation dialog
Swal.fire({
    title: 'Apakah Anda yakin?',
    text: 'Tindakan ini tidak dapat dibatalkan',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#EF4444',
    cancelButtonColor: '#64748B',
    confirmButtonText: 'Ya, hapus!',
    cancelButtonText: 'Batal'
}).then((result) => {
    if (result.isConfirmed) {
        // Perform action
    }
});

// Loading state
Swal.fire({
    title: 'Memproses...',
    text: 'Mohon tunggu sebentar',
    allowOutsideClick: false,
    didOpen: () => {
        Swal.showLoading();
    }
});
```

### N.4 Form Enhancement Libraries

#### Select2 (Recommended untuk Select Box)

```html
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
```

**Contoh Implementasi:**
```javascript
$(document).ready(function() {
    $('#kategoriSelect').select2({
        theme: 'bootstrap-5',
        placeholder: 'Pilih kategori',
        allowClear: true
    });
});
```

#### Choices.js (Alternative)

```html
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
```

### N.5 Date Picker Libraries

#### Flatpickr (Recommended)

```html
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
```

**Contoh Implementasi:**
```javascript
// Single date picker
flatpickr('#tanggalPinjam', {
    locale: 'id',
    dateFormat: 'Y-m-d',
    minDate: 'today',
    maxDate: new Date().fp_incr(30)
});

// Date range picker
flatpickr('#dateRange', {
    locale: 'id',
    mode: 'range',
    dateFormat: 'Y-m-d',
    minDate: 'today'
});
```

#### Bootstrap Datepicker (Alternative)

```html
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-datepicker@1.9.0/dist/css/bootstrap-datepicker.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap-datepicker@1.9.0/dist/js/bootstrap-datepicker.min.js"></script>
```

### N.6 Export Libraries

#### SheetJS (Excel Export)

```html
<script src="https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js"></script>
```

**Contoh Implementasi:**
```javascript
function exportToExcel(tableId, filename) {
    const table = document.getElementById(tableId);
    const wb = XLSX.utils.table_to_book(table, { sheet: 'Sheet1' });
    XLSX.writeFile(wb, `${filename}.xlsx`);
}
```

#### jsPDF (PDF Export)

```html
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
```

**Contoh Implementasi:**
```javascript
function exportToPDF(tableId, filename) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    doc.autoTable({
        html: document.getElementById(tableId),
        theme: 'grid',
        headStyles: { fillColor: [59, 130, 246] }
    });
    
    doc.save(`${filename}.pdf`);
}
```

### N.7 Summary of Recommended Libraries

| Library | Purpose | CDN |
|---------|---------|-----|
| **Chart.js** | Charts & Graphs | `https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js` |
| **DataTables** | Advanced Tables | `https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js` |
| **SweetAlert2** | Modals & Alerts | `https://cdn.jsdelivr.net/npm/sweetalert2@11.7.31/dist/sweetalert2.all.min.js` |
| **Select2** | Enhanced Select | `https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js` |
| **Flatpickr** | Date Picker | `https://cdn.jsdelivr.net/npm/flatpickr` |
| **SheetJS** | Excel Export | `https://cdn.sheetjs.com/xlsx-0.20.0/package/dist/xlsx.full.min.js` |
| **jsPDF** | PDF Export | `https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js` |

---

## O. Guidelines Coding

### O.1 Class Naming Convention Bootstrap

**General Rules:**
- Gunakan Bootstrap utility classes sebanyak mungkin
- Custom classes gunakan BEM-like naming: `.component--modifier`
- Gunakan kebab-case untuk custom class names
- Prefix custom classes dengan project name jika perlu: `.lib-card`

**Examples:**
```css
/* Good */
.stat-card { }
.stat-card--primary { }
.stat-card__icon { }
.table-modern { }
.form-input-group { }

/* Avoid */
.statCard { }
.StatCardPrimary { }
.stat_card_icon { }
.TableModern { }
```

**Bootstrap Utility Classes:**
```html
<!-- Spacing -->
<div class="mb-3">Margin bottom: 1rem</div>
<div class="py-4">Padding Y: 1.5rem</div>
<div class="gap-2">Gap: 0.5rem</div>

<!-- Text -->
<div class="text-primary">Primary color</div>
<div class="text-muted">Muted text</div>
<div class="fw-bold">Bold text</div>

<!-- Display -->
<div class="d-none">Hidden</div>
<div class="d-flex">Flexbox</div>
<div class="d-grid">Grid</div>

<!-- Sizing -->
<div class="w-100">Width 100%</div>
<div class="h-50">Height 50%</div>
<div class="mw-100">Max width 100%</div>
```

### O.2 Custom CSS Structure

**File Structure:**
```
views/
├── admin.css          # Admin-specific styles
├── siswa.css          # Student-specific styles
├── common.css         # Shared styles
├── components.css     # Reusable components
└── animations.css     # Animations and transitions
```

**CSS Organization:**
```css
/* ========================================
   1. CSS Variables / Custom Properties
   ======================================== */
:root {
    /* Colors */
    --primary-color: #0F172A;
    --secondary-color: #3B82F6;
    
    /* Spacing */
    --spacing-xs: 0.25rem;
    --spacing-sm: 0.5rem;
    --spacing-md: 1rem;
    --spacing-lg: 1.5rem;
    --spacing-xl: 2rem;
    
    /* Border Radius */
    --radius-sm: 0.25rem;
    --radius-md: 0.5rem;
    --radius-lg: 0.75rem;
    --radius-xl: 1rem;
    
    /* Shadows */
    --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
    --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
}

/* ========================================
   2. Base Styles
   ======================================== */
body {
    /* ... */
}

/* ========================================
   3. Layout
   ======================================== */
.sidebar {
    /* ... */
}

.main-content {
    /* ... */
}

/* ========================================
   4. Components
   ======================================== */
.stat-card {
    /* ... */
}

.table-modern {
    /* ... */
}

/* ========================================
   5. Utilities
   ======================================== */
.text-truncate-2 {
    /* ... */
}

/* ========================================
   6. Animations
   ======================================== */
@keyframes fadeIn {
    /* ... */
}

/* ========================================
   7. Responsive
   ======================================== */
@media (max-width: 991.98px) {
    /* ... */
}
```

### O.3 JavaScript Pattern untuk Interaksi

**File Structure:**
```
views/
├── common.js          # Shared JavaScript functions
├── admin.js           # Admin-specific scripts
├── siswa.js           # Student-specific scripts
├── components.js      # Reusable components
└── validators.js      # Form validators
```

**Class-based Pattern:**
```javascript
// Base class for all components
class BaseComponent {
    constructor(element) {
        this.element = element;
        this.init();
    }
    
    init() {
        // Override in subclasses
    }
    
    destroy() {
        // Cleanup
    }
}

// Example: Toast Manager
class ToastManager extends BaseComponent {
    constructor(containerId) {
        super(document.getElementById(containerId));
        this.toasts = [];
    }
    
    init() {
        // Initialize
    }
    
    show(message, type = 'success') {
        // Implementation
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    const toastManager = new ToastManager('toastContainer');
});
```

**Module Pattern:**
```javascript
// Module for form validation
const FormValidation = (function() {
    // Private variables
    const validators = {};
    
    // Private methods
    function validateField(field) {
        // Implementation
    }
    
    // Public API
    return {
        register(formId, validator) {
            validators[formId] = validator;
        },
        
        validate(formId) {
            if (validators[formId]) {
                return validators[formId].validateAll();
            }
            return false;
        }
    };
})();

// Usage
FormValidation.register('loginForm', new FormValidator('loginForm'));
```

**Event Delegation Pattern:**
```javascript
// Event delegation for dynamic elements
document.addEventListener('click', function(e) {
    // Handle delete button clicks
    if (e.target.closest('.btn-delete')) {
        const btn = e.target.closest('.btn-delete');
        const id = btn.dataset.id;
        deleteItem(id);
    }
    
    // Handle edit button clicks
    if (e.target.closest('.btn-edit')) {
        const btn = e.target.closest('.btn-edit');
        const id = btn.dataset.id;
        editItem(id);
    }
});
```

### O.4 PHP Template Structure

**Include Pattern:**
```php
<?php
// config.php - Database connection and helper functions
include 'config.php';

// Check authentication
if (!is_logged_in()) {
    redirect('index.php');
}

// Page-specific logic
$pageTitle = 'Dashboard Admin';
$breadcrumbs = [
    ['title' => 'Home', 'url' => 'index.php'],
    ['title' => 'Dashboard', 'url' => '#']
];

// Include header
include 'includes/header.php';

// Include sidebar
include 'includes/sidebar.php';
?>

<!-- Main Content -->
<div class="main-content">
    <!-- Page content here -->
</div>

<?php
// Include footer
include 'includes/footer.php';

// Include scripts
include 'includes/scripts.php';
?>
```

**Component Pattern:**
```php
<?php
// components/stat-card.php
function renderStatCard($title, $value, $icon, $color, $trend = null) {
    ?>
    <div class="stat-card stat-card-<?php echo $color; ?>">
        <div class="stat-icon bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?>">
            <i class="fas fa-<?php echo $icon; ?> fa-2x"></i>
        </div>
        <div class="stat-content">
            <div class="stat-value"><?php echo $value; ?></div>
            <div class="stat-label"><?php echo $title; ?></div>
            <?php if ($trend): ?>
                <div class="stat-trend text-<?php echo $trend['color']; ?>">
                    <i class="fas fa-<?php echo $trend['icon']; ?> me-1"></i>
                    <span><?php echo $trend['text']; ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
}
?>

<!-- Usage -->
<?php renderStatCard('Total Buku', $total_buku, 'book', 'primary', [
    'color' => 'success',
    'icon' => 'arrow-up',
    'text' => '+12% dari bulan lalu'
]); ?>
```

**Helper Functions:**
```php
// helpers.php
function formatDateIndo($date, $format = 'd F Y') {
    setlocale(LC_TIME, 'id_ID');
    return strftime($format, strtotime($date));
}

function formatNumber($number) {
    return number_format($number, 0, ',', '.');
}

function getStatusBadge($status) {
    $badges = [
        'aktif' => 'bg-success',
        'nonaktif' => 'bg-secondary',
        'Dipinjam' => 'bg-warning',
        'Dikembalikan' => 'bg-success',
        'terlambat' => 'bg-danger'
    ];
    
    $class = $badges[$status] ?? 'bg-secondary';
    return "<span class='badge {$class}'>" . ucfirst($status) . "</span>";
}

function truncateText($text, $length = 50) {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . '...';
    }
    return $text;
}
```

### O.5 Best Practices

**HTML:**
- Gunakan semantic HTML5 tags
- Selalu gunakan `aria-label` untuk aksesibilitas
- Validasi form dengan proper attributes
- Gunakan proper heading hierarchy

**CSS:**
- Gunakan CSS variables untuk consistency
- Minimize specificity
- Gunakan mobile-first approach
- Optimize untuk performance

**JavaScript:**
- Gunakan `const` dan `let`, hindari `var`
- Gunakan arrow functions untuk callbacks
- Handle errors dengan try-catch
- Debounce event handlers yang sering trigger

**PHP:**
- Gunakan prepared statements untuk SQL
- Validasi input di server-side
- Escape output untuk mencegah XSS
- Gunakan meaningful variable names

**Performance:**
- Minimize HTTP requests
- Lazy load images
- Use CDN untuk libraries
- Optimize images
- Enable compression

**Security:**
- Sanitize semua input
- Validate di client dan server
- Use HTTPS
- Implement CSRF protection
- Rate limiting untuk sensitive operations

---

## P. Kesimpulan

Dokumen rekomendasi UI/UX ini menyajikan panduan komprehensif untuk meningkatkan sistem perpustakaan berbasis Bootstrap 5. Rekomendasi berfokus pada:

1. **Design System** yang konsisten dengan color palette, typography, dan component library
2. **Navigasi** yang konsisten dan responsive untuk admin
3. **Dashboard** modern dengan visualisasi data
4. **Tabel** yang user-friendly dengan pagination, sorting, dan filtering
5. **Form** dengan validasi real-time dan feedback yang jelas
6. **Modal** modern untuk konfirmasi dan input data
7. **Notification system** yang elegan dengan toast dan alerts
8. **Animasi** dan micro-interactions untuk UX yang lebih smooth
9. **Halaman auth** yang modern dan user-friendly
10. **Halaman siswa** yang personal dan engaging
11. **Fitur tambahan** untuk meningkatkan produktivitas

**Poin Penting:**
- Semua fitur yang ada TETAP dipertahankan
- Fokus pada improvement tanpa menghapus fitur
- Implementasi dilakukan dalam 3 fase untuk manajemen risiko
- Gunakan library yang sudah teruji dan terdokumentasi dengan baik
- Ikuti guidelines coding untuk konsistensi dan maintainability

**Next Steps:**
1. Review dan setujui rekomendasi desain
2. Prioritaskan implementasi sesuai roadmap 3 fase
3. Mulai dengan Fase 1 (perbaikan critical)
4. Test secara menyeluruh setelah setiap fase
5. Gather feedback dan iterasi

Dokumen ini dapat digunakan sebagai panduan selama proses implementasi dan development. Semua contoh code yang disediakan siap untuk digunakan dan dapat disesuaikan sesuai kebutuhan proyek.