<?php
$config = $schema[$page];
$table = $config['table'];
$pk = $config['pk'];
$fields = $config['fields'];
$userPrefRow = $conn->query('SELECT preferences FROM users WHERE id='.(int)current_user()['id'])->fetch_assoc();
$userPrefs = json_decode($userPrefRow['preferences'] ?? '{}', true) ?: [];
$search = trim($_GET['cari'] ?? '');
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editRow = null;
if ($editId > 0) {
    $stmt = $conn->prepare("SELECT * FROM `$table` WHERE `$pk` = ?");
    $stmt->bind_param('i', $editId);
    $stmt->execute();
    $editRow = $stmt->get_result()->fetch_assoc();
}
$where = [];
$params = [];
$types = '';
if ($search !== '') {
    foreach ($fields as $column=>$field) {
        if (in_array($field['type'], ['text','tel','textarea','date','datetime-local'])) {
            $where[] = "`$column` LIKE ?";
            $params[] = "%$search%";
            $types .= 's';
        }
    }
}
$sql = "SELECT * FROM `$table`" . ($where ? " WHERE (" . implode(' OR ', $where) . ")" : "") . " ORDER BY `$pk` DESC";
$stmtList = $conn->prepare($sql);
$stmtList->execute($params);
$result = $stmtList->get_result();
$statusMessages = [
    'created'=>'Data berhasil ditambahkan.','updated'=>'Perubahan data berhasil disimpan.',
    'deleted'=>'Data berhasil dihapus.','invalid'=>'Mohon lengkapi seluruh kolom dengan benar.',
    'referenced'=>'Data tidak dapat dihapus karena masih digunakan oleh data lain.',
    'stock_error'=>'Transaksi tidak dapat diproses karena stok tidak mencukupi atau perubahan gudang tidak diizinkan. Periksa stok gudang dan detail transaksi.',
    'error'=>'Terjadi kesalahan. Periksa kembali data dan koneksi database.'
];
?>
<div class="page-intro"><div><span class="eyebrow">MANAJEMEN DATA</span><h2><?= e($config['title']) ?></h2><p>Tambah, cari, perbarui, dan kelola <?= strtolower(e($config['title'])) ?> SIM-Tani.</p></div></div>
<?php if (isset($_GET['status']) && isset($statusMessages[$_GET['status']])): ?>
    <div class="alert <?= in_array($_GET['status'],['error','invalid','referenced','stock_error'])?'alert-warning':'' ?>"><?= e($statusMessages[$_GET['status']]) ?></div>
<?php endif; ?>
<?php if (!is_admin()): ?><div class="alert">Mode akses User: Anda dapat melihat data, tetapi penambahan, perubahan, dan penghapusan data operasional hanya dapat dilakukan Administrator.</div><?php endif; ?>
<div class="data-layout">
    <?php if (is_admin()): ?><section class="panel form-panel">
        <div class="panel-heading"><div><h3><?= $editRow ? 'Ubah Data' : 'Tambah Data Baru' ?></h3><p>Isi informasi pada formulir berikut.</p></div></div>
        <form method="POST" action="actions/<?= $editRow ? 'edit' : 'tambah' ?>.php" class="record-form">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="page" value="<?= e($page) ?>">
            <?php if ($editRow): ?><input type="hidden" name="id" value="<?= (int)$editRow[$pk] ?>"><?php endif; ?>
            <?php foreach ($fields as $column=>$field):
                $value = $editRow[$column] ?? '';
                if (!$editRow && $column === 'id_Gudang' && !empty($userPrefs['default_warehouse'])) $value = (int)$userPrefs['default_warehouse'];
                if (!$editRow && ($field['type'] ?? '') === 'datetime-local') $value = date('Y-m-d\TH:i');
                if (!$editRow && ($field['type'] ?? '') === 'date') $value = date('Y-m-d');
                if (($field['type'] ?? '') === 'datetime-local' && $value) $value = date('Y-m-d\TH:i', strtotime($value));
            ?>
                <div class="form-group">
                    <label for="<?= e($column) ?>"><?= e($field['label']) ?><?= !empty($field['required'])?' <span>*</span>':'' ?></label>
                    <?php if ($field['type'] === 'select'): ?>
                        <?php $options = getOptions($conn, $field); ?>
                        <select id="<?= e($column) ?>" name="<?= e($column) ?>" <?= !empty($field['required'])?'required':'' ?>>
                            <option value="">Pilih <?= e(strtolower($field['label'])) ?></option>
                            <?php foreach ($options as $option): ?><option value="<?= (int)$option['id'] ?>" <?= (string)$value === (string)$option['id']?'selected':'' ?>><?= e($option['label']) ?> (ID <?= (int)$option['id'] ?>)</option><?php endforeach; ?>
                        </select>
                    <?php elseif ($field['type'] === 'textarea'): ?>
                        <textarea id="<?= e($column) ?>" name="<?= e($column) ?>" rows="3" <?= !empty($field['required'])?'required':'' ?>><?= e($value) ?></textarea>
                    <?php else: ?>
                        <input id="<?= e($column) ?>" type="<?= e($field['type']) ?>" name="<?= e($column) ?>" value="<?= e($value) ?>"
                            <?= isset($field['step'])?'step="'.e($field['step']).'"':'' ?>
                            <?= isset($field['min'])?'min="'.e($field['min']).'"':'' ?>
                            <?= isset($field['placeholder'])?'placeholder="'.e($field['placeholder']).'"':'' ?>
                            <?= !empty($field['required'])?'required':'' ?>>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <div class="form-actions"><button class="btn btn-primary" type="submit"><?= $editRow?'Simpan Perubahan':'Simpan Data' ?></button><?php if($editRow): ?><a class="btn btn-light" href="index.php?page=<?= e($page) ?>">Batal</a><?php endif; ?></div>
        </form>
    </section><?php endif; ?>
    <section class="panel list-panel">
        <div class="panel-heading list-heading"><div><h3>Daftar <?= e($config['title']) ?></h3><p><?= number_format($result->num_rows) ?> data ditemukan.</p></div>
            <form class="search-form" method="GET"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="page" value="<?= e($page) ?>"><input type="search" name="cari" value="<?= e($search) ?>" placeholder="Cari data..."><button class="btn btn-primary" type="submit">Cari</button><?php if($search!==''): ?><a class="btn btn-light" href="index.php?page=<?= e($page) ?>">Reset</a><?php endif; ?></form>
        </div>
        <div class="table-wrap"><table class="data-table"><thead><tr><th>ID</th><?php foreach($fields as $field): ?><th><?= e($field['label']) ?></th><?php endforeach; ?><?php if(is_admin()): ?><th>Aksi</th><?php endif; ?></tr></thead><tbody>
        <?php if ($result->num_rows): while($row=$result->fetch_assoc()): ?>
            <tr><td>#<?= (int)$row[$pk] ?></td>
            <?php foreach($fields as $column=>$field): $display = displayValue($conn,$table,$column,$row[$column],$field); ?>
                <td><?= e($display) ?></td>
            <?php endforeach; ?>
            <?php if(is_admin()): ?><td><div class="row-actions"><a class="btn-icon edit" title="Edit" href="index.php?page=<?= e($page) ?>&edit=<?= (int)$row[$pk] ?>">✎</a>
                <form method="POST" action="actions/hapus.php" onsubmit="return confirm('Hapus data ini? Data yang masih memiliki relasi tidak dapat dihapus.');"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="page" value="<?= e($page) ?>"><input type="hidden" name="id" value="<?= (int)$row[$pk] ?>"><button class="btn-icon delete" title="Hapus" type="submit">×</button></form></div></td><?php endif; ?></tr>
        <?php endwhile; else: ?><tr><td colspan="<?= count($fields)+(is_admin()?2:1) ?>" class="empty-state">Belum ada data. Silakan tambahkan melalui formulir.</td></tr><?php endif; ?>
        </tbody></table></div>
    </section>
</div>
