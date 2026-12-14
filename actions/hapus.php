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
$table = $config['table']; $pk = $config['pk'];

$references = [
    ['table'=>'lahan','column'=>'id_Petani','route'=>'petani'],
    ['table'=>'barang','column'=>'id_Kategori','route'=>'kategori_barang'],
    ['table'=>'stok_gudang','column'=>'id_Gudang','route'=>'gudang'],
    ['table'=>'stok_gudang','column'=>'id_barang','route'=>'barang'],
    ['table'=>'penerimaan','column'=>'id_Supplier','route'=>'supplier'],
    ['table'=>'penerimaan','column'=>'id_Gudang','route'=>'gudang'],
    ['table'=>'detail_penerimaan','column'=>'id_Penerimaan','route'=>'penerimaan'],
    ['table'=>'detail_penerimaan','column'=>'id_Barang','route'=>'barang'],
    ['table'=>'distribusi_pupuk','column'=>'id_Petani','route'=>'petani'],
    ['table'=>'distribusi_pupuk','column'=>'id_Gudang','route'=>'gudang'],
    ['table'=>'detail_distribusi_pupuk','column'=>'id_Distribusi','route'=>'distribusi'],
    ['table'=>'detail_distribusi_pupuk','column'=>'id_Barang','route'=>'barang'],
    ['table'=>'panen','column'=>'id_Lahan','route'=>'lahan'],
    ['table'=>'panen','column'=>'id_Barang','route'=>'barang'],
    ['table'=>'panen','column'=>'id_Gudang','route'=>'gudang'],
    ['table'=>'penjualan','column'=>'id_Pembeli','route'=>'pembeli'],
    ['table'=>'penjualan','column'=>'id_Gudang','route'=>'gudang'],
    ['table'=>'detail_penjualan','column'=>'id_Penjualan','route'=>'penjualan'],
    ['table'=>'detail_penjualan','column'=>'id_Barang','route'=>'barang'],
];
try {
    $conn->begin_transaction();
    foreach ($references as $ref) {
        if ($ref['route'] === $page) {
            $stmtCheck = $conn->prepare("SELECT COUNT(*) AS total FROM `{$ref['table']}` WHERE `{$ref['column']}` = ?");
            $stmtCheck->bind_param('i',$id); $stmtCheck->execute();
            if ((int)$stmtCheck->get_result()->fetch_assoc()['total'] > 0) {
                $conn->rollback(); header("Location: ../index.php?page=$page&status=referenced"); exit;
            }
        }
    }

    if (in_array($page, ['detail_penerimaan','detail_distribusi_pupuk','detail_penjualan','panen'], true)) {
        $old = stock_row_by_id($conn, $table, $pk, $id);
        if ($old) stock_detail_delta($conn, $page, $old, -1); // Kembalikan stok sebelum data dihapus.
    }
    $stmt = $conn->prepare("DELETE FROM `$table` WHERE `$pk` = ?");
    $stmt->bind_param('i',$id); $stmt->execute();
    $conn->commit();
    header("Location: ../index.php?page=$page&status=deleted");
} catch (Throwable $e) {
    $conn->rollback();
    $msg = strtolower($e->getMessage());
    $status = str_contains($msg,'stok') ? 'stock_error' : 'error';
    header("Location: ../index.php?page=$page&status=$status");
}
exit;
