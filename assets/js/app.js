(function () {
    'use strict';

    const root = document.documentElement;

    function getSavedTheme() {
        try {
            const saved = window.localStorage.getItem('simTaniTheme');
            return saved === 'dark' || saved === 'light' ? saved : null;
        } catch (error) {
            return null;
        }
    }

    function applyTheme(theme) {
        const selected = theme === 'dark' ? 'dark' : 'light';
        root.setAttribute('data-theme', selected);

        const icon = document.getElementById('themeToggleIcon');
        const label = document.getElementById('themeToggleText');
        const button = document.getElementById('themeToggle');
        const meta = document.getElementById('themeColorMeta');
        const dark = selected === 'dark';

        if (icon) icon.textContent = dark ? '☀' : '☾';
        if (label) label.textContent = dark ? 'Mode Terang' : 'Mode Gelap';
        if (button) {
            const accessibleLabel = dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap';
            button.setAttribute('aria-label', accessibleLabel);
            button.setAttribute('title', accessibleLabel);
            button.setAttribute('aria-pressed', dark ? 'true' : 'false');
        }
        if (meta) meta.setAttribute('content', dark ? '#111a14' : '#176638');
    }

    // Terapkan tema tersimpan segera setelah elemen halaman tersedia.
    let currentTheme = getSavedTheme() || root.getAttribute('data-theme') || 'light';
    applyTheme(currentTheme);

    // Script dimuat di bagian akhir body, jadi tombol sudah tersedia.
    const themeButton = document.getElementById('themeToggle');
    if (themeButton) {
        themeButton.addEventListener('click', function (event) {
            event.preventDefault();
            currentTheme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            applyTheme(currentTheme);

            try {
                window.localStorage.setItem('simTaniTheme', currentTheme);
            } catch (error) {
                // Pergantian tema tetap berjalan meskipun penyimpanan diblokir.
            }
        });
    }

    // Navigasi sidebar pada layar kecil.
    const mobileButton = document.getElementById('mobileMenu');
    const sidebar = document.getElementById('sidebar');
    if (mobileButton && sidebar) {
        mobileButton.addEventListener('click', function () {
            sidebar.classList.toggle('sidebar-open');
        });
    }
})();