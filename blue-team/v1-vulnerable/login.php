<?php
/**
 * Halaman Login Staf — VULNERABLE
 * Celah: SQL Injection pada query autentikasi
 * Payload: username=admin' --&password=x
 */

require_once __DIR__ . '/config.php';

// Kalau udah login, redirect ke dashboard
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $db = get_db();

    // ============================================================
    // VULNERABLE: String interpolation langsung ke SQL query
    // Memungkinkan SQL Injection Login Bypass
    // Payload:  username = admin' --
    // ============================================================
    $query = "SELECT id, username, role, full_name FROM users WHERE username = '$username' AND password = '$password'";

    try {
        $user = $db->query($query)->fetch();
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }

    if (!empty($user)) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['role']      = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];
        header('Location: dashboard.php');
        exit;
    }

    if (!$error) {
        $error = "Nama pengguna atau kata sandi tidak sesuai.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Masuk Staf — <?= APP_NAME ?></title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: #f6f7f9; color: #111827; min-height: 100vh; display: flex; flex-direction: column; }
    .header { background: #ffffff; border-bottom: 1px solid #e5e7eb; }
    .header-inner { max-width: 1040px; margin: 0 auto; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; }
    .brand { font-weight: 700; font-size: 16px; color: #111827; text-decoration: none; }
    .back-link { font-size: 14px; color: #1e3a5f; text-decoration: none; font-weight: 500; }
    .wrap { flex: 1; display: grid; place-items: center; padding: 24px; }
    .card { width: 100%; max-width: 400px; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 28px; }
    h1 { margin: 0 0 20px; font-size: 20px; font-weight: 700; letter-spacing: -0.01em; }
    label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #374151; }
    input[type="text"], input[type="password"] { width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; margin-bottom: 16px; }
    input:focus { outline: 2px solid #1e3a5f; border-color: #1e3a5f; }
    button { width: 100%; background: #1e3a5f; color: #ffffff; border: none; padding: 10px 16px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; }
    button:hover { background: #162d4a; }
    .alert { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 10px 12px; border-radius: 6px; font-size: 13px; margin-bottom: 16px; }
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
      <h1>Masuk ke Panel Redaksi</h1>
      <?php if ($error): ?>
      <div class="alert" role="alert"><?= h($error) ?></div>
      <?php endif; ?>
      <form method="POST" action="login.php">
        <label for="username">Nama pengguna</label>
        <input id="username" name="username" type="text" autocomplete="username" required />

        <label for="password">Kata sandi</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required />

        <button type="submit">Masuk</button>
      </form>
    </div>
  </main>
</body>
</html>
