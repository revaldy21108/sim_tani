<?php
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function rupiah($value): string {
    return 'Rp ' . number_format((float)$value, 0, ',', '.');
}

function getOptions(mysqli $conn, array $field): array {
    $table = $field['ref'];
    $pk = $field['refpk'];
    $name = $field['refname'];
    $sql = "SELECT `$pk` AS id, `$name` AS label FROM `$table` ORDER BY `$name`";
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function displayValue(mysqli $conn, string $table, string $column, $value, array $field): string {
    if (($field['type'] ?? '') === 'select' && isset($field['ref'])) {
        $ref = $field['ref'];
        $pk = $field['refpk'];
        $name = $field['refname'];
        $stmt = $conn->prepare("SELECT `$name` AS label FROM `$ref` WHERE `$pk` = ?");
        $stmt->bind_param('i', $value);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row['label'] ?? ('ID ' . $value);
    }
    if (in_array($field['type'] ?? '', ['number']) && str_contains($column, 'harga')) {
        return rupiah($value);
    }
    if (($field['type'] ?? '') === 'datetime-local') {
        return e($value);
    }
    return (string)$value;
}
