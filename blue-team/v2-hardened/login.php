<?php
/**
 * Login v2 — HARDENED (MAX)
 * - Parameterized query → NO SQLi
 * - password_verify (bcrypt) → NO PASSWORD LEAK
 * - Rate limiting → cegah brute force (5x/15menit)
 * - CSRF token → cegah cross-site request
 * - SQLi pattern detection + logging
 * - Session regeneration
 */

require_once __DIR__ . '/config.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    csrf_check();

    // Rate limit check
    if (!check_rate_limit()) {
        $remaining = ceil(LOGIN_LOCKOUT_SECONDS / 60);
        log_security_event('RATE_LIMIT', 'Login blocked — too many attempts');
        $error = "Terlalu banyak percobaan gagal. Silakan coba lagi dalam {$remaining} menit.";
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // SQLi pattern detection
        if (preg_match(SQLI_PATTERN, $username) || preg_match(SQLI_PATTERN, $password)) {
            log_security_event('SQLI_ATTEMPT', "username={$username}");
        }

        $db   = get_db();
        $stmt = $db->prepare(
            "SELECT id, username, password, role, full_name FROM users WHERE username = :username"
        );
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            session_regenerate_id(true);

            // Reset CSRF setelah login sukses
            csrf_token();

            header('Location: dashboard.php');
            exit;
        }

        // Record failed attempt
        record_failed_attempt();
        $remaining = get_remaining_attempts();
        log_security_event('LOGIN_FAILED', "username={$username} | remaining={$remaining}");

        if ($remaining <= 0) {
            $error = "Terlalu banyak percobaan. Akun terkunci selama 15 menit.";
        } else {
            $error = "Nama pengguna atau kata sandi tidak sesuai. ({$remaining} percobaan tersisa)";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Masuk Staf — <?= APP_NAME ?> [SECURED]</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: #f6f7f9; color: #111827; min-height: 100vh; display: flex; flex-direction: column; }
    .header { background: #ffffff; border-bottom: 1px solid #e5e7eb; }
    .header-inner { max-width: 1040px; margin: 0 auto; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; }
    .brand { font-weight: 700; font-size: 16px; color: #111827; text-decoration: none; }
    .back-link { font-size: 14px; color: #1e3a5f; text-decoration: none; font-weight: 500; }
    .wrap { flex: 1; display: grid; place-items: center; padding: 24px; }
    .card { width: 100%; max-width: 420px; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 28px; }
    h1 { margin: 0 0 20px; font-size: 20px; font-weight: 700; }
    label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #374151; }
    input[type="text"], input[type="password"] { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; margin-bottom: 16px; }
    input:focus { outline: 2px solid #059669; border-color: #059669; }
    button { width: 100%; background: #059669; color: #ffffff; border: none; padding: 10px 16px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; }
    button:hover { background: #047857; }
    .alert { padding: 10px 12px; border-radius: 6px; font-size: 13px; margin-bottom: 16px; }
    .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
    .secured-notice { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 8px 12px; border-radius: 4px; font-size: 11px; margin-top: 16px; line-height: 1.5; }
    .shield-badge { display: inline-block; background: #059669; color: #fff; font-size: 10px; padding: 2px 6px; border-radius: 3px; font-weight: 700; margin-right: 3px; }
  </style>
</head>
<body>
  <header class="header">
    <div class="header-inner">
      <a class="brand" href="/"><?= APP_NAME ?></a>
      <a class="back-link" href="/">← Kembali ke Beranda</a>
    </div>
  </header>
  <main class="wrap">
    <div class="card">
      <h1>🔒 Masuk ke Panel Redaksi</h1>
      <?php if ($error): ?>
      <div class="alert alert-error"><?= h($error) ?></div>
      <?php endif; ?>
      <form method="POST" action="login.php">
        <?= csrf_field() ?>
        <label for="username">Nama pengguna</label>
        <input id="username" name="username" type="text" autocomplete="username" required />
        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required />
        <button type="submit">Masuk</button>
      </form>
      <div class="secured-notice">
        <span class="shield-badge">🛡️</span> Parameterized query + bcrypt |
        <span class="shield-badge">🛡️</span> Rate limit (<?= MAX_LOGIN_ATTEMPTS ?>x/<?= LOGIN_LOCKOUT_SECONDS/60 ?>min) |
        <span class="shield-badge">🛡️</span> CSRF protected |
        <span class="shield-badge">🛡️</span> SQLi detection
      </div>
    </div>
  </main>
</body>
</html>
