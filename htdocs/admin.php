<?php
require __DIR__.'/includes/bootstrap.php';
ensure_payment_link_fields();
$error=''; $notice='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $action=$_POST['action']??'';
    if ($action==='login') {
        $u=trim((string)($_POST['username']??'')); $p=(string)($_POST['password']??'');
        $s=db()->prepare('SELECT id,password_hash FROM admins WHERE username=? LIMIT 1'); $s->execute([$u]); $a=$s->fetch();
        if ($a && password_verify($p,$a['password_hash'])) {
            session_regenerate_id(true); $_SESSION['admin_id']=(int)$a['id']; $_SESSION['admin_user']=$u; admin_log('Admin login'); redirect('admin.php');
        } else { $error='Incorrect username or password.'; }
    } elseif (!empty($_SESSION['admin_id'])) {
        if ($action==='logout') { admin_log('Admin logout'); $_SESSION=[]; session_regenerate_id(true); redirect('admin.php'); }
        if ($action==='create_link') {
            $amount=filter_var($_POST['amount']??null,FILTER_VALIDATE_FLOAT);
            $label=trim((string)($_POST['label']??''));
            $upi=trim((string)($_POST['upi_id']??''));
            $payee=trim((string)($_POST['payee_name']??''));
            $qrName='';
            if ($amount===false || $amount<1 || $amount>1000000 || round($amount,2)!==$amount) $error='Enter a valid amount between ₹1 and ₹10,00,000 with up to two decimals.';
            elseif (!preg_match('/^[A-Za-z0-9._-]{2,256}@[A-Za-z0-9.-]{2,64}$/', $upi)) $error='Enter a valid UPI ID.';
            elseif ($payee==='' || mb_strlen($payee)>120) $error='Enter the UPI account holder / payee name (maximum 120 characters).';
            elseif (!isset($_FILES['qr']) || $_FILES['qr']['error']!==UPLOAD_ERR_OK) $error='Upload a QR image for this payment link.';
            elseif ($_FILES['qr']['size']>3*1024*1024) $error='QR image must be 3 MB or smaller.';
            else {
                $f=$_FILES['qr']; $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']); $types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
                if (!isset($types[$mime])) $error='QR must be JPG, PNG or WEBP.';
                else {
                    $qrName=bin2hex(random_bytes(24)).'.'.$types[$mime];
                    if (!move_uploaded_file($f['tmp_name'],safe_upload_dir().'/'.$qrName)) $error='Could not save QR image.';
                }
            }
            if (!$error) {
                $token=bin2hex(random_bytes(32));
                $s=db()->prepare("INSERT INTO payment_links(token_hash,amount,upi_id,payee_name,qr_file,label,status,created_at,created_by) VALUES(?,?,?,?,?,?,'active',NOW(),?)");
                $s->execute([hash('sha256',$token),number_format($amount,2,'.',''),$upi,mb_substr($payee,0,120),$qrName,mb_substr($label,0,150),$_SESSION['admin_id']]);
                $notice='Payment link created: '.app_url('index.php?t='.$token); admin_log('Created payment link');
            }
        } elseif ($action==='toggle_link') {
            $id=(int)$_POST['id']; db()->prepare("UPDATE payment_links SET status=IF(status='active','disabled','active') WHERE id=?")->execute([$id]); admin_log('Toggled payment link',$id); redirect('admin.php?tab=links');
        } elseif ($action==='payment_status') {
            $id=(int)$_POST['id']; $status=$_POST['status']??'';
            if (in_array($status,['confirmed','rejected','submitted'],true)) {
                db()->prepare('UPDATE payments SET status=?,updated_at=NOW() WHERE id=?')->execute([$status,$id]);
                if($status==='confirmed') { $q=db()->prepare('SELECT link_id FROM payments WHERE id=?'); $q->execute([$id]); $lid=(int)$q->fetchColumn(); analytics_event($lid,'approved'); }
                admin_log('Payment status: '.$status,$id); redirect('admin.php?tab=payments&view='.$id);
            }
        } elseif ($action==='settings') {
            save_setting('upi_id',trim((string)$_POST['upi_id']));
            save_setting('payee_name',trim((string)$_POST['payee_name']));
            save_setting('email_subject',trim((string)$_POST['email_subject']));
            save_setting('email_template',(string)$_POST['email_template']);
            save_setting('whatsapp_template',(string)$_POST['whatsapp_template']);
            if (isset($_FILES['qr']) && $_FILES['qr']['error']!==UPLOAD_ERR_NO_FILE) {
                $f=$_FILES['qr'];
                if ($f['error']!==UPLOAD_ERR_OK || $f['size']>3*1024*1024) $error='QR upload failed or exceeds 3 MB.';
                else {
                    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']); $types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
                    if (!isset($types[$mime])) $error='QR must be JPG, PNG or WEBP.';
                    else {
                        $fn=bin2hex(random_bytes(24)).'.'.$types[$mime];
                        if (move_uploaded_file($f['tmp_name'],safe_upload_dir().'/'.$fn)) save_setting('qr_file',$fn); else $error='Could not save QR image.';
                    }
                }
            }
            if (!$error) { admin_log('Updated settings'); $notice='Settings saved.'; }
        } elseif ($action==='change_password') {
            $old=(string)$_POST['old_password']; $new=(string)$_POST['new_password'];
            $s=db()->prepare('SELECT password_hash FROM admins WHERE id=?'); $s->execute([$_SESSION['admin_id']]); $hash=$s->fetchColumn();
            if (!$hash || !password_verify($old,$hash)) $error='Current password is incorrect.';
            elseif (strlen($new)<12) $error='New password must be at least 12 characters.';
            else { db()->prepare('UPDATE admins SET password_hash=? WHERE id=?')->execute([password_hash($new,PASSWORD_DEFAULT),$_SESSION['admin_id']]); admin_log('Changed admin password'); $notice='Password updated.'; }
        }
    }
}
$logged=!empty($_SESSION['admin_id']);
if (!$logged) {
    $pageTitle='Admin Login'; require __DIR__.'/includes/header.php'; ?>
    <main class="shell narrow admin-login"><section class="panel"><div class="brand"><span class="brand-mark">N</span><span>NEXUS<span class="accent">PAY</span></span></div><div class="eyebrow">RESTRICTED ACCESS</div><h1>Admin sign in</h1><p class="muted">Access your payment control center.</p>
    <?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="stack"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="login"><label>Username<input name="username" value="admin" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn primary full">Sign in <span>→</span></button></form></section><footer class="site-footer">MADE BY KRISH</footer></main>
    <?php require __DIR__.'/includes/footer.php'; exit;
}
$tab=$_GET['tab']??'overview';
ensure_nexus_extensions();
$pageTitle='Admin Dashboard'; require __DIR__.'/includes/header.php';
$counts=db()->query("SELECT COUNT(*) total, SUM(status='submitted') pending, SUM(status='confirmed') confirmed, SUM(status='rejected') rejected FROM payments")->fetch();
$rows=db()->query('SELECT p.*,l.label link_label FROM payments p JOIN payment_links l ON l.id=p.link_id ORDER BY p.id DESC LIMIT 100')->fetchAll();
$links=db()->query('SELECT * FROM payment_links ORDER BY id DESC LIMIT 100')->fetchAll();
$viewId=(int)($_GET['view']??0); $view=null;
if ($viewId) { $s=db()->prepare('SELECT p.*,l.label link_label FROM payments p JOIN payment_links l ON l.id=p.link_id WHERE p.id=?'); $s->execute([$viewId]); $view=$s->fetch(); }
?>
<main class="admin-shell"><header class="admin-top"><a class="brand" href="admin.php"><span class="brand-mark">N</span><span>NEXUS<span class="accent">PAY</span></span></a><div class="admin-user"><span>● <?= e($_SESSION['admin_user']??'admin') ?></span><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="logout"><button class="btn ghost small-btn">Log out</button></form></div></header>
<div class="admin-layout"><aside class="sidebar"><div class="side-label">WORKSPACE</div><a class="<?= $tab==='overview'?'selected':'' ?>" href="admin.php">▦ Overview</a><a class="<?= $tab==='payments'?'selected':'' ?>" href="admin.php?tab=payments">▤ Payments</a><a class="<?= $tab==='analytics'?'selected':'' ?>" href="admin.php?tab=analytics">▥ Analytics</a><a class="<?= $tab==='links'?'selected':'' ?>" href="admin.php?tab=links">↗ Payment links</a><div class="side-label">CONFIGURATION</div><a class="<?= $tab==='settings'?'selected':'' ?>" href="admin.php?tab=settings">⚙ Settings</a><a class="<?= $tab==='security'?'selected':'' ?>" href="admin.php?tab=security">◇ Security</a></aside>
<section class="admin-content">
<?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?><?php if ($notice): ?><div class="notice success"><?= e($notice) ?></div><?php endif; ?>
<?php if ($tab==='overview'): ?>
<div class="content-heading"><div><div class="eyebrow">CONTROL CENTER</div><h1>Overview</h1><p class="muted">Monitor incoming payment submissions.</p></div><a class="btn primary" href="admin.php?tab=links">Create payment link +</a></div>
<div class="stats-grid"><div class="stat-card"><span>Total submissions</span><strong><?= (int)$counts['total'] ?></strong><small>All records</small></div><div class="stat-card"><span>Awaiting review</span><strong><?= (int)$counts['pending'] ?></strong><small>Manual verification needed</small></div><div class="stat-card"><span>Confirmed</span><strong><?= (int)$counts['confirmed'] ?></strong><small>Admin verified</small></div><div class="stat-card"><span>Rejected</span><strong><?= (int)$counts['rejected'] ?></strong><small>Not confirmed</small></div></div>
<div class="panel table-panel"><div class="panel-top"><div><h2>Recent submissions</h2><p class="muted small">Latest 100 customer records</p></div><a class="text-link" href="admin.php?tab=payments">View all →</a></div><?php render_payments_table($rows); ?></div>
<?php elseif ($tab==='links'): ?>
<div class="content-heading"><div><div class="eyebrow">FIXED AMOUNT URLS</div><h1>Payment links</h1><p class="muted">Each link has a server-stored amount. Customers cannot edit it.</p></div></div>
<div class="panel"><h2>Generate a new link</h2><form method="post" enctype="multipart/form-data" class="link-create link-create-per-link"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="create_link"><label>Amount (INR)<input name="amount" type="number" min="1" max="1000000" step="0.01" required placeholder="499.00"></label><label>UPI ID<input name="upi_id" required placeholder="yourname@upi"></label><label>UPI payee / account holder name<input name="payee_name" maxlength="120" required placeholder="Name shown in UPI app"></label><label>QR image <small>JPG, PNG or WEBP · maximum 3 MB · required</small><input type="file" name="qr" accept="image/png,image/jpeg,image/webp" required></label><label>Internal label <small>Optional</small><input name="label" maxlength="150" placeholder="Order / service description"></label><button class="btn primary">Generate URL +</button></form>
<?php if ($notice && str_contains($notice,'http')): ?><div class="generated-link"><b>New payment URL</b><input readonly value="<?= e(substr($notice,strpos($notice,'https://')!==false?strpos($notice,'https://'):strpos($notice,'http://')+0)) ?>" id="generatedUrl"><button class="btn secondary" type="button" onclick="copyGenerated()">Copy URL</button></div><?php endif; ?></div>
<div class="panel table-panel"><h2>Created links</h2><div class="table-wrap"><table><thead><tr><th>ID</th><th>Amount</th><th>UPI recipient</th><th>Label</th><th>Status</th><th>Created</th><th>Action</th></tr></thead><tbody><?php foreach($links as $l): ?><tr><td>#<?= (int)$l['id'] ?></td><td class="strong"><?= money($l['amount']) ?></td><td><?= e($l['payee_name']??'') ?><small><?= e($l['upi_id']??'') ?></small></td><td><?= e($l['label']?:'—') ?></td><td><span class="status <?= e($l['status']) ?>"><?= e($l['status']) ?></span></td><td><?= e($l['created_at']) ?></td><td><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="toggle_link"><input type="hidden" name="id" value="<?= (int)$l['id'] ?>"><button class="btn ghost small-btn"><?= $l['status']==='active'?'Disable':'Enable' ?></button></form></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php elseif ($tab==='payments'): ?>
<div class="content-heading"><div><div class="eyebrow">CUSTOMER RECORDS</div><h1>Payments</h1><p class="muted">Review customer details and submitted payment evidence.</p></div></div>
<?php if ($view): ?>
<div class="panel detail-panel"><a class="text-link" href="admin.php?tab=payments">← Back to payments</a><div class="panel-top"><div><h2>Payment #<?= (int)$view['id'] ?></h2><span class="status <?= e($view['status']) ?>"><?= e($view['status']) ?></span></div><strong class="detail-amount"><?= money($view['amount']) ?></strong></div>
<?php if($view['status']==='confirmed'): ?><p><a class="btn secondary" href="receipt.php?id=<?= (int)$view['id'] ?>" target="_blank">View / print receipt</a></p><?php endif; ?><div class="detail-grid"><?php foreach(['customer_name'=>'Customer','phone'=>'Phone','email'=>'Email','utr'=>'Transaction ID / UTR','payment_time'=>'Payment time','created_at'=>'Submitted','link_label'=>'Link label','customer_remark'=>'Customer remark','payment_remark'=>'Payment remark'] as $k=>$label): ?><div class="detail-item"><small><?= e($label) ?></small><b><?= nl2br(e((string)($view[$k]??'—')?:'—')) ?></b></div><?php endforeach; ?></div>
<?php if ($view['screenshot_file']): ?><div class="evidence-box"><b>Uploaded screenshot</b><a href="media.php?type=evidence&id=<?= (int)$view['id'] ?>" target="_blank" rel="noopener"><img src="media.php?type=evidence&id=<?= (int)$view['id'] ?>" alt="Customer payment evidence"></a></div><?php endif; ?>
<div class="action-row"><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="payment_status"><input type="hidden" name="id" value="<?= (int)$view['id'] ?>"><input type="hidden" name="status" value="confirmed"><button class="btn primary" onclick="return confirm('Only confirm after checking your bank statement. Continue?')">✓ Mark confirmed</button></form><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="payment_status"><input type="hidden" name="id" value="<?= (int)$view['id'] ?>"><input type="hidden" name="status" value="rejected"><button class="btn danger">Reject</button></form><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="payment_status"><input type="hidden" name="id" value="<?= (int)$view['id'] ?>"><input type="hidden" name="status" value="submitted"><button class="btn ghost">Set pending</button></form></div>
<div class="panel inset"><h3>Send confirmation</h3><p class="muted small">Opens a prefilled message. Review it and press Send in your app. Only use after verifying payment.</p>
<?php $vars=['{{name}}'=>$view['customer_name'],'{{amount}}'=>money($view['amount'])]; $wa=strtr(setting('whatsapp_template','Hello {{name}}, your payment of {{amount}} is confirmed by admin.'),$vars); $mail=strtr(setting('email_template','Hello {{name}}, your payment of {{amount}} is confirmed by admin.'),$vars); $subject=setting('email_subject','Payment confirmed'); $phone='91'.$view['phone']; ?>
<div class="action-row"><a class="btn secondary" target="_blank" rel="noopener" href="<?= e('https://wa.me/'.$phone.'?text='.rawurlencode($wa)) ?>">WhatsApp message ↗</a><a class="btn secondary" href="<?= e('mailto:'.$view['email'].'?subject='.rawurlencode($subject).'&body='.rawurlencode($mail)) ?>">Email draft ↗</a></div></div></div>
<?php else: render_payments_table($rows,true); endif; ?>
<?php elseif ($tab==='analytics'):
$metrics=db()->query("SELECT l.id,l.label,l.status,l.created_at,
 SUM(a.event_type='visit') visits,SUM(a.event_type='checkout_start') checkout_starts,
 SUM(a.event_type='submission') submissions,SUM(a.event_type='approved') verified
 FROM payment_links l LEFT JOIN payment_analytics a ON a.link_id=l.id
 GROUP BY l.id ORDER BY l.id DESC")->fetchAll();
?>
<div class="content-heading"><div><div class="eyebrow">LINK PERFORMANCE</div><h1>Payment analytics</h1><p class="muted">Visits, checkout starts, submitted evidence and merchant-confirmed payments are counted separately.</p></div></div>
<div class="panel table-panel"><div class="table-wrap"><table><thead><tr><th>Link</th><th>Visits</th><th>Checkout starts</th><th>Submissions</th><th>Verified</th><th>Status</th></tr></thead><tbody>
<?php foreach($metrics as $m): ?><tr><td><b><?= e($m['label']?:'Payment link #'.$m['id']) ?></b><small><?= e($m['created_at']) ?></small></td><td><?= (int)$m['visits'] ?></td><td><?= (int)$m['checkout_starts'] ?></td><td><?= (int)$m['submissions'] ?></td><td><?= (int)$m['verified'] ?></td><td><?= e($m['status']) ?></td></tr><?php endforeach; ?>
<?php if(!$metrics): ?><tr><td colspan="6" class="empty">Analytics will appear after customers visit your links.</td></tr><?php endif; ?>
</tbody></table></div><p class="muted small">Counts start after this update is installed. Refreshes count as visits; these are event counts, not unique-user analytics.</p></div>
<?php elseif ($tab==='settings'): ?>
<div class="content-heading"><div><div class="eyebrow">PAYMENT CONFIGURATION</div><h1>Settings</h1><p class="muted">Manage UPI recipient details, QR image and confirmation copy.</p></div></div>
<div class="panel"><form method="post" enctype="multipart/form-data" class="stack"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="settings"><label>UPI ID<input name="upi_id" required value="<?= e(setting('upi_id')) ?>"></label><label>Payee name<input name="payee_name" required value="<?= e(setting('payee_name')) ?>"></label><label>Replace QR image <small>JPG, PNG or WEBP · maximum 3 MB</small><input type="file" name="qr" accept="image/png,image/jpeg,image/webp"></label><?php if(setting('qr_file')): ?><img class="qr-preview" src="media.php?type=qr" alt="Current QR code"><?php endif; ?>
<div class="divider"></div><h3>WhatsApp confirmation template</h3><p class="muted small">Available placeholders: {{name}}, {{amount}}</p><textarea name="whatsapp_template" rows="4"><?= e(setting('whatsapp_template')) ?></textarea><div class="divider"></div><h3>Email confirmation template</h3><label>Email subject<input name="email_subject" value="<?= e(setting('email_subject')) ?>"></label><label>Email body<textarea name="email_template" rows="5"><?= e(setting('email_template')) ?></textarea></label><button class="btn primary">Save settings</button></form></div>
<?php elseif ($tab==='security'): ?>
<div class="content-heading"><div><div class="eyebrow">ACCOUNT PROTECTION</div><h1>Security</h1><p class="muted">Update your administrator password.</p></div></div><div class="panel"><form method="post" class="stack"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="change_password"><label>Current password<input type="password" name="old_password" required></label><label>New password <small>At least 12 characters</small><input type="password" name="new_password" minlength="12" required></label><button class="btn primary">Update password</button></form></div>
<?php endif; ?>
</section></div><footer class="site-footer">MADE BY KRISH <span>·</span> NEXUS PAY ADMIN</footer></main>
<?php require __DIR__.'/includes/footer.php'; ?>
<?php
function render_payments_table(array $rows,bool $all=false): void { ?>
<div class="table-wrap"><table><thead><tr><th>Customer</th><th>Phone / Email</th><th>Amount</th><th>UTR / Screenshot</th><th>Status</th><th>Submitted</th><th></th></tr></thead><tbody><?php if(!$rows): ?><tr><td colspan="7" class="empty">No payment submissions yet.</td></tr><?php endif; foreach($rows as $r): ?><tr><td><b><?= e($r['customer_name']) ?></b><small><?= e($r['link_label']?:'Payment link') ?></small></td><td><?= e($r['phone']) ?><small><?= e($r['email']) ?></small></td><td class="strong"><?= money($r['amount']) ?></td><td><?= $r['utr']?e($r['utr']):'—' ?><?= $r['screenshot_file']?'<small>Screenshot attached</small>':'<small>No screenshot</small>' ?></td><td><span class="status <?= e($r['status']) ?>"><?= e($r['status']) ?></span></td><td><?= e($r['created_at']) ?></td><td><a class="text-link" href="admin.php?tab=payments&view=<?= (int)$r['id'] ?>">Review →</a></td></tr><?php endforeach; ?></tbody></table></div>
<?php } ?>
