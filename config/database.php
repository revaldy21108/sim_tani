<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "localhost";
$user = "root";
$password = "";
$database = "db_sim_tani";

try {
    $conn = new mysqli($host, $user, $password, $database);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die(
        '<div style="font-family:Arial;padding:24px">' .
        '<h2>Koneksi database gagal</h2>' .
        '<p>Pastikan MySQL Laragon aktif dan database <b>' .
        htmlspecialchars($database, ENT_QUOTES, 'UTF-8') .
        '</b> sudah dibuat serta file SQL sudah diimpor.</p>' .
        '<small>Detail: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</small>' .
        '</div>'
    );
}
