<?php
require_once __DIR__ . '/../config/database.php';
$schema = require __DIR__ . '/../config/schema.php';
$page = $_POST['page'] ?? '';
if (!isset($schema[$page])) { header('Location: ../index.php'); exit; }
$config = $schema[$page];
$columns = array_keys($config['fields']);
$values = [];
$types = '';
foreach ($config['fields'] as $column=>$field) {
    $value = trim((string)($_POST[$column] ?? ''));
    if (!empty($field['required']) && $value === '') {
        header("Location: ../index.php?page=$page&status=invalid"); exit;
    }
    if (($field['type'] ?? '') === 'datetime-local' && $value !== '') $value = str_replace('T',' ',$value) . (strlen($value)===16?':00':'');
    if (($field['type'] ?? '') === 'number' && $value !== '' && !is_numeric($value)) {
        header("Location: ../index.php?page=$page&status=invalid"); exit;
    }
    $values[] = $value;
    $types .= in_array($field['type'],['select','number']) ? 'd' : 's';
}
$table = $config['table'];
$colSql = implode(',', array_map(fn($c)=>"`$c`",$columns));
$placeholders = implode(',', array_fill(0,count($columns),'?'));
$stmt = $conn->prepare("INSERT INTO `$table` ($colSql) VALUES ($placeholders)");
try {
    $stmt->execute($values);
    header("Location: ../index.php?page=$page&status=created");
} catch (mysqli_sql_exception $e) {
    header("Location: ../index.php?page=$page&status=error");
}
exit;
