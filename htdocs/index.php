<?php
require __DIR__ . '/includes/bootstrap.php';
$token = (string)($_GET['t'] ?? $_POST['token'] ?? '');
$link = payment_link_by_token($token);
if ($link) { ensure_nexus_extensions(); analytics_event((int)$link['id'],'visit'); }
if (!$link) { http_response_code(404); $pageTitle='Link unavailable'; require __DIR__.'/includes/header.php'; ?>
<main class="shell narrow"><section class="panel center"><div class="icon-orb">!</div><h1>Payment link unavailable</h1><p class="muted">This link may be invalid, disabled, or expired. Please contact the sender.</p></section></main><?php require __DIR__.'/includes/footer.php'; exit; }
$step = (int)($_GET['step'] ?? 1);
if ($step === 2 && (empty($_SESSION['customer_payment_id']) || !hash_equals((string)($_SESSION['customer_payment_token_hash'] ?? ''), hash('sha256', $token)))) {
    redirect('index.php?t=' . urlencode($token) . '&step=1');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'customer') {
        analytics_event((int)$link['id'],'checkout_start');
        $name = trim((string)($_POST['name'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $remark = trim((string)($_POST['remark'] ?? ''));
        if (mb_strlen($name) < 2 || mb_strlen($name) > 120) $error='Enter your full name (2–120 characters).';
        elseif (!valid_phone($phone)) $error='Enter a valid 10-digit Indian mobile number.';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_contains($email,'@')) $error='Enter a valid email address.';
        elseif (mb_strlen($remark)>1000) $error='Remark is too long.';
        else {
            $publicRef=bin2hex(random_bytes(24));
            $s=db()->prepare("INSERT INTO payments(link_id,customer_name,phone,email,customer_remark,amount,status,public_ref_hash,created_at,updated_at) VALUES(?,?,?,?,?,?, 'submitted',?,NOW(),NOW())");
            $s->execute([$link['id'],$name,$phone,$email,$remark,$link['amount'],hash('sha256',$publicRef)]);
            $_SESSION['nexus_public_ref']=$publicRef;
            $_SESSION['customer_payment_id']=(int)db()->lastInsertId();
            $_SESSION['customer_payment_token_hash']=hash('sha256',$token);
            redirect('index.php?t='.urlencode($token).'&step=2');
        }
    } elseif ($action === 'evidence') {
        $pid=(int)($_SESSION['customer_payment_id'] ?? 0);
        if (!$pid || !hash_equals((string)($_SESSION['customer_payment_token_hash'] ?? ''),hash('sha256',$token))) { $error='Your session expired. Please start again from the original link.'; }
        else {
            $utr=trim((string)($_POST['utr'] ?? ''));
            $payTime=trim((string)($_POST['payment_time'] ?? ''));
            $remark=trim((string)($_POST['payment_remark'] ?? ''));
            $fileName=null;
            if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] !== UPLOAD_ERR_NO_FILE) {
                $f=$_FILES['screenshot'];
                if ($f['error']!==UPLOAD_ERR_OK || $f['size']>3*1024*1024) $error='Screenshot upload failed or exceeds 3 MB.';
                else {
                    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
                    $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
                    if (!isset($allowed[$mime])) $error='Upload a JPG, PNG or WEBP screenshot.';
                    else {
                        $fileName=bin2hex(random_bytes(24)).'.'.$allowed[$mime];
                        if (!move_uploaded_file($f['tmp_name'],safe_upload_dir().'/'.$fileName)) $error='Could not save screenshot. Please try again.';
                    }
                }
            }
            if (!$error && $utr==='' && !$fileName) $error='Enter a transaction reference / UTR or upload a screenshot (at least one is required).';
            elseif (!$error && mb_strlen($utr)>100) $error='Transaction reference is too long.';
            elseif (!$error && mb_strlen($remark)>1000) $error='Remark is too long.';
            if (!$error) {
                analytics_event((int)$link['id'],'submission');
                $dt=null;
                if ($payTime!=='') { $parsed=strtotime($payTime); if ($parsed!==false) $dt=date('Y-m-d H:i:s',$parsed); }
                $s=db()->prepare("UPDATE payments SET utr=?,screenshot_file=COALESCE(?,screenshot_file),payment_time=?,payment_remark=?,updated_at=NOW() WHERE id=?");
                $s->execute([$utr?:null,$fileName,$dt,$remark?:null,$pid]);
                unset($_SESSION['customer_payment_id'],$_SESSION['customer_payment_token_hash']);
                redirect('index.php?t='.urlencode($token).'&step=3');
            }
        }
    }
}
$pageTitle='Payment Gateway';
require __DIR__.'/includes/header.php';
$payee=(string)(($link['payee_name'] ?? '') ?: setting('payee_name','NEXUS PAY'));
$upi=(string)(($link['upi_id'] ?? '') ?: setting('upi_id'));
$qr=(string)(($link['qr_file'] ?? '') ?: setting('qr_file'));
$linkSpecificQr=!empty($link['qr_file']);
$amount=number_format((float)$link['amount'],2,'.','');
$note='Payment '.$link['id'];
$upiQuery=http_build_query(['pa'=>$upi,'pn'=>$payee,'am'=>$amount,'cu'=>'INR','tn'=>$note]);
$upiUri='upi://pay?'.$upiQuery;
?>
<main class="shell">
<header class="topbar"><a class="brand" href="#"><span class="brand-mark">N</span><span>NEXUS<span class="accent">PAY</span></span></a><span class="secure-pill"><i></i> SECURE CHECKOUT</span></header>
<section class="checkout-wrap">
<div class="checkout-heading"><div class="eyebrow">SIMPLE · SECURE · DIRECT</div><h1>Payment <span class="gradient-text">Gateway</span></h1><p class="muted">Complete your payment in a few simple steps.</p><div class="heading-line"></div></div>
<div class="stepper"><div class="step <?= $step>=1?'active':'' ?>"><b>01</b><span>Details</span></div><div class="step-line"></div><div class="step <?= $step>=2?'active':'' ?>"><b>02</b><span>Payment</span></div><div class="step-line"></div><div class="step <?= $step>=3?'active':'' ?>"><b>03</b><span>Submitted</span></div></div>
<?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
<?php if ($step===1): ?>
<section class="panel form-panel"><div class="panel-top"><div><div class="eyebrow">CUSTOMER INFORMATION</div><h2>Your details</h2></div><span class="tiny-lock">● PRIVATE</span></div>
<form method="post" class="stack"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="token" value="<?= e($token) ?>"><input type="hidden" name="action" value="customer">
<label>Full name <span class="required">*</span><input name="name" required minlength="2" maxlength="120" placeholder="Enter your full name" autocomplete="name"></label>
<label>Phone number <span class="required">*</span><div class="phone-field"><span>+91</span><input name="phone" required inputmode="numeric" pattern="[6-9][0-9]{9}" minlength="10" maxlength="10" placeholder="10-digit mobile number" autocomplete="tel-national"></div></label>
<label>Email address <span class="required">*</span><input type="email" name="email" required maxlength="190" placeholder="you@example.com" autocomplete="email"></label>
<label>Remark <span class="optional">OPTIONAL</span><textarea name="remark" rows="3" maxlength="1000" placeholder="Add a note if needed..."></textarea></label>
<button class="btn primary full" type="submit">Continue to payment <span>→</span></button></form>
<div class="privacy-note"><span>◈</span> Your information is transmitted securely and used only for this payment record.</div></section>
<?php elseif ($step===2 && !empty($_SESSION['customer_payment_id']) && hash_equals((string)($_SESSION['customer_payment_token_hash']??''),hash('sha256',$token))): ?>
<section class="panel form-panel"><div class="panel-top"><div><div class="eyebrow">PAYMENT SUMMARY</div><h2>Complete your payment</h2></div><span class="tiny-lock">● FIXED AMOUNT</span></div>
<div class="amount-card"><span>AMOUNT TO PAY</span><strong><?= money($link['amount']) ?></strong><small>INR · Indian Rupee</small></div>
<p class="muted center small">Choose your UPI app. Your payment app will show the payee and prefilled amount. Review the details before authorizing.</p>
<div class="upi-buttons">
<a class="upi-btn gpay" href="<?= e('tez://upi/pay?'.$upiQuery) ?>" data-fallback="<?= e($upiUri) ?>"><span class="app-icon">G</span><span><b>Google Pay</b><small>Pay using GPay</small></span><span class="open-arrow">↗</span></a>
<a class="upi-btn phonepe" href="<?= e('phonepe://pay?'.$upiQuery) ?>" data-fallback="<?= e($upiUri) ?>"><span class="app-icon">P</span><span><b>PhonePe</b><small>Pay using PhonePe</small></span><span class="open-arrow">↗</span></a>
<a class="upi-btn paytm" href="<?= e('paytmmp://pay?'.$upiQuery) ?>" data-fallback="<?= e($upiUri) ?>"><span class="app-icon">₹</span><span><b>Paytm</b><small>Pay using Paytm</small></span><span class="open-arrow">↗</span></a>
<a class="upi-btn" href="<?= e($upiUri) ?>"><span class="app-icon">UPI</span><span><b>Other UPI app</b><small>Open your default UPI app</small></span><span class="open-arrow">↗</span></a>
</div>
<?php if ($qr && is_file(safe_upload_dir().'/'.$qr)): ?><div class="qr-block"><div class="eyebrow">OR SCAN THIS UPI QR</div><img class="qr-image" src="<?= $linkSpecificQr ? 'media.php?type=linkqr&amp;t='.e(urlencode($token)) : 'media.php?type=qr' ?>" alt="UPI payment QR code"><b><?= e($payee) ?></b><span class="muted"><?= e($upi) ?></span></div><?php endif; ?>
<div class="payee-line"><span>UPI ID</span><b><?= e($upi) ?></b></div>
<div class="divider"></div><div class="eyebrow">PAYMENT EVIDENCE</div><p class="muted small">After completing payment in your UPI app, provide either your transaction reference / UTR or a screenshot. At least one is required.</p>
<form method="post" enctype="multipart/form-data" class="stack"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="token" value="<?= e($token) ?>"><input type="hidden" name="action" value="evidence">
<label>Transaction ID / UTR <span class="optional">OPTIONAL IF SCREENSHOT ADDED</span><input name="utr" maxlength="100" placeholder="Enter UPI transaction reference"></label>
<label>Payment screenshot <span class="optional">OPTIONAL IF UTR ADDED · MAX 3 MB</span><input type="file" name="screenshot" accept="image/png,image/jpeg,image/webp"></label>
<label>Payment date & time <span class="optional">OPTIONAL</span><input type="datetime-local" name="payment_time"></label>
<label>Remark <span class="optional">OPTIONAL</span><textarea name="payment_remark" rows="2" maxlength="1000" placeholder="Any additional information..."></textarea></label>
<button class="btn primary full" type="submit">Submit payment details <span>→</span></button></form>
<div class="notice warning">Submitting evidence does not automatically confirm payment. The recipient will verify the credit manually.</div>
</section>
<?php else: ?>
<section class="panel center success-panel"><div class="success-icon">✓</div><div class="eyebrow">DETAILS RECEIVED</div><h2>Thank you!</h2><p class="muted">Your payment details have been submitted for manual verification. The recipient will review the transaction and contact you if needed.</p><div class="status-chip">● PENDING VERIFICATION</div><?php if(!empty($_SESSION['nexus_public_ref'])): ?><p class="small"><b>Submission reference:</b> <?= e(substr($_SESSION['nexus_public_ref'],0,12)) ?>…</p><a class="btn secondary" href="<?= e(payment_status_url($_SESSION['nexus_public_ref'])) ?>">Track payment status</a><?php unset($_SESSION['nexus_public_ref']); endif; ?></section>
<?php endif; ?>
</div></section></main>
<?php require __DIR__.'/includes/footer.php'; ?>
