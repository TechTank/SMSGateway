<?php
declare(strict_types=1);
require dirname(__DIR__) . '/SmsGateway.php';
// Read-only, local development dashboard. Do not publish without access controls.
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; frame-ancestors 'none'; base-uri 'none'");
header('X-Content-Type-Options: nosniff');
function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$status = []; $jobs = []; $error = false;
try {
    $gateway = SmsGateway::fromEnvironment();
    $status = $gateway->status();
    $jobs = $gateway->queue(100);
} catch (Throwable $ex) { $error = true; }
?>
<!doctype html>
<html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>SMS Gateway dashboard</title>
<style>
body{background:#0e1725;color:#edf4ff;font:16px system-ui;margin:0}main{max-width:960px;margin:auto;padding:24px}h1{margin-bottom:4px}a{color:#95c8ff}.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:12px}.card,section{background:#172538;border-radius:14px;padding:16px;margin:12px 0}.value{font-size:28px;font-weight:bold;color:#75dcb0}.scroll{overflow:auto}table{width:100%;border-collapse:collapse}td,th{padding:12px;text-align:left;border-bottom:1px solid #35445a}small{color:#adbed0}.error{color:#ffbd93}
</style><main><h1>SMS Gateway</h1><small>Local read-only dashboard · <a href="./">Refresh</a></small>
<?php if ($error): ?><p class="error">Gateway unavailable. Check configuration, network and TLS pin.</p><?php else: ?>
<p>Mode: <?=e($status['mode'] ?? 'unknown')?> · Plan: <?=e($status['licensing']['plan'] ?? 'unknown')?></p>
<div class="cards"><?php foreach (['queueDepth'=>'Pending','sent'=>'Sent','received'=>'Received','delivered'=>'Delivered','failed'=>'Failed'] as $key=>$label): ?>
<div class="card"><?=e($label)?><div class="value"><?=e($status[$key] ?? '—')?></div></div>
<?php endforeach; ?></div>
<section><h2>Recent queue</h2><small>Redacted snapshot, up to 100 jobs. Sent is not proof of delivery.</small>
<div class="scroll"><table><thead><tr><th>ID</th><th>Status</th><th>Routing</th><th>Attempts</th><th>Delivered parts</th></tr></thead><tbody>
<?php foreach ($jobs as $job): ?><tr><?php foreach (['id','status','routing','attempts','deliveredParts'] as $k): ?><td><?=e($job[$k] ?? '—')?></td><?php endforeach; ?></tr><?php endforeach; ?>
</tbody></table></div><?php if (!$jobs): ?><p>No jobs in this snapshot.</p><?php endif; ?></section>
<?php endif; ?></main></html>
