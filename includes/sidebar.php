<?php
$masterMenu = [
    'petani'=>'Data Petani','lahan'=>'Data Lahan','supplier'=>'Data Supplier',
    'pembeli'=>'Data Pembeli','kategori_barang'=>'Kategori Barang',
    'barang'=>'Data Barang','gudang'=>'Data Gudang','stok_gudang'=>'Stok Gudang'
];
$transactionMenu = [
    'penerimaan'=>'Penerimaan Barang','detail_penerimaan'=>'Detail Penerimaan',
    'distribusi'=>'Distribusi Pupuk','detail_distribusi_pupuk'=>'Detail Distribusi',
    'panen'=>'Data Panen','penjualan'=>'Penjualan','detail_penjualan'=>'Detail Penjualan'
];
?>
<aside class="sidebar" id="sidebar">
    <a class="brand" href="index.php">
        <img src="assets/images/logo.svg" alt="Logo SIM-Tani" class="brand-logo">
        <span class="brand-text"><strong>SIM-Tani</strong><small>Manajemen Pertanian</small></span>
    </a>
    <div class="menu-label">MENU UTAMA</div>
    <nav class="menu">
        <a href="index.php?page=dashboard" class="<?= $page === 'dashboard' ? 'active' : '' ?>">
            <span class="nav-icon">▦</span> Dashboard
        </a>
        <div class="menu-label">DATA MASTER</div>
        <?php foreach ($masterMenu as $key=>$label): ?>
            <a href="index.php?page=<?= e($key) ?>" class="<?= $page === $key ? 'active' : '' ?>">
                <span class="nav-icon"><?= e(['petani'=>'♙','lahan'=>'▧','supplier'=>'♧','pembeli'=>'♙','kategori_barang'=>'▤','barang'=>'▣','gudang'=>'⌂','stok_gudang'=>'▥'][$key]) ?></span>
                <?= e($label) ?>
            </a>
        <?php endforeach; ?>
        <div class="menu-label">TRANSAKSI</div>
        <?php foreach ($transactionMenu as $key=>$label): ?>
            <a href="index.php?page=<?= e($key) ?>" class="<?= $page === $key ? 'active' : '' ?>">
                <span class="nav-icon">↗</span> <?= e($label) ?>
            </a>
        <?php endforeach; ?>
        <div class="menu-label">AKUN</div>
        <a href="index.php?page=settings" class="<?= $page === 'settings' ? 'active' : '' ?>"><span class="nav-icon">⚙</span> Pengaturan Akun</a>
        <?php if (is_admin()): ?><a href="index.php?page=users" class="<?= $page === 'users' ? 'active' : '' ?>"><span class="nav-icon">♧</span> Manajemen Pengguna</a><?php endif; ?>
        <a href="auth/logout.php"><span class="nav-icon">↪</span> Logout</a>
    </nav>
    <div class="sidebar-bottom"><span class="version">SIM-Tani v1.2</span><small>Sistem Informasi Kelompok Tani</small></div>
</aside>
