<?php
require __DIR__ . '/SmsGateway.php';
if (PHP_SAPI !== 'cli') exit;
echo json_encode(SmsGateway::fromEnvironment()->status(), JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), PHP_EOL;
