<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin(); verify_csrf();
require_once __DIR__ . '/../includes/stock.php';
$schema = require __DIR__ . '/../config/schema.php';
$page = $_POST['page'] ?? '';
if (!isset($schema[$page])) { header('Location: ../index.php'); exit; }
$config = $schema[$page];
$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) { header("Location: ../index.php?page=$page&status=invalid"); exit; }
$columns = array_keys($config['fields']);
$sets = []; $values = [];
foreach ($config['fields'] as $column=>$field) {
    $value = trim((string)($_POST[$column] ?? ''));
    if (!empty($field['required']) && $value === '') { header("Location: ../index.php?page=$page&status=invalid"); exit; }
    if (($field['type'] ?? '') === 'datetime-local' && $value !== '') $value = str_replace('T',' ',$value) . (strlen($value)===16?':00':'');
    if (($field['type'] ?? '') === 'number' && ($value === '' || !is_numeric($value) || (isset($field['min']) && (float)$value < (float)$field['min']))) { header("Location: ../index.php?page=$page&status=invalid"); exit; }
    $sets[] = "`$column` = ?"; $values[] = $value;
}
$values[] = $id; $table = $config['table']; $pk = $config['pk'];
try {
    $conn->begin_transaction();
    $old = stock_row_by_id($conn, $table, $pk, $id);
    if (!$old) throw new RuntimeException('Data tidak ditemukan.');

    // Gudang pada transaksi induk tidak boleh dipindah setelah detail dibuat.
    $parentDetails = [
        'penerimaan'=>['detail_penerimaan','id_Penerimaan'],
        'distribusi'=>['detail_distribusi_pupuk','id_Distribusi'],
        'penjualan'=>['detail_penjualan','id_Penjualan'],
    ];
    if (isset($parentDetails[$page]) && (int)$old['id_Gudang'] !== (int)($_POST['id_Gudang'] ?? 0)) {
        [$detailTable,$fk] = $parentDetails[$page];
        $check = $conn->prepare("SELECT COUNT(*) AS total FROM `$detailTable` WHERE `$fk` = ?");
        $check->bind_param('i', $id); $check->execute();
        if ((int)$check->get_result()->fetch_assoc()['total'] > 0) throw new RuntimeException('Gudang tidak dapat diubah karena transaksi sudah memiliki detail.');
    }

    if (in_array($page, ['detail_penerimaan','detail_distribusi_pupuk','detail_penjualan','panen'], true)) {
        stock_detail_delta($conn, $page, $old, -1); // Batalkan dampak data lama.
    }

    $stmt = $conn->prepare("UPDATE `$table` SET " . implode(',',$sets) . " WHERE `$pk` = ?");
    $stmt->execute($values);

    if (in_array($page, ['detail_penerimaan','detail_distribusi_pupuk','detail_penjualan'], true)) {
        $meta = stock_transaction_meta($page);
        $newRow = [$meta['parent_fk'] => (int)($_POST[$meta['parent_fk']] ?? 0), $meta['item'] => (int)($_POST[$meta['item']] ?? 0), $meta['qty'] => (float)($_POST[$meta['qty']] ?? 0)];
        stock_detail_delta($conn, $page, $newRow, 1);
    } elseif ($page === 'panen') {
        $newRow = ['id_Gudang'=>(int)$_POST['id_Gudang'], 'id_Barang'=>(int)$_POST['id_Barang'], 'berat_kg'=>(float)$_POST['berat_kg']];
        stock_detail_delta($conn, $page, $newRow, 1);
    }
    $conn->commit();
    header("Location: ../index.php?page=$page&status=updated");
} catch (Throwable $e) {
    $conn->rollback();
    $msg = strtolower($e->getMessage());
    $status = (str_contains($msg,'stok') || str_contains($msg,'gudang tidak dapat')) ? 'stock_error' : 'error';
    header("Location: ../index.php?page=$page&status=$status");
}
exit;
