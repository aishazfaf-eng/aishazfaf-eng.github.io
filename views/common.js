/**
 * Common JavaScript Functions for Library System - FASE 1 & FASE 2
 * Reusable functions used across all pages
 *
 * FASE 1:
 * - showConfirmationModal() untuk menggantikan confirm() native
 * - showLoadingState() untuk tombol submit
 * - hideLoadingState() untuk reset tombol
 *
 * FASE 2 (Enhancement Modern):
 * - showToast() yang lebih lengkap dengan position, duration, progress bar
 * - createSkeleton(), showSkeleton(), hideSkeleton() untuk skeleton loading
 * - setupRealtimeSearch() untuk pencarian real-time dengan debounce
 * - setupSortableTable() untuk tabel yang bisa di-sort
 * - sortTable() untuk sorting tabel
 */

// ========================================
// Modal Confirmation Functions
// ========================================

/**
 * Menampilkan modal konfirmasi Bootstrap
 * Menggantikan confirm() native dengan UI yang lebih baik
 * 
 * @param {Object} options - Opsi konfigurasi modal
 * @param {string} options.title - Judul modal
 * @param {string} options.message - Pesan konfirmasi
 * @param {string} options.type - Tipe modal: 'danger', 'warning', 'success', 'info'
 * @param {Function} options.onConfirm - Callback jika user mengkonfirmasi
 * @param {string} options.confirmText - Teks tombol konfirmasi (default: 'Ya, Lanjutkan')
 * @param {string} options.cancelText - Teks tombol batal (default: 'Batal')
 */
function showConfirmationModal(options) {
    const {
        title = 'Konfirmasi',
        message = 'Apakah Anda yakin?',
        type = 'warning',
        onConfirm = null,
        confirmText = 'Ya, Lanjutkan',
        cancelText = 'Batal'
    } = options;

    // Cek apakah modal konfirmasi sudah ada
    let modal = document.getElementById('confirmModal');
    
    if (!modal) {
        // Buat modal konfirmasi jika belum ada
        const modalHtml = `
            <div class="modal fade" id="confirmModal" tabindex="-1" data-bs-backdrop="static">
                <div class="modal-dialog modal-dialog-centered modal-confirm">
                    <div class="modal-content">
                        <div class="modal-body text-center">
                            <div class="modal-icon mb-3" id="confirmModalIcon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <h4 class="modal-title mb-2" id="confirmModalTitle">${title}</h4>
                            <p class="modal-text text-muted" id="confirmModalMessage">${message}</p>
                        </div>
                        <div class="modal-footer justify-content-center">
                            <button type="button" class="btn btn-secondary" id="confirmModalCancel">
                                ${cancelText}
                            </button>
                            <button type="button" class="btn btn-danger" id="confirmModalYes">
                                ${confirmText}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        modal = document.getElementById('confirmModal');
    }

    // Update konten modal
    document.getElementById('confirmModalTitle').textContent = title;
    document.getElementById('confirmModalMessage').textContent = message;
    document.getElementById('confirmModalCancel').textContent = cancelText;
    document.getElementById('confirmModalYes').textContent = confirmText;

    // Set icon type
    const iconEl = document.getElementById('confirmModalIcon');
    const confirmBtn = document.getElementById('confirmModalYes');
    
    iconEl.className = 'modal-icon mb-3';
    confirmBtn.className = 'btn';
    
    switch (type) {
        case 'danger':
            iconEl.classList.add('bg-danger', 'text-white');
            iconEl.innerHTML = '<i class="fas fa-trash"></i>';
            confirmBtn.classList.add('btn-danger');
            break;
        case 'warning':
            iconEl.classList.add('bg-warning', 'text-white');
            iconEl.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
            confirmBtn.classList.add('btn-warning');
            break;
        case 'success':
            iconEl.classList.add('bg-success', 'text-white');
            iconEl.innerHTML = '<i class="fas fa-check"></i>';
            confirmBtn.classList.add('btn-success');
            break;
        default:
            iconEl.classList.add('bg-info', 'text-white');
            iconEl.innerHTML = '<i class="fas fa-question"></i>';
            confirmBtn.classList.add('btn-primary');
    }

    // Setup event listeners
    const bsModal = new bootstrap.Modal(modal);
    
    // Remove old event listeners
    const newYesBtn = confirmBtn.cloneNode(true);
    confirmBtn.parentNode.replaceChild(newYesBtn, confirmBtn);
    
    // Add new event listener for Yes
    newYesBtn.addEventListener('click', function() {
        if (onConfirm) {
            onConfirm();
        }
        bsModal.hide();
    });

    // Add Cancel button handler
    const cancelBtn = document.getElementById('confirmModalCancel');
    const newCancelBtn = cancelBtn.cloneNode(true);
    cancelBtn.parentNode.replaceChild(newCancelBtn, cancelBtn);
    newCancelBtn.addEventListener('click', function() {
        bsModal.hide();
    });

    // Show modal
    bsModal.show();
}

/**
 * Menampilkan modal konfirmasi untuk delete
 * 
 * @param {string} itemName - Nama item yang akan dihapus
 * @param {Function} onConfirm - Callback saat konfirmasi
 */
function confirmDelete(itemName, onConfirm) {
    showConfirmationModal({
        title: 'Hapus Data',
        message: `Anda akan menghapus "${itemName}". Tindakan ini tidak dapat dibatalkan.`,
        type: 'danger',
        confirmText: 'Ya, Hapus',
        onConfirm: onConfirm
    });
}

/**
 * Menampilkan modal konfirmasi untuk return/pengembalian
 * 
 * @param {string} itemName - Nama item yang akan dikembalikan
 * @param {Function} onConfirm - Callback saat konfirmasi
 */
function confirmReturn(itemName, onConfirm) {
    showConfirmationModal({
        title: 'Konfirmasi Pengembalian',
        message: `Anda akan mengembalikan "${itemName}"`,
        type: 'success',
        confirmText: 'Ya, Kembalikan',
        onConfirm: onConfirm
    });
}

// ========================================
// Loading State Functions
// ========================================

/**
 * Menampilkan loading state pada tombol
 * 
 * @param {HTMLElement} button - Tombol yang akan diberi loading state
 * @param {string} loadingText - Teks saat loading (default: 'Memproses...')
 */
function showLoadingState(button, loadingText = 'Memproses...') {
    if (!button) return;
    
    // Simpan state asli
    button.dataset.originalContent = button.innerHTML;
    button.dataset.originalDisabled = button.disabled;
    
    // Set loading state
    button.disabled = true;
    button.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
        ${loadingText}
    `;
    button.classList.add('btn-loading');
}

/**
 * Menghapus loading state dari tombol
 * 
 * @param {HTMLElement} button - Tombol yang akan direset
 */
function hideLoadingState(button) {
    if (!button) return;
    
    // Restore state asli
    button.disabled = button.dataset.originalDisabled === 'true';
    button.innerHTML = button.dataset.originalContent || button.innerHTML;
    button.classList.remove('btn-loading');
}

/**
 * Reset semua tombol dengan loading state
 */
function resetAllLoadingButtons() {
    document.querySelectorAll('.btn-loading').forEach(button => {
        hideLoadingState(button);
    });
}

// ========================================
// Sidebar Functions
// ========================================

/**
 * Toggle sidebar untuk mobile
 */
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    if (sidebar && overlay) {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    }
}

/**
 * Set active state pada sidebar berdasarkan halaman saat ini
 */
function setActiveSidebar() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.sidebar .nav-link');
    
    navLinks.forEach(link => {
        const linkPage = link.getAttribute('data-page');
        if (linkPage === currentPage.replace('.php', '')) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}

// ========================================
// Toast Notification Functions (Enhanced)
// ========================================

/**
 * Menampilkan toast notification dengan fitur lengkap
 *
 * @param {Object} options - Opsi konfigurasi toast
 * @param {string} options.message - Pesan yang akan ditampilkan
 * @param {string} options.type - Tipe toast: 'success', 'danger', 'warning', 'info'
 * @param {string} options.position - Posisi toast: 'top-right', 'top-center', 'bottom-right', 'bottom-center', 'top-left', 'bottom-left'
 * @param {number} options.duration - Durasi auto-dismiss dalam ms (default: 5000)
 * @param {boolean} options.showProgress - Tampilkan progress bar (default: true)
 * @param {boolean} options.showClose - Tampilkan tombol close (default: true)
 */
function showToast(options) {
    // Support both object and string parameters (backward compatibility)
    const config = typeof options === 'string'
        ? { message: options, type: 'success' }
        : {
            message: '',
            type: 'success',
            position: 'bottom-right',
            duration: 5000,
            showProgress: true,
            showClose: true,
            ...options
          };

    const { message, type, position, duration, showProgress, showClose } = config;

    // Map type to Bootstrap classes
    const typeClasses = {
        success: 'bg-success',
        danger: 'bg-danger',
        warning: 'bg-warning',
        info: 'bg-info'
    };

    const iconClasses = {
        success: 'fa-check-circle',
        danger: 'fa-times-circle',
        warning: 'fa-exclamation-circle',
        info: 'fa-info-circle'
    };

    // Map position to Bootstrap classes
    const positionClasses = {
        'top-right': 'top-0 end-0',
        'top-center': 'top-0 start-50 translate-middle-x',
        'top-left': 'top-0 start-0',
        'bottom-right': 'bottom-0 end-0',
        'bottom-center': 'bottom-0 start-50 translate-middle-x',
        'bottom-left': 'bottom-0 start-0'
    };

    // Create toast container if not exists for this position
    const containerClass = `toast-container position-fixed ${positionClasses[position]} p-3`;
    let toastContainer = document.querySelector(`.${containerClass.split(' ').join('.')}`);
    
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = containerClass;
        toastContainer.style.zIndex = '1100';
        document.body.appendChild(toastContainer);
    }
    
    // Create toast element
    const toastId = 'toast-' + Date.now();
    const progressBar = showProgress ? `
        <div class="toast-progress" style="animation: toast-progress ${duration}ms linear forwards;"></div>
    ` : '';
    
    const closeButton = showClose ? `
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    ` : '';
    
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white ${typeClasses[type] || typeClasses.success} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            ${progressBar}
            <div class="d-flex">
                <div class="toast-icon me-3">
                    <i class="fas ${iconClasses[type] || iconClasses.success}"></i>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
                ${closeButton}
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    // Show toast
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, {
        delay: duration,
        autohide: duration > 0
    });
    toast.show();
    
    // Remove toast after hidden
    toastElement.addEventListener('hidden.bs.toast', function() {
        toastElement.remove();
        // Remove container if empty
        if (toastContainer.children.length === 0) {
            toastContainer.remove();
        }
    });
}

// ========================================
// Utility Functions
// ========================================

/**
 * Toggle Password Visibility
 * 
 * @param {string} inputId - ID input password
 * @param {string} iconId - ID icon toggle
 */
function togglePasswordVisibility(inputId, iconId) {
    const passwordInput = document.getElementById(inputId);
    const toggleIcon = document.getElementById(iconId);
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
        toggleIcon.setAttribute('aria-label', 'Hide password');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
        toggleIcon.setAttribute('aria-label', 'Show password');
    }
}

/**
 * Debounce Function untuk Search
 * 
 * @param {Function} func - Fungsi yang akan di-debounce
 * @param {number} wait - Waktu delay dalam ms
 * @returns {Function} Fungsi yang sudah di-debounce
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Copy to Clipboard
 * 
 * @param {string} text - Teks yang akan di-copy
 */
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        showToast('Berhasil disalin ke clipboard!', 'success');
    }, function(err) {
        showToast('Gagal menyalin ke clipboard', 'danger');
    });
}

/**
 * Format Date to Indonesian
 * 
 * @param {string} dateString - Tanggal dalam format string
 * @returns {string} Tanggal dalam format Indonesia
 */
function formatDateIndo(dateString) {
    const options = { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        weekday: 'long'
    };
    return new Date(dateString).toLocaleDateString('id-ID', options);
}

// ========================================
// Skeleton Loading Functions (FASE 2)
// ========================================

/**
 * Membuat elemen skeleton loading
 *
 * @param {string} type - Tipe skeleton: 'table', 'card', 'text', 'avatar'
 * @param {Object} options - Opsi tambahan
 * @returns {string} HTML string untuk skeleton
 */
function createSkeleton(type = 'text', options = {}) {
    const { count = 3, height = '20px', width = '100%' } = options;
    
    switch (type) {
        case 'table':
            let rows = '';
            for (let i = 0; i < count; i++) {
                rows += `
                    <tr class="skeleton-row">
                        <td><div class="skeleton skeleton-text"></div></td>
                        <td><div class="skeleton skeleton-text"></div></td>
                        <td><div class="skeleton skeleton-text"></div></td>
                        <td><div class="skeleton skeleton-text"></div></td>
                        <td><div class="skeleton skeleton-text"></div></td>
                        <td><div class="skeleton skeleton-text"></div></td>
                    </tr>
                `;
            }
            return rows;
            
        case 'card':
            return `
                <div class="skeleton-card">
                    <div class="skeleton skeleton-image"></div>
                    <div class="skeleton skeleton-text" style="width: 80%;"></div>
                    <div class="skeleton skeleton-text" style="width: 60%;"></div>
                    <div class="skeleton skeleton-text" style="width: 40%;"></div>
                </div>
            `;
            
        case 'stat-card':
            return `
                <div class="skeleton stat-card">
                    <div class="skeleton skeleton-avatar"></div>
                    <div class="stat-content">
                        <div class="skeleton skeleton-value"></div>
                        <div class="skeleton skeleton-label"></div>
                    </div>
                </div>
            `;
            
        case 'avatar':
            return '<div class="skeleton skeleton-avatar"></div>';
            
        case 'text':
        default:
            return `<div class="skeleton skeleton-text" style="height: ${height}; width: ${width};"></div>`;
    }
}

/**
 * Menampilkan skeleton loading pada elemen target
 *
 * @param {string|HTMLElement} target - ID elemen atau elemen DOM
 * @param {string} type - Tipe skeleton
 * @param {Object} options - Opsi tambahan
 */
function showSkeleton(target, type = 'text', options = {}) {
    const element = typeof target === 'string' ? document.getElementById(target) : target;
    if (!element) return;
    
    // Simpan konten asli
    if (!element.dataset.originalContent) {
        element.dataset.originalContent = element.innerHTML;
    }
    
    // Tampilkan skeleton
    element.innerHTML = createSkeleton(type, options);
    element.classList.add('skeleton-loading');
}

/**
 * Menyembunyikan skeleton dan mengembalikan konten asli
 *
 * @param {string|HTMLElement} target - ID elemen atau elemen DOM
 */
function hideSkeleton(target) {
    const element = typeof target === 'string' ? document.getElementById(target) : target;
    if (!element) return;
    
    // Kembalikan konten asli
    if (element.dataset.originalContent) {
        element.innerHTML = element.dataset.originalContent;
        delete element.dataset.originalContent;
    }
    
    element.classList.remove('skeleton-loading');
}

// ========================================
// Real-time Search Functions (FASE 2)
// ========================================

/**
 * Setup pencarian real-time dengan debounce
 *
 * @param {string} searchInputId - ID input pencarian
 * @param {string} targetContainerId - ID container untuk hasil pencarian
 * @param {Function} searchCallback - Callback untuk pencarian (mengembalikan Promise)
 * @param {Object} options - Opsi tambahan
 * @param {number} options.debounceTime - Waktu debounce dalam ms (default: 500)
 * @param {string} options.loadingText - Teks loading (default: 'Mencari...')
 */
function setupRealtimeSearch(searchInputId, targetContainerId, searchCallback, options = {}) {
    const { debounceTime = 500, loadingText = 'Mencari...' } = options;
    
    const searchInput = document.getElementById(searchInputId);
    const targetContainer = document.getElementById(targetContainerId);
    
    if (!searchInput || !targetContainer) {
        console.error('Search input or target container not found');
        return;
    }
    
    // Simpan konten asli
    if (!targetContainer.dataset.originalContent) {
        targetContainer.dataset.originalContent = targetContainer.innerHTML;
    }
    
    // Debounced search function
    const debouncedSearch = debounce(async (query) => {
        try {
            // Tampilkan loading
            targetContainer.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">${loadingText}</span>
                    </div>
                    <p class="mt-3 text-muted">${loadingText}</p>
                </div>
            `;
            
            // Lakukan pencarian
            const results = await searchCallback(query);
            
            // Update hasil
            if (results && results.trim()) {
                targetContainer.innerHTML = results;
            } else {
                targetContainer.innerHTML = `
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tidak ada hasil ditemukan</p>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Search error:', error);
            targetContainer.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Terjadi kesalahan saat mencari. Silakan coba lagi.
                </div>
            `;
        }
    }, debounceTime);
    
    // Event listener untuk input
    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        
        if (query.length === 0) {
            // Kembalikan konten asli jika kosong
            if (targetContainer.dataset.originalContent) {
                targetContainer.innerHTML = targetContainer.dataset.originalContent;
            }
            return;
        }
        
        // Lakukan pencarian dengan debounce
        debouncedSearch(query);
    });
}

// ========================================
// Sortable Table Functions (FASE 2)
// ========================================

/**
 * Setup sortable table headers
 *
 * @param {string} tableId - ID tabel yang akan dibuat sortable
 * @param {Object} options - Opsi tambahan
 * @param {boolean} options.saveState - Simpan state di localStorage (default: false)
 * @param {Function} options.onSort - Callback saat sort berubah
 */
function setupSortableTable(tableId, options = {}) {
    const { saveState = false, onSort = null } = options;
    const table = document.getElementById(tableId);
    
    if (!table) {
        console.error('Table not found:', tableId);
        return;
    }
    
    const tableIdSafe = tableId.replace(/[^a-zA-Z0-9]/g, '_');
    
    // Ambil state tersimpan jika ada
    let sortState = { column: null, order: 'asc' };
    if (saveState) {
        const savedState = localStorage.getItem(`sortState_${tableIdSafe}`);
        if (savedState) {
            sortState = JSON.parse(savedState);
        }
    }
    
    // Tambahkan event listener ke headers
    const headers = table.querySelectorAll('thead th[data-sort]');
    headers.forEach((header, index) => {
        const columnName = header.dataset.sort;
        
        // Tambahkan ikon sort
        if (!header.querySelector('.sort-icon')) {
            const icon = document.createElement('i');
            icon.className = 'sort-icon fas fa-sort ms-2 text-muted';
            header.appendChild(icon);
        }
        
        // Update ikon berdasarkan state tersimpan
        if (sortState.column === columnName) {
            const icon = header.querySelector('.sort-icon');
            icon.className = `sort-icon fas fa-sort-${sortState.order === 'asc' ? 'up' : 'down'} ms-2 text-primary`;
        }
        
        // Event listener klik
        header.style.cursor = 'pointer';
        header.addEventListener('click', function() {
            // Tentukan order baru
            let newOrder = 'asc';
            if (sortState.column === columnName) {
                newOrder = sortState.order === 'asc' ? 'desc' : 'asc';
            }
            
            // Update state
            sortState = { column: columnName, order: newOrder };
            
            // Simpan ke localStorage jika diminta
            if (saveState) {
                localStorage.setItem(`sortState_${tableIdSafe}`, JSON.stringify(sortState));
            }
            
            // Update ikon di semua headers
            headers.forEach(h => {
                const icon = h.querySelector('.sort-icon');
                if (h === header) {
                    icon.className = `sort-icon fas fa-sort-${newOrder === 'asc' ? 'up' : 'down'} ms-2 text-primary`;
                } else {
                    icon.className = 'sort-icon fas fa-sort ms-2 text-muted';
                }
            });
            
            // Sort tabel
            sortTable(table, index, newOrder);
            
            // Panggil callback jika ada
            if (onSort) {
                onSort(columnName, newOrder);
            }
        });
    });
}

/**
 * Sort tabel berdasarkan kolom
 *
 * @param {HTMLTableElement} table - Elemen tabel
 * @param {number} columnIndex - Index kolom yang akan di-sort
 * @param {string} order - Order: 'asc' atau 'desc'
 */
function sortTable(table, columnIndex, order = 'asc') {
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        const aText = a.cells[columnIndex].textContent.trim();
        const bText = b.cells[columnIndex].textContent.trim();
        
        // Cek apakah angka
        const aNum = parseFloat(aText);
        const bNum = parseFloat(bText);
        
        if (!isNaN(aNum) && !isNaN(bNum)) {
            return order === 'asc' ? aNum - bNum : bNum - aNum;
        }
        
        // Cek apakah tanggal
        const aDate = new Date(aText);
        const bDate = new Date(bText);
        
        if (!isNaN(aDate.getTime()) && !isNaN(bDate.getTime())) {
            return order === 'asc' ? aDate - bDate : bDate - aDate;
        }
        
        // Sort sebagai teks
        return order === 'asc'
            ? aText.localeCompare(bText, 'id-ID')
            : bText.localeCompare(aText, 'id-ID');
    });
    
    // Re-append rows
    rows.forEach(row => tbody.appendChild(row));
}

// ========================================
// Form Handling Functions
// ========================================

/**
 * Setup loading state untuk semua form submit
 */
function setupFormLoadingStates() {
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(event) {
            const submitButton = form.querySelector('button[type="submit"]');
            
            if (submitButton && !submitButton.disabled) {
                showLoadingState(submitButton, 'Memproses...');
            }
        });
    });
}

// ========================================
// Initialization
// ========================================

/**
 * Initialize saat DOM ready
 */
document.addEventListener('DOMContentLoaded', function() {
    // Set active sidebar
    setActiveSidebar();
    
    // Setup form loading states
    setupFormLoadingStates();
    
    // Initialize all tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize all popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.forEach(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('sidebarOverlay');
        
        if (sidebar && sidebarToggle && overlay && window.innerWidth < 992) {
            if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target) && sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }
        }
    });
    
    // Add smooth scroll to anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

// Handle AJAX errors globally
window.addEventListener('unhandledrejection', function(event) {
    console.error('Unhandled rejection:', event.reason);
    showToast('Terjadi kesalahan. Silakan coba lagi.', 'danger');
});

// ========================================
// Print Functions
// ========================================

/**
 * Print specific sections by hiding others
 * @param {string|Array} sectionIds - Single section ID or array of section IDs to print
 */
function printSection(sectionIds) {
    // Normalize to array
    const ids = Array.isArray(sectionIds) ? sectionIds : [sectionIds];
    
    // Store original visibility states
    const allSections = document.querySelectorAll('.report-section');
    const originalStates = [];
    
    allSections.forEach(section => {
        originalStates.push({
            element: section,
            display: section.style.display
        });
    });
    
    // Hide all sections first
    allSections.forEach(section => {
        section.style.display = 'none';
    });
    
    // Show only requested sections
    ids.forEach(id => {
        const section = document.getElementById(id);
        if (section) {
            section.style.display = 'block';
        }
    });
    
    // Also ensure the print header area is visible
    const pageHeader = document.querySelector('.page-header');
    if (pageHeader) {
        pageHeader.style.display = 'block';
    }
    
    // Trigger print
    window.print();
    
    // Restore original states after print
    setTimeout(() => {
        originalStates.forEach(state => {
            state.element.style.display = state.display;
        });
    }, 100);
}

/**
 * Print only book-related reports
 */
function printBukuReports() {
    printSection([
        'buku-terpopuler-section',
        'buku-kategori-section',
        'semua-buku-section'
    ]);
}

/**
 * Print only specific section of all books
 */
function printSemuaBuku() {
    printSection('semua-buku-section');
}

/**
 * Print only borrower/member-related reports
 */
function printPeminjamReports() {
    printSection([
        'anggota-aktif-section',
        'peminjaman-kategori-section'
    ]);
}