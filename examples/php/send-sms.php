<?php
require __DIR__ . '/SmsGateway.php';
if (PHP_SAPI !== 'cli') exit;
if ($argc !== 4) exit("Usage: php send-sms.php PHONE TEXT IDEMPOTENCY_KEY\n");
try {
    $gateway = SmsGateway::fromEnvironment();
    echo json_encode($gateway->send($argv[1], $argv[2], $argv[3]), JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), PHP_EOL;
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . " Do not blindly resend; reuse the same key and payload.\n");
    exit(1);
}
