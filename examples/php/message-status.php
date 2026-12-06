<?php
require __DIR__ . '/SmsGateway.php';
if (PHP_SAPI !== 'cli') exit;
if ($argc !== 2 || !ctype_digit($argv[1])) exit("Usage: php message-status.php JOB_ID\n");
foreach (SmsGateway::fromEnvironment()->queue() as $job) {
    if ((string)$job['id'] === $argv[1]) {
        echo json_encode($job, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), PHP_EOL;
        exit;
    }
}
fwrite(STDERR, "Job not in current queue snapshot; this does not establish delivery or failure.\n");
exit(1);
