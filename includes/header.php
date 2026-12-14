<header class="topbar">
    <div class="topbar-title">
        <button class="mobile-menu" id="mobileMenu" aria-label="Buka menu">☰</button>
        <div><h1><?= e($pageTitle) ?></h1><p>Kelola informasi pertanian dalam satu sistem terintegrasi.</p></div>
    </div>
    <div class="topbar-actions">
        <button class="theme-toggle" id="themeToggle" type="button"
                aria-label="Aktifkan mode gelap" title="Aktifkan mode gelap">
            <span class="theme-toggle-icon" id="themeToggleIcon" aria-hidden="true">☾</span>
            <span class="theme-toggle-text" id="themeToggleText">Mode Gelap</span>
        </button>
        <div class="profile">
            <div class="avatar"><?= e(strtoupper(substr(current_user()['name'] ?? 'U',0,1))) ?></div>
            <div><strong><?= e(current_user()['name'] ?? 'Pengguna') ?></strong><small><?= is_admin() ? 'Administrator' : 'User' ?></small></div>
            <a class="profile-settings" href="index.php?page=settings" title="Pengaturan akun">⚙</a>
        </div>
    </div>
</header>
