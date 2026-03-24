(() => {
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggle = document.getElementById('sidebarToggle');

    const openSidebar = () => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
    };

    const closeSidebar = () => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
    };

    if (toggle) toggle.addEventListener('click', openSidebar);
    if (backdrop) backdrop.addEventListener('click', closeSidebar);

    const themeKey = 'admin_theme';
    const themeToggle = document.getElementById('themeToggle');
    const themeToggleIcon = document.getElementById('themeToggleIcon');
    const themeToggleText = document.getElementById('themeToggleText');

    const getTheme = () => document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';

    const updateThemeUi = (theme) => {
        if (!themeToggle) return;
        themeToggle.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
        if (themeToggleText) themeToggleText.textContent = theme === 'dark' ? 'Dark' : 'Light';
        if (themeToggleIcon) themeToggleIcon.textContent = theme === 'dark' ? 'DK' : 'LT';
    };

    const applyTheme = (theme) => {
        document.documentElement.setAttribute('data-theme', theme);
        try {
            localStorage.setItem(themeKey, theme);
        } catch (e) {
            // Ignore storage errors
        }
        updateThemeUi(theme);
    };

    updateThemeUi(getTheme());

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const nextTheme = getTheme() === 'dark' ? 'light' : 'dark';
            applyTheme(nextTheme);
        });
    }

    window.apiRequest = async (endpoint, options = {}) => {
        const config = {
            method: options.method || 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-Token': window.APP?.csrfToken || '',
                ...(options.headers || {}),
            },
        };

        if (options.body instanceof FormData) {
            config.body = options.body;
        } else if (options.body) {
            config.headers['Content-Type'] = 'application/json';
            config.body = JSON.stringify(options.body);
        }

        const response = await fetch(endpoint, config);
        const data = await response.json();

        if (!response.ok || data.success === false) {
            throw new Error(data.message || 'Request failed');
        }

        return data;
    };

    window.showToast = (icon, title) => {
        if (!window.Swal) return;
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon,
            title,
            showConfirmButton: false,
            timer: 2200,
            timerProgressBar: true,
            customClass: {
                popup: 'rounded-xl'
            }
        });
    };

    window.badgeClass = (value) => {
        if (!value) return 'badge-pill badge-inactive';
        const lower = String(value).toLowerCase();
        if (lower === 'active') return 'badge-pill badge-active';
        if (lower === 'completed') return 'badge-pill badge-completed';
        return `badge-pill badge-${lower}`;
    };

    window.createPageButton = (label, page, disabled, active, onClick) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.textContent = label;
        btn.disabled = !!disabled;
        btn.className = `page-btn${active ? ' active' : ''}`;
        if (!disabled) {
            btn.addEventListener('click', () => onClick(page));
        }
        return btn;
    };
})();

