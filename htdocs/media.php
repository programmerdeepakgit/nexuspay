<?php
require __DIR__.'/includes/bootstrap.php';
$type=$_GET['type']??'';
if ($type==='qr') {
    $file=setting('qr_file');
    if (!$file || !preg_match('/^[a-f0-9]{48}\.(jpg|png|webp)$/',$file)) { http_response_code(404); exit; }
    $path=safe_upload_dir().'/'.$file;
    if (!is_file($path)) { http_response_code(404); exit; }
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($path);
    if (!in_array($mime,['image/jpeg','image/png','image/webp'],true)) { http_response_code(404); exit; }
    header('Content-Type: '.$mime); header('Cache-Control: public, max-age=300'); readfile($path); exit;
}
if ($type==='linkqr') {
    $token=(string)($_GET['t']??'');
    $link=payment_link_by_token($token);
    $file=$link['qr_file']??'';
    if (!$file || !preg_match('/^[a-f0-9]{48}\.(jpg|png|webp)$/',$file)) { http_response_code(404); exit; }
    $path=safe_upload_dir().'/'.$file;
    if (!is_file($path)) { http_response_code(404); exit; }
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($path);
    if (!in_array($mime,['image/jpeg','image/png','image/webp'],true)) { http_response_code(404); exit; }
    header('Content-Type: '.$mime); header('Cache-Control: public, max-age=300'); readfile($path); exit;
}
if ($type==='evidence') {
    require_admin();
    $id=(int)($_GET['id']??0);
    $s=db()->prepare('SELECT screenshot_file FROM payments WHERE id=?'); $s->execute([$id]); $f=$s->fetchColumn();
    if (!$f || !preg_match('/^[a-f0-9]{48}\.(jpg|png|webp)$/',$f)) { http_response_code(404); exit; }
    $path=safe_upload_dir().'/'.$f;
    if (!is_file($path)) { http_response_code(404); exit; }
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($path);
    if (!in_array($mime,['image/jpeg','image/png','image/webp'],true)) { http_response_code(404); exit; }
    header('Content-Type: '.$mime); header('Content-Disposition: inline; filename="payment-evidence.'.$mime.'"'); header('Cache-Control: no-store'); readfile($path); exit;
}
http_response_code(404);
