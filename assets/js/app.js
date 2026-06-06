// ============================================================
// IT Tracker - Main JavaScript
// File: assets/js/app.js
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // ---- Auto-dismiss alerts after 4 seconds ----
    const alerts = document.querySelectorAll('.alert-auto-dismiss');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    // ---- Sidebar toggle for mobile ----
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
    }

    // ---- Confirm delete dialogs ----
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function (e) {
            const msg = this.getAttribute('data-confirm') || 'Are you sure?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

    // ---- Search bar: uppercase SNID input ----
    const snidInputs = document.querySelectorAll('input[name="snid"], input[name="q"], input[name="serial_number"]');
    snidInputs.forEach(input => {
        input.addEventListener('input', function () {
            // Allow both uppercase and lowercase but trim spaces
            this.value = this.value.trimStart();
        });
    });

    // ---- DataTable-style sort (simple) ----
    document.querySelectorAll('th[data-sort]').forEach(th => {
        th.style.cursor = 'pointer';
        th.addEventListener('click', function () {
            const table = this.closest('table');
            const tbody = table.querySelector('tbody');
            const col = Array.from(this.parentElement.children).indexOf(this);
            const rows = Array.from(tbody.querySelectorAll('tr'));
            const asc = this.dataset.order !== 'asc';
            this.dataset.order = asc ? 'asc' : 'desc';
            rows.sort((a, b) => {
                const aText = a.children[col]?.textContent.trim() || '';
                const bText = b.children[col]?.textContent.trim() || '';
                return asc ? aText.localeCompare(bText) : bText.localeCompare(aText);
            });
            rows.forEach(row => tbody.appendChild(row));
        });
    });

    // ---- Table search filter ----
    const tableSearch = document.getElementById('tableSearch');
    if (tableSearch) {
        tableSearch.addEventListener('input', function () {
            const q = this.value.toLowerCase();
            document.querySelectorAll('table tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    }

    // ---- Highlight active nav item ----
    const currentPath = window.location.pathname.split('/').pop();
    document.querySelectorAll('.nav-item').forEach(item => {
        const href = item.getAttribute('href');
        if (href && href.includes(currentPath) && currentPath !== '') {
            item.classList.add('active');
        }
    });
});
