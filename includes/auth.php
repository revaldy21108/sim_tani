<?php
if (session_status() !== PHP_SESSION_ACTIVE) { session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]); session_start(); }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_admin(): bool { return (current_user()['role'] ?? '') === 'admin'; }
function require_login(): void { if (!current_user()) { header('Location: auth/login.php'); exit; } }
function require_admin(): void { require_login(); if (!is_admin()) { http_response_code(403); exit('Akses ditolak. Halaman ini hanya untuk Administrator.'); } }
function refresh_user(mysqli $conn): void { if (!current_user()) return; $id=(int)$_SESSION['user']['id']; $s=$conn->prepare('SELECT id,name,username,email,role,phone,address,avatar FROM users WHERE id=? AND is_active=1'); $s->bind_param('i',$id); $s->execute(); $u=$s->get_result()->fetch_assoc(); if (!$u) { $_SESSION=[]; session_destroy(); header('Location: auth/login.php'); exit; } $_SESSION['user']=$u; }
function can_manage_data(): bool { return is_admin(); }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.'); } }
