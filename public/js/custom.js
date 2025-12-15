// ===== Custom JavaScript for LPPM Frontend =====

document.addEventListener('DOMContentLoaded', function () {
    // ===== Initialize Tooltips & Popovers =====
    initializeBootstrapComponents();

    // ===== Sidebar Toggle =====
    setupSidebarToggle();

    // ===== Active Menu Highlight =====
    highlightActiveMenu();

    // ===== Form Validation =====
    setupFormValidation();
});

/**
 * Initialize Bootstrap Tooltips and Popovers
 */
function initializeBootstrapComponents() {
    // Tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
}

/**
 * Setup Sidebar Toggle for Mobile
 */
function setupSidebarToggle() {
    const toggleBtn = document.querySelector('.toggle-sidebar');
    const sidebar = document.querySelector('.sidebar');

    if (!toggleBtn || !sidebar) return;

    toggleBtn.addEventListener('click', function () {
        sidebar.classList.toggle('show');
        document.body.classList.toggle('sidebar-open');
    });

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function (event) {
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isClickOnToggle = toggleBtn.contains(event.target);

        if (!isClickInsideSidebar && !isClickOnToggle && window.innerWidth <= 768) {
            sidebar.classList.remove('show');
            document.body.classList.remove('sidebar-open');
        }
    });
}

/**
 * Highlight Active Menu Item Based on Current URL
 */
function highlightActiveMenu() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');

    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        
        // Remove active class from all links
        link.classList.remove('active');

        // Add active class to matching link
        if (href && currentPath.includes(href.replace(/^\//, ''))) {
            link.classList.add('active');
            
            // If inside dropdown, also mark parent dropdown toggle as active
            const dropdownParent = link.closest('.dropdown');
            if (dropdownParent) {
                const dropdownToggle = dropdownParent.querySelector('.dropdown-toggle');
                if (dropdownToggle) {
                    dropdownToggle.classList.add('active');
                }
            }
        }
    });
}

/**
 * Setup Bootstrap Form Validation
 */
function setupFormValidation() {
    const forms = document.querySelectorAll('.needs-validation');

    forms.forEach(form => {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
}

/**
 * Display Toast Notifications
 * Usage: showToast('Success', 'Action completed successfully!', 'success');
 */
function showToast(title, message, type = 'info') {
    const toastHTML = `
        <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-${type} text-white">
                <strong class="me-auto">${title}</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;

    const toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        const container = document.createElement('div');
        container.className = 'toast-container position-fixed top-0 end-0 p-3';
        document.body.appendChild(container);
    }

    const toastElement = document.createElement('div');
    toastElement.innerHTML = toastHTML;
    document.querySelector('.toast-container').appendChild(toastElement);

    const toast = new bootstrap.Toast(toastElement.querySelector('.toast'));
    toast.show();

    // Remove toast element after it's hidden
    toastElement.addEventListener('hidden.bs.toast', function () {
        toastElement.remove();
    });
}

/**
 * Format Date to Indonesian Format
 */
function formatDateID(date) {
    const options = {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        locale: 'id-ID'
    };
    return new Date(date).toLocaleDateString('id-ID', options);
}

/**
 * Format Currency
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(amount);
}

/**
 * Confirm Delete Action
 */
function confirmDelete(message = 'Apakah Anda yakin ingin menghapus data ini?') {
    return confirm(message);
}

/**
 * Setup File Input Preview
 */
function setupFilePreview(inputSelector, previewSelector) {
    const fileInput = document.querySelector(inputSelector);
    const preview = document.querySelector(previewSelector);

    if (fileInput && preview) {
        fileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    preview.src = event.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    }
}

/**
 * Debounce Function for Search/Filter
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
 * Table Row Click Handler
 */
function setupTableRowClick(tableSelector, callback) {
    const table = document.querySelector(tableSelector);
    if (!table) return;

    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        row.style.cursor = 'pointer';
        row.addEventListener('click', function () {
            callback(this);
        });
    });
}

/**
 * Initialize Filter/Search in Tables
 */
function setupTableFilter(inputSelector, tableSelector) {
    const searchInput = document.querySelector(inputSelector);
    const table = document.querySelector(tableSelector);

    if (!searchInput || !table) return;

    const debouncedFilter = debounce(function () {
        const filterValue = searchInput.value.toLowerCase();
        const rows = table.querySelectorAll('tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filterValue) ? '' : 'none';
        });
    }, 300);

    searchInput.addEventListener('keyup', debouncedFilter);
}

/**
 * Setup Collapsible Sections
 */
function setupCollapsible() {
    const collapseElements = document.querySelectorAll('[data-bs-toggle="collapse"]');
    collapseElements.forEach(element => {
        element.addEventListener('click', function () {
            const targetId = this.getAttribute('data-bs-target') || this.getAttribute('href');
            const target = document.querySelector(targetId);
            if (target) {
                new bootstrap.Collapse(target, { toggle: true });
            }
        });
    });
}

/**
 * Count Down Timer
 */
function setupCountdown(elementSelector, endDate) {
    const element = document.querySelector(elementSelector);
    if (!element) return;

    const updateCountdown = () => {
        const now = new Date().getTime();
        const distance = new Date(endDate).getTime() - now;

        if (distance <= 0) {
            element.innerHTML = 'Waktu Habis';
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        element.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
    };

    updateCountdown();
    setInterval(updateCountdown, 1000);
}

/**
 * Export Table to CSV
 */
function exportTableToCSV(tableSelector, filename = 'export.csv') {
    const table = document.querySelector(tableSelector);
    if (!table) return;

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = Array.from(cols).map(col => {
            return '"' + col.textContent.trim().replace(/"/g, '""') + '"';
        });
        csv.push(rowData.join(','));
    });

    downloadCSV(csv.join('\n'), filename);
}

/**
 * Download CSV Helper
 */
function downloadCSV(csv, filename) {
    const link = document.createElement('a');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);

    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

/**
 * Print Page
 */
function printPage(elementSelector = null) {
    if (elementSelector) {
        const element = document.querySelector(elementSelector);
        if (!element) return;

        const printWindow = window.open('', '', 'height=600,width=800');
        printWindow.document.write('<pre>' + element.innerHTML + '</pre>');
        printWindow.document.close();
        printWindow.print();
    } else {
        window.print();
    }
}

// Export functions for use in templates
window.customFunctions = {
    showToast,
    formatDateID,
    formatCurrency,
    confirmDelete,
    setupFilePreview,
    setupTableRowClick,
    setupTableFilter,
    setupCollapsible,
    setupCountdown,
    exportTableToCSV,
    printPage
};
