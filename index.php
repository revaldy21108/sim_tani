<?php
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/auth.php";
require_login();
refresh_user($conn);
$schema = require __DIR__ . "/config/schema.php";

$page = $_GET['page'] ?? 'dashboard';
$allowedPages = array_merge(['dashboard','settings','users'], array_keys($schema));
if (!in_array($page, $allowedPages, true)) {
    $page = 'dashboard';
}
$pageTitle = $page === 'dashboard' ? 'Dashboard' : (['settings'=>'Pengaturan Akun','users'=>'Manajemen Pengguna'][$page] ?? ($schema[$page]['title'] ?? 'SIM-Tani'));
if ($page === 'users' && !is_admin()) { http_response_code(403); exit('Akses ditolak.'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#176638" id="themeColorMeta">
    <script>
        (function () {
            try {
                const savedTheme = localStorage.getItem('simTaniTheme');
                if (savedTheme === 'dark' || savedTheme === 'light') {
                    document.documentElement.setAttribute('data-theme', savedTheme);
                }
            } catch (error) {
                // Jika penyimpanan browser tidak tersedia, gunakan tema terang.
            }
        })();
    </script>
    <title><?= e($pageTitle) ?> | SIM-Tani</title>
    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . "/includes/sidebar.php"; ?>
    <main class="main-content">
        <?php include __DIR__ . "/includes/header.php"; ?>
        <section class="content">
            <?php
            $file = __DIR__ . "/pages/" . $page . ".php";
            if ($page === 'settings') {
                include __DIR__ . "/pages/settings.php";
            } elseif ($page === 'users') {
                include __DIR__ . "/pages/users.php";
            } elseif (is_file($file)) {
                include $file;
            } elseif ($page === 'dashboard') {
                include __DIR__ . "/pages/dashboard.php";
            } else {
                include __DIR__ . "/pages/data.php";
            }
            ?>
        </section>
        <?php include __DIR__ . "/includes/footer.php"; ?>
    </main>
    <script src="assets/js/app.js?v=4"></script>
</body>
</html>
