<?php
/**
 * Pengelolaan stok otomatis SIM-Tani.
 * Penerimaan dan panen menambah stok; distribusi dan penjualan mengurangi stok.
 */

function stock_transaction_meta(string $page): ?array
{
    $map = [
        'detail_penerimaan' => ['parent_table'=>'penerimaan','parent_pk'=>'id_Penerimaan','parent_fk'=>'id_Penerimaan','sign'=>1,'qty'=>'jumlah','item'=>'id_Barang'],
        'detail_distribusi_pupuk' => ['parent_table'=>'distribusi_pupuk','parent_pk'=>'id_Distribusi','parent_fk'=>'id_Distribusi','sign'=>-1,'qty'=>'jumlah','item'=>'id_Barang'],
        'detail_penjualan' => ['parent_table'=>'penjualan','parent_pk'=>'id_Penjualan','parent_fk'=>'id_Penjualan','sign'=>-1,'qty'=>'jumlah','item'=>'id_Barang'],
    ];
    return $map[$page] ?? null;
}

function stock_get_parent_warehouse(mysqli $conn, array $meta, int $parentId, bool $lock = false): int
{
    $sql = "SELECT id_Gudang FROM `{$meta['parent_table']}` WHERE `{$meta['parent_pk']}` = ?" . ($lock ? ' FOR UPDATE' : '');
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $parentId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) throw new RuntimeException('Transaksi induk tidak ditemukan.');
    return (int)$row['id_Gudang'];
}

function stock_adjust(mysqli $conn, int $warehouseId, int $itemId, float $delta): void
{
    if ($warehouseId <= 0 || $itemId <= 0 || abs($delta) < 0.000001) {
        if ($warehouseId <= 0 || $itemId <= 0) throw new RuntimeException('Gudang atau barang tidak valid.');
        return;
    }

    // Lock row yang ada untuk mencegah dua transaksi mengubah stok bersamaan.
    $stmt = $conn->prepare('SELECT id_Stok_Gudang, jumlah_stok FROM stok_gudang WHERE id_Gudang = ? AND id_barang = ? FOR UPDATE');
    $stmt->bind_param('ii', $warehouseId, $itemId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row) {
        if ($delta < 0) {
            $needed = abs($delta);
            $update = $conn->prepare('UPDATE stok_gudang SET jumlah_stok = jumlah_stok + ?, updated_at = NOW() WHERE id_Stok_Gudang = ? AND jumlah_stok >= ?');
            $update->bind_param('did', $delta, $row['id_Stok_Gudang'], $needed);
            $update->execute();
            if ($update->affected_rows !== 1) {
                throw new RuntimeException('Stok tidak mencukupi. Stok tersedia: ' . number_format((float)$row['jumlah_stok'], 2, ',', '.') . '.');
            }
        } else {
            $update = $conn->prepare('UPDATE stok_gudang SET jumlah_stok = jumlah_stok + ?, updated_at = NOW() WHERE id_Stok_Gudang = ?');
            $update->bind_param('di', $delta, $row['id_Stok_Gudang']);
            $update->execute();
        }
        return;
    }

    if ($delta < 0) throw new RuntimeException('Stok barang di gudang ini belum tersedia. Catat stok awal atau penerimaan terlebih dahulu.');
    $insert = $conn->prepare('INSERT INTO stok_gudang (id_Gudang, id_barang, jumlah_stok, updated_at) VALUES (?, ?, ?, NOW())');
    $insert->bind_param('iid', $warehouseId, $itemId, $delta);
    $insert->execute();
}

function stock_detail_delta(mysqli $conn, string $page, array $row, float $multiplier = 1): void
{
    if ($page === 'panen') {
        stock_adjust($conn, (int)$row['id_Gudang'], (int)$row['id_Barang'], (float)$row['berat_kg'] * $multiplier);
        return;
    }
    $meta = stock_transaction_meta($page);
    if (!$meta) return;
    $warehouseId = stock_get_parent_warehouse($conn, $meta, (int)$row[$meta['parent_fk']], true);
    stock_adjust($conn, $warehouseId, (int)$row[$meta['item']], (float)$row[$meta['qty']] * $meta['sign'] * $multiplier);
}

function stock_row_by_id(mysqli $conn, string $table, string $pk, int $id): ?array
{
    $stmt = $conn->prepare("SELECT * FROM `$table` WHERE `$pk` = ? FOR UPDATE");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row ?: null;
}
