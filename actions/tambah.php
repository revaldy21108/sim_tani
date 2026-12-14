<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin(); verify_csrf();
require_once __DIR__ . '/../includes/stock.php';
$schema = require __DIR__ . '/../config/schema.php';
$page = $_POST['page'] ?? '';
if (!isset($schema[$page])) { header('Location: ../index.php'); exit; }
$config = $schema[$page];
$columns = array_keys($config['fields']);
$values = [];
foreach ($config['fields'] as $column=>$field) {
    $value = trim((string)($_POST[$column] ?? ''));
    if (!empty($field['required']) && $value === '') { header("Location: ../index.php?page=$page&status=invalid"); exit; }
    if (($field['type'] ?? '') === 'datetime-local' && $value !== '') $value = str_replace('T',' ',$value) . (strlen($value)===16?':00':'');
    if (($field['type'] ?? '') === 'number' && ($value === '' || !is_numeric($value) || (isset($field['min']) && (float)$value < (float)$field['min']))) { header("Location: ../index.php?page=$page&status=invalid"); exit; }
    $values[] = $value;
}
$table = $config['table'];
$colSql = implode(',', array_map(fn($c)=>"`$c`",$columns));
$placeholders = implode(',', array_fill(0,count($columns),'?'));
try {
    $conn->begin_transaction();
    $stmt = $conn->prepare("INSERT INTO `$table` ($colSql) VALUES ($placeholders)");
    $stmt->execute($values);
    $newId = (int)$conn->insert_id;

    if (in_array($page, ['detail_penerimaan','detail_distribusi_pupuk','detail_penjualan'], true)) {
        $meta = stock_transaction_meta($page);
        $row = [$meta['parent_fk'] => (int)($_POST[$meta['parent_fk']] ?? 0), $meta['item'] => (int)($_POST[$meta['item']] ?? 0), $meta['qty'] => (float)($_POST[$meta['qty']] ?? 0)];
        stock_detail_delta($conn, $page, $row, 1);
    } elseif ($page === 'panen') {
        $row = ['id_Gudang'=>(int)$_POST['id_Gudang'], 'id_Barang'=>(int)$_POST['id_Barang'], 'berat_kg'=>(float)$_POST['berat_kg']];
        stock_detail_delta($conn, $page, $row, 1);
    }
    $conn->commit();
    header("Location: ../index.php?page=$page&status=created");
} catch (Throwable $e) {
    $conn->rollback();
    $status = str_contains(strtolower($e->getMessage()), 'stok') ? 'stock_error' : 'error';
    header("Location: ../index.php?page=$page&status=$status");
}
exit;
