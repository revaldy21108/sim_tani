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
})();// Partikel dekoratif saat pointer bergerak di area banner dashboard.
document.addEventListener('DOMContentLoaded',()=>{const banner=document.querySelector('.welcome-banner');if(!banner)return;let last=0;banner.addEventListener('pointermove',e=>{const now=Date.now();if(now-last<45)return;last=now;const r=banner.getBoundingClientRect();const p=document.createElement('i');p.className='particle';p.style.left=(e.clientX-r.left)+'px';p.style.top=(e.clientY-r.top)+'px';p.style.setProperty('--dx',(Math.random()*70-35)+'px');p.style.setProperty('--dy',(Math.random()*-65-10)+'px');banner.appendChild(p);setTimeout(()=>p.remove(),1900);});});
