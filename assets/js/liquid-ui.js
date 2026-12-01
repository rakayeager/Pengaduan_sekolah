/**
 * Liquid Glass UI Helpers — Theme Toggle & Live Table Filtering
 */
(function () {
    const STORAGE_KEY = 'pengaduan_theme';
    const root = document.documentElement;

    function applyTheme(theme) {
        if (theme === 'dark') {
            root.setAttribute('data-theme', 'dark');
        } else {
            root.removeAttribute('data-theme');
        }
        const icon = document.getElementById('theme-icon');
        if (icon) {
            icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        }
    }

    const saved = localStorage.getItem(STORAGE_KEY) || 'light';
    applyTheme(saved);

    window.toggleLiquidTheme = function () {
        const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        localStorage.setItem(STORAGE_KEY, next);
        applyTheme(next);
    };

    window.initTableFilter = function ({ searchInputId, tableBodyId, filterAttr = 'data-filter', emptyRowId }) {
        const searchInput = document.getElementById(searchInputId);
        const tbody = document.getElementById(tableBodyId);
        const chips = document.querySelectorAll('[data-chip-filter]');
        if (!tbody) return;

        let activeFilter = 'all';

        function applyFilters() {
            const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
            const rows = tbody.querySelectorAll('tr[data-searchable]');
            let visibleCount = 0;

            rows.forEach((row) => {
                const text = (row.getAttribute('data-searchable') || '').toLowerCase();
                const val = row.getAttribute(filterAttr) || '';
                const matchesSearch = !query || text.includes(query);
                const matchesChip = activeFilter === 'all' || val === activeFilter;

                if (matchesSearch && matchesChip) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (emptyRowId) {
                const emptyRow = document.getElementById(emptyRowId);
                if (emptyRow) {
                    emptyRow.style.display = visibleCount === 0 ? '' : 'none';
                }
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }

        chips.forEach((chip) => {
            chip.addEventListener('click', function () {
                chips.forEach((c) => c.classList.remove('active'));
                this.classList.add('active');
                activeFilter = this.getAttribute('data-chip-filter') || 'all';
                applyFilters();
            });
        });
    };
})();
