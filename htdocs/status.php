<?php
require __DIR__.'/includes/bootstrap.php';
ensure_nexus_extensions();
$ref=(string)($_GET['r']??'');
$payment=null;
if(preg_match('/^[a-f0-9]{48}$/',$ref)){
 $q=db()->prepare("SELECT p.status,p.amount,p.created_at,p.updated_at,p.customer_name,l.label FROM payments p JOIN payment_links l ON l.id=p.link_id WHERE p.public_ref_hash=? LIMIT 1");
 $q->execute([hash('sha256',$ref)]); $payment=$q->fetch()?:null;
}
$pageTitle='Payment status'; require __DIR__.'/includes/header.php';
?>
<main class="shell narrow"><section class="panel center">
<div class="brand"><span class="brand-mark">N</span><span>NEXUS<span class="accent">PAY</span></span></div>
<div class="eyebrow">CUSTOMER PAYMENT TRACKING</div>
<?php if(!$payment): ?><h1>Reference not found</h1><p class="muted">Check the private tracking link supplied after submission.</p>
<?php else: ?>
<h1>Payment status</h1><p class="muted"><?= e($payment['label']?:'Payment submission') ?></p>
<div class="detail-amount"><?= money($payment['amount']) ?></div>
<span class="status <?= e($payment['status']) ?>"><?= e(strtoupper($payment['status'])) ?></span>
<p>Submitted: <?= e($payment['created_at']) ?></p><p>Last updated: <?= e($payment['updated_at']) ?></p>
<?php if($payment['status']==='confirmed'): ?><p class="notice success">The merchant has marked this submission as confirmed.</p><?php elseif($payment['status']==='rejected'): ?><p class="notice error">The merchant has rejected this submission. Contact the merchant for details.</p><?php else: ?><p class="notice warning">Your details are awaiting merchant verification. This page does not verify bank settlement.</p><?php endif; ?>
<?php endif; ?></section></main>
<?php require __DIR__.'/includes/footer.php'; ?>
