<?php
declare(strict_types=1);
// Optional SMS-only webhook: reply only to an opt-in test sender and exact keyword.
// Use HTTPS, firewall restrictions, no query logging and a private PHP environment.
header('Cache-Control: no-store');
$secret = getenv('SMSGW_WEBHOOK_SECRET');
$sender = getenv('SMSGW_REPLY_SENDER');
if (!$secret || !$sender || !is_string($_GET['secret'] ?? null) ||
    !hash_equals($secret, $_GET['secret'])) { http_response_code(403); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { http_response_code(405); exit; }
if (($_GET['type'] ?? '') !== 'SMS' || ($_GET['phone'] ?? '') !== $sender ||
    ($_GET['text'] ?? '') !== 'PING') { http_response_code(204); exit; }
$id = $_SERVER['HTTP_X_SMS_GATEWAY_EVENT_ID'] ?? '';
$dir = getenv('SMSGW_EVENT_DIR');
if (!$id || !$dir || !is_dir($dir) || !is_writable($dir)) { http_response_code(503); exit; }
// Atomic exclusive marker, outside webroot. At most one reply attempt per event;
// a crash after marker creation can lose a reply, not produce duplicates.
$path = rtrim($dir, '/').'/'.hash('sha256', $id);
$f = @fopen($path, 'x');
if ($f === false) { http_response_code(is_file($path) ? 204 : 503); exit; }
fclose($f);
header('text: PONG');
http_response_code(204);
