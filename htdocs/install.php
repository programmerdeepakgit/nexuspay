<?php
declare(strict_types=1);
$installed = is_file(__DIR__ . '/config.local.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$installed) {
    $host = trim($_POST['db_host'] ?? '');
    $name = trim($_POST['db_name'] ?? '');
    $user = trim($_POST['db_user'] ?? '');
    $pass = (string)($_POST['db_pass'] ?? '');
    $base = rtrim(trim($_POST['base_url'] ?? ''), '/');
    $timezone = 'Asia/Kolkata';
    $admin = (string)($_POST['admin_password'] ?? '');
    $upi = trim($_POST['upi_id'] ?? '');
    $payee = trim($_POST['payee_name'] ?? '');
    if (!$host || !$name || !$user || !filter_var($base, FILTER_VALIDATE_URL) || strlen($admin) < 12 || !preg_match('/^[A-Za-z0-9._-]{3,100}@[A-Za-z0-9.-]{2,100}$/', $upi) || !$payee) {
        $error = 'Please complete all fields. Admin password must be at least 12 characters and UPI ID must be valid.';
    } else {
        try {
            $pdo = new PDO("mysql:host={$host};dbname={$name};charset=utf8mb4", $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
            $schema = file_get_contents(__DIR__ . '/schema.sql');
            foreach (array_filter(array_map('trim', preg_split('/;\s*(?:\r?\n|$)/', $schema))) as $sql) $pdo->exec($sql);
            $hash = password_hash($admin, PASSWORD_DEFAULT);
            $pdo->prepare('INSERT INTO admins (username,password_hash,created_at) VALUES (?,?,NOW())')->execute(['admin',$hash]);
            $defaults = [
                'upi_id'=>$upi, 'payee_name'=>$payee, 'qr_file'=>'',
                'email_subject'=>'Payment confirmed - NEXUS PAY',
                'email_template'=>"Hello {{name}},\n\nYour payment of {{amount}} has been confirmed by the admin.\n\nThank you.",
                'whatsapp_template'=>"Hello {{name}}, your payment of {{amount}} is confirmed by admin. Thank you.",
                'gateway_name'=>'NEXUS PAY'
            ];
            $ins = $pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?)');
            foreach ($defaults as $k=>$v) $ins->execute([$k,$v]);
            $config = "<?php\nreturn " . var_export([
                'db_host'=>$host,'db_name'=>$name,'db_user'=>$user,'db_pass'=>$pass,
                'base_url'=>$base,'timezone'=>$timezone
            ], true) . ";\n";
            if (file_put_contents(__DIR__ . '/config.local.php', $config, LOCK_EX) === false) throw new RuntimeException('Could not write config.local.php. Check directory permissions.');
            header('Location: admin.php?installed=1'); exit;
        } catch (Throwable $ex) {
            $error = 'Installation failed. Check the database details and that schema.sql exists. Details: ' . htmlspecialchars($ex->getMessage(), ENT_QUOTES, 'UTF-8');
        }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Install NEXUS PAY</title><link rel="stylesheet" href="assets/style.css"></head><body><div class="ambient ambient-one"></div><main class="shell narrow"><section class="panel">
<div class="brand"><span class="brand-mark">N</span><span>NEXUS<span class="accent">PAY</span></span></div>
<h1>Installation</h1><p class="muted">Connect your InfinityFree MySQL database and create your administrator account.</p>
<?php if ($installed): ?><div class="notice success">Already installed. Go to <a href="admin.php">Admin dashboard</a>.</div>
<?php elseif ($error): ?><div class="notice error"><?= $error ?></div><?php endif; ?>
<?php if (!$installed): ?>
<form method="post" class="stack">
<div class="section-label">DATABASE</div>
<label>MySQL hostname<input name="db_host" required placeholder="sqlXXX.infinityfree.com"></label>
<label>Database name<input name="db_name" required></label>
<label>Database username<input name="db_user" required></label>
<label>Database password<input name="db_pass" type="password"></label>
<div class="section-label">WEBSITE & PAYMENT</div>
<label>Website URL<input name="base_url" type="url" required placeholder="https://your-domain.com"></label>
<label>Your UPI ID<input name="upi_id" required placeholder="name@upi"></label>
<label>UPI payee / recipient name<input name="payee_name" required></label>
<div class="section-label">ADMIN ACCOUNT</div>
<label>Admin password <small>(minimum 12 characters)</small><input name="admin_password" type="password" minlength="12" required autocomplete="new-password"></label>
<button class="btn primary full" type="submit">Install NEXUS PAY <span>→</span></button>
</form><?php endif; ?>
</section><footer class="site-footer">MADE BY KRISH</footer></main></body></html>
