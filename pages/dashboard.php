<?php
$counts = [];
$countTables = [
    'petani'=>'Petani','lahan'=>'Lahan','barang'=>'Barang','gudang'=>'Gudang',
    'supplier'=>'Supplier','pembeli'=>'Pembeli','panen'=>'Data Panen','penjualan'=>'Transaksi Penjualan'
];
foreach ($countTables as $table=>$label) {
    $res = $conn->query("SELECT COUNT(*) AS total FROM `$table`");
    $counts[$table] = (int)($res->fetch_assoc()['total'] ?? 0);
}
$stokResult = $conn->query("SELECT COALESCE(SUM(jumlah_stok),0) AS total FROM stok_gudang");
$totalStok = (float)($stokResult->fetch_assoc()['total'] ?? 0);
$prefRow=$conn->query('SELECT preferences FROM users WHERE id='.(int)current_user()['id'])->fetch_assoc();
$userPref=json_decode($prefRow['preferences']??'{}',true)?:[];
$globalThreshold=$conn->query("SELECT setting_value FROM system_settings WHERE setting_key='low_stock_threshold'")->fetch_assoc()['setting_value'] ?? 10;
$threshold=(int)($userPref['low_stock']??$globalThreshold);
$lowStock=$conn->query('SELECT COUNT(*) AS total FROM stok_gudang WHERE jumlah_stok <= '.max(0,$threshold))->fetch_assoc()['total'] ?? 0;
$recent = $conn->query("SELECT p.id_Panen, p.tanggal_Panen, p.berat_kg, p.grade, l.nama_Lahan, b.nama_Barang
                        FROM panen p JOIN lahan l ON p.id_Lahan=l.id_Lahan
                        JOIN barang b ON p.id_Barang=b.id_Barang
                        ORDER BY p.tanggal_Panen DESC LIMIT 5");
?>
<section class="welcome-banner">
    <div><span class="eyebrow">SISTEM INFORMASI KELOMPOK TANI</span>
        <h2>Selamat Datang di SIM-Tani <span>🌱</span></h2>
        <p>Pantau data petani, persediaan gudang, distribusi pupuk, hasil panen, dan penjualan dengan lebih mudah.</p>
    </div>
    <div class="banner-mark">🌾</div>
</section>
<div class="alert <?= $lowStock>0?'alert-warning':'' ?>">Peringatan stok: <?= (int)$lowStock ?> item memiliki jumlah stok pada atau di bawah batas <?= number_format($threshold) ?> unit sesuai preferensi akun.</div>
<div class="section-heading"><div><h2>Ringkasan Sistem</h2><p>Ikhtisar data yang tersimpan di database.</p></div></div>
<div class="stats-grid">
    <?php
    $cards = [
        ['petani','Total Petani','♙','green'],
        ['barang','Jenis Barang','▣','blue'],
        ['gudang','Total Gudang','⌂','orange'],
        ['panen','Catatan Panen','🌾','purple'],
        ['lahan','Lahan Terdaftar','▧','teal'],
        ['supplier','Supplier','♧','pink'],
        ['pembeli','Pembeli','♙','yellow'],
        ['penjualan','Transaksi Penjualan','↗','indigo']
    ];
    foreach ($cards as [$key,$label,$icon,$color]): ?>
        <article class="stat-card">
            <div class="stat-icon <?= e($color) ?>"><?= e($icon) ?></div>
            <div><p><?= e($label) ?></p><strong><?= number_format($counts[$key]) ?></strong></div>
        </article>
    <?php endforeach; ?>
</div>
<div class="dashboard-columns">
    <section class="panel">
        <div class="panel-heading"><div><h3>Ringkasan Persediaan</h3><p>Total kuantitas stok pada seluruh gudang.</p></div><span class="panel-icon">▥</span></div>
        <div class="stock-total"><?= number_format($totalStok, 2, ',', '.') ?> <small>unit tercatat</small></div>
        <a class="text-link" href="index.php?page=stok_gudang">Lihat data stok →</a>
    </section>
    <section class="panel">
        <div class="panel-heading"><div><h3>Mulai Kelola Data</h3><p>Pintasan ke menu yang sering digunakan.</p></div></div>
        <div class="quick-links">
            <a href="index.php?page=petani">＋ Data Petani</a>
            <a href="index.php?page=barang">＋ Data Barang</a>
            <a href="index.php?page=penerimaan">＋ Penerimaan</a>
            <a href="index.php?page=panen">＋ Catat Panen</a>
        </div>
    </section>
</div>
<section class="panel recent-panel">
    <div class="panel-heading"><div><h3>Data Panen Terbaru</h3><p>Lima catatan panen terakhir.</p></div><a class="text-link" href="index.php?page=panen">Lihat semua →</a></div>
    <div class="table-wrap"><table class="data-table"><thead><tr><th>Tanggal</th><th>Lahan</th><th>Komoditas</th><th>Berat</th><th>Grade</th></tr></thead><tbody>
    <?php if ($recent && $recent->num_rows): while($row=$recent->fetch_assoc()): ?>
        <tr><td><?= e($row['tanggal_Panen']) ?></td><td><?= e($row['nama_Lahan']) ?></td><td><?= e($row['nama_Barang']) ?></td><td><?= number_format((float)$row['berat_kg'],2,',','.') ?> kg</td><td><span class="pill"><?= e($row['grade']) ?></span></td></tr>
    <?php endwhile; else: ?><tr><td colspan="5" class="empty-state">Belum ada catatan panen.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
