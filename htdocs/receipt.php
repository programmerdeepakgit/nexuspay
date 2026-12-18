<?php
require __DIR__.'/includes/bootstrap.php'; require_admin();
$id=(int)($_GET['id']??0);
$q=db()->prepare("SELECT p.*,l.label,l.payee_name,l.upi_id FROM payments p JOIN payment_links l ON l.id=p.link_id WHERE p.id=? AND p.status='confirmed' LIMIT 1");
$q->execute([$id]); $p=$q->fetch();
if(!$p){http_response_code(404);exit('Receipt unavailable. Only merchant-confirmed records have receipts.');}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Receipt #<?= (int)$p['id'] ?> · NEXUS PAY</title><style>
body{font:15px Arial,sans-serif;background:#f2f4f8;color:#172033;margin:0;padding:32px}.receipt{max-width:720px;margin:auto;background:white;padding:42px;border-radius:16px;box-shadow:0 8px 30px #17203318}.muted{color:#667085}.row{display:flex;justify-content:space-between;border-bottom:1px solid #e6e9ef;padding:14px 0;gap:20px}.amount{font-size:30px;font-weight:700;color:#126b50}.tag{color:#126b50;font-weight:bold}.actions{text-align:center;margin:24px}@media print{body{background:white;padding:0}.receipt{box-shadow:none}.actions{display:none}}
</style></head><body><div class="receipt"><h1>NEXUS PAY</h1><p class="muted">Payment receipt · Merchant-confirmed record</p><h2 class="amount"><?= money($p['amount']) ?></h2><p class="tag">✓ CONFIRMED BY MERCHANT</p>
<div class="row"><span>Receipt number</span><b>NP-<?= str_pad((string)$p['id'],8,'0',STR_PAD_LEFT) ?></b></div>
<div class="row"><span>Customer</span><b><?= e($p['customer_name']) ?></b></div>
<div class="row"><span>Payment link</span><b><?= e($p['label']?:'NEXUS PAY link') ?></b></div>
<div class="row"><span>UPI recipient</span><b><?= e($p['payee_name']) ?></b></div>
<div class="row"><span>UPI ID</span><b><?= e($p['upi_id']) ?></b></div>
<div class="row"><span>Transaction reference</span><b><?= e($p['utr']?:'Not supplied') ?></b></div>
<div class="row"><span>Submitted</span><b><?= e($p['created_at']) ?></b></div>
<div class="row"><span>Receipt generated</span><b><?= e(date('Y-m-d H:i:s')) ?></b></div>
<p class="muted">This receipt records the merchant's manual confirmation. It is not issued by a bank or UPI network.</p></div><div class="actions"><button onclick="window.print()">Print / Save as PDF</button></div></body></html>
