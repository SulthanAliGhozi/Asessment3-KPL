<?php
/**
 * SOC Terminal — Security Operations Center Log
 * Halaman ini TERSEMBUNYI — gak ada link di navbar
 * Akses langsung: /soc.php
 * SOC Lead memonitor dari sini
 */
require_once __DIR__ . '/config.php';

$logs = [];
if (file_exists(LOG_PATH)) {
    $lines = file(LOG_PATH, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $logs = array_reverse(array_slice($lines, -200));
}

$total = count($lines ?? []);
$sqli  = count(array_filter($logs, fn($l) => str_contains($l, 'SQLI_ATTEMPT')));
$block = count(array_filter($logs, fn($l) => str_contains($l, 'BLOCKED_UPLOAD')));
$lfail = count(array_filter($logs, fn($l) => str_contains($l, 'LOGIN_FAILED')));
$rate  = count(array_filter($logs, fn($l) => str_contains($l, 'RATE_LIMIT')));
$integ = count(array_filter($logs, fn($l) => str_contains($l, 'INTEGRITY_VIOLATION')));

$currentHash = get_file_hash(INDEX_PATH);
$integrityOk = (INDEX_BASELINE_HASH && $currentHash === INDEX_BASELINE_HASH);
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta http-equiv="refresh" content="3">
<title>root@<?= APP_NAME ?>: soc</title>
<style>
  *{margin:0;padding:0;box-sizing:border-box}
  body{
    background:#0a0a0a;color:#0f0;
    font-family:"Courier New","SF Mono","Fira Code",monospace;
    font-size:13px;line-height:1.6;
    padding:20px;
    min-height:100vh;
  }
  body::after{
    content:'';position:fixed;inset:0;
    background:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(0,255,0,.01) 2px,rgba(0,255,0,.01) 4px);
    pointer-events:none;z-index:999;
  }
  pre{white-space:pre-wrap;word-break:break-all}
  .prompt-line{color:#0ff}
  .alert-sqli{color:#fbbf24}
  .alert-block{color:#f87171}
  .alert-fail{color:#94a3b8}
  .alert-rate{color:#f59e0b}
  .alert-integ{color:#ef4444;font-weight:bold}
  .status{color:#059669}
  .sep{color:#333}
</style>
</head>
<body>
<pre style="color:#059669">
██╗    ██╗ █████╗ ██████╗ ███╗   ██╗██╗███╗   ██╗ ██████╗
██║    ██║██╔══██╗██╔══██╗████╗  ██║██║████╗  ██║██╔════╝
██║ █╗ ██║███████║██████╔╝██╔██╗ ██║██║██╔██╗ ██║██║  ███╗
██║███╗██║██╔══██║██╔══██╗██║╚██╗██║██║██║╚██╗██║██║   ██║
╚███╔███╔╝██║  ██║██║  ██║██║ ╚████║██║██║ ╚████║╚██████╔╝
 ╚══╝╚══╝ ╚═╝  ╚═╝╚═╝  ╚═╝╚═╝  ╚═══╝╚═╝╚═╝  ╚═══╝ ╚═════╝
 </pre>
<pre>
<span class="status">══════════════════════════════════════════════════</span>
  SOC Monitor — <?= APP_NAME ?> v2-hardened
  <span class="sep">Host:</span> <?= php_uname() ?>
  <span class="sep">User:</span> <?= get_current_user() ?>
  <span class="sep">PID:</span>  <?= getmypid() ?>
  <span class="sep">Time:</span> <?= date('Y-m-d H:i:s') ?>
<span class="status">══════════════════════════════════════════════════</span>

<span class="prompt-line">┌──(soc㉿<?= gethostname() ?>)-[~/v2-hardened]</span>
<span class="prompt-line">└─$ systemctl status security</span>

<span class="sep">▶ </span>Total Alerts       : <?= $total ?>
<span class="sep">▶ </span>SQLi Attempts      : <span class="alert-sqli"><?= $sqli ?></span>
<span class="sep">▶ </span>Blocked Uploads    : <span class="alert-block"><?= $block ?></span>
<span class="sep">▶ </span>Failed Logins      : <span class="alert-fail"><?= $lfail ?></span>
<span class="sep">▶ </span>Rate Limits        : <span class="alert-rate"><?= $rate ?></span>
<span class="sep">▶ </span>Integrity Violation: <span class="alert-integ"><?= $integ ?></span>

<span class="sep">▶ </span>index.php Integrity: <span class="status"><?= $integrityOk ? '[✔] INTACT' : '[✘] MODIFIED!' ?></span>
<span class="sep">▶ </span>Baseline SHA-256   : <?= substr(INDEX_BASELINE_HASH, 0, 16) ?>...

<span class="prompt-line">┌──(soc㉿<?= gethostname() ?>)-[~/v2-hardened]</span>
<span class="prompt-line">└─$ tail -f security.log</span>

<span class="sep">──────────────────────────────────────────────────</span>
<?php if (empty($logs)): ?>
<span class="status">[+] No alerts. System is clean.</span>
<?php else: ?>
<?php foreach (array_reverse($logs) as $line):
    $cls = '';
    if (str_contains($line, 'SQLI_ATTEMPT'))       $cls = 'alert-sqli';
    elseif (str_contains($line, 'BLOCKED_UPLOAD')) $cls = 'alert-block';
    elseif (str_contains($line, 'LOGIN_FAILED'))   $cls = 'alert-fail';
    elseif (str_contains($line, 'RATE_LIMIT'))     $cls = 'alert-rate';
    elseif (str_contains($line, 'INTEGRITY_VIOLATION')) $cls = 'alert-integ';
    elseif (str_contains($line, 'CSRF_FAILURE'))   $cls = 'alert-block';
?>
<span class="<?= $cls ?>"><?= h($line) ?></span>
<?php endforeach; endif; ?>

<span class="sep">──────────────────────────────────────────────────</span>
<span class="status">[auto-refresh 3s]</span> <span class="sep">|</span> <a href="/" style="color:#0f0;text-decoration:none;">◄ portal</a> <span class="sep">|</span> <a href="<?= $_SERVER['PHP_SELF'] ?>" style="color:#0f0;text-decoration:none;">⟳ refresh</a>
</pre>
</body>
</html>
