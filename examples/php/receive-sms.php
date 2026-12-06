<?php
declare(strict_types=1);
// SMS-only example. Protect this route with HTTPS and a private network/firewall.
header('Cache-Control: no-store');
$secret = getenv('SMSGW_WEBHOOK_SECRET');
$provided = $_GET['secret'] ?? null;
if (!$secret || !is_string($provided) || !hash_equals($secret, $provided)) {
    http_response_code(403);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { http_response_code(405); exit; }
$type = $_GET['type'] ?? '';
$phone = $_GET['phone'] ?? null;
$text = $_GET['text'] ?? null;
$eventId = $_SERVER['HTTP_X_SMS_GATEWAY_EVENT_ID'] ?? '';
if ($type !== 'SMS' || !is_string($phone) || !is_string($text) ||
    $phone === '' || !is_string($eventId) || $eventId === '') {
    http_response_code(400);
    exit;
}
// Replace with your application logic. Persist event ID with a unique constraint
// atomically with processing, so retries cannot repeat side effects.
// This demo deliberately stores no message content and sends no automatic reply.
http_response_code(204);
