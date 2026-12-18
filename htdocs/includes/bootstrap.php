<?php
declare(strict_types=1);

$configFile = dirname(__DIR__) . '/config.local.php';
if (!is_file($configFile)) {
    http_response_code(503);
    exit('NEXUS PAY is not installed. Visit /install.php.');
}
$config = require $configFile;
date_default_timezone_set($config['timezone'] ?? 'Asia/Kolkata');

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
session_name('nexus_admin_session');
session_set_cookie_params([
    'lifetime' => 0, 'path' => '/', 'secure' => $isHttps,
    'httponly' => true, 'samesite' => 'Lax'
]);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function db(): PDO {
    static $pdo = null;
    global $config;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = 'mysql:host=' . $config['db_host'] . ';dbname=' . $config['db_name'] . ';charset=utf8mb4';
    $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(419); exit('Session expired. Please go back and try again.');
    }
}
function redirect(string $url): never { header('Location: ' . $url); exit; }
function setting(string $key, string $default = ''): string {
    $stmt = db()->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
    $stmt->execute([$key]); $v = $stmt->fetchColumn();
    return $v === false ? $default : (string)$v;
}
function save_setting(string $key, string $value): void {
    $stmt = db()->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
    $stmt->execute([$key, $value]);
}
function require_admin(): void {
    if (empty($_SESSION['admin_id'])) redirect('admin.php');
}
function money(int|float|string $amount): string { return '₹' . number_format((float)$amount, 2); }
function valid_phone(string $phone): bool { return (bool)preg_match('/^[6-9][0-9]{9}$/', $phone); }

function ensure_payment_link_fields(): void {
    static $done = false;
    if ($done) return;
    $pdo = db();
    $columns = $pdo->query("SHOW COLUMNS FROM payment_links")->fetchAll(PDO::FETCH_COLUMN);
    $needed = [
        'upi_id' => "ALTER TABLE payment_links ADD COLUMN upi_id VARCHAR(190) NOT NULL DEFAULT '' AFTER amount",
        'payee_name' => "ALTER TABLE payment_links ADD COLUMN payee_name VARCHAR(120) NOT NULL DEFAULT '' AFTER upi_id",
        'qr_file' => "ALTER TABLE payment_links ADD COLUMN qr_file VARCHAR(255) NOT NULL DEFAULT '' AFTER payee_name",
    ];
    foreach ($needed as $column => $sql) {
        if (!in_array($column, $columns, true)) $pdo->exec($sql);
    }
    $done = true;
}


function ensure_nexus_extensions(): void {
    static $ready=false; if($ready) return; $pdo=db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS payment_analytics (
      id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, link_id BIGINT UNSIGNED NOT NULL,
      event_type ENUM('visit','checkout_start','submission','approved') NOT NULL,
      event_day DATE NOT NULL, created_at DATETIME NOT NULL,
      INDEX(link_id,event_type), INDEX(event_day),
      CONSTRAINT fk_analytics_link FOREIGN KEY(link_id) REFERENCES payment_links(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $cols=$pdo->query("SHOW COLUMNS FROM payments")->fetchAll(PDO::FETCH_COLUMN);
    if(!in_array('public_ref_hash',$cols,true)) $pdo->exec("ALTER TABLE payments ADD COLUMN public_ref_hash CHAR(64) NULL UNIQUE");
    $ready=true;
}
function analytics_event(int $linkId,string $event): void {
    if(!in_array($event,['visit','checkout_start','submission','approved'],true)) return;
    ensure_nexus_extensions();
    $q=db()->prepare('INSERT INTO payment_analytics(link_id,event_type,event_day,created_at) VALUES(?,?,CURDATE(),NOW())');
    $q->execute([$linkId,$event]);
}
function payment_status_url(string $reference): string { return app_url('status.php?r='.rawurlencode($reference)); }

function payment_link_by_token(string $token): ?array {
    ensure_payment_link_fields();
    if (!preg_match('/^[a-f0-9]{64}$/', $token)) return null;
    $hash = hash('sha256', $token);
    $s = db()->prepare("SELECT * FROM payment_links WHERE token_hash=? AND status='active' LIMIT 1");
    $s->execute([$hash]); $row = $s->fetch();
    return $row ?: null;
}
function app_url(string $path = ''): string {
    global $config;
    return rtrim($config['base_url'], '/') . '/' . ltrim($path, '/');
}
function safe_upload_dir(): string { return dirname(__DIR__) . '/storage/uploads'; }
function admin_log(string $event, ?int $recordId = null): void {
    $s = db()->prepare('INSERT INTO admin_logs (admin_id,event,record_id,ip_address,created_at) VALUES (?,?,?,?,NOW())');
    $s->execute([$_SESSION['admin_id'] ?? null, $event, $recordId, substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45)]);
}
