<?php
/**
 * Portal Informasi Akademik — v2-hardened (PHP)
 * 
 * HARDENED SECURITY:
 *  ✅ Parameterized query (SQLi)
 *  ✅ SQLi pattern detection + logging
 *  ✅ Whitelist ekstensi + magic bytes
 *  ✅ basename() + UUID rename
 *  ✅ Security logging + Discord Webhook
 *  ✅ File integrity monitoring (SHA-256)
 *  ✅ Session cookie hardening (HttpOnly, SameSite, Secure)
 *  ✅ Security headers (CSP, X-Frame-Options, X-Content-Type)
 *  ✅ Password hashing (bcrypt)
 *  ✅ CSRF protection
 *  ✅ Rate limiting login
 *  ✅ XSS prevention on post output
 */

// ============================================================
// Session Hardening
// ============================================================
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.cookie_secure', (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 1 : 0);
ini_set('session.use_strict_mode', 1);
@session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    'lifetime' => 3600,
]);

session_start();
error_reporting(0);
ini_set('display_errors', 0);

// ============================================================
// Security Headers
// ============================================================
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-XSS-Protection: 1; mode=block');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data: blob:;");

define('DB_PATH', __DIR__ . '/portal.db');
define('UPLOAD_DIR', __DIR__ . '/safe_uploads');
define('LOG_PATH', __DIR__ . '/security.log');
define('INDEX_PATH', __DIR__ . '/index.php');
define('APP_NAME', 'Portal Informasi Akademik');
define('ALLOWED_EXT', ['jpg', 'jpeg', 'png']);
define('DISCORD_WEBHOOK', getenv('DISCORD_WEBHOOK_URL') ?: '');
define('SQLI_PATTERN', '/(\'|--|;|\/\*|\*\/|\bOR\b|\bUNION\b|\bSELECT\b)/i');

// Rate limiting
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_SECONDS', 900); // 15 menit

// ============================================================
// CSRF Token
// ============================================================
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check(): void {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals(csrf_token(), $token)) {
        log_security_event('CSRF_FAILURE', 'Token mismatch');
        http_response_code(403);
        die(json_encode(['status' => 'blocked', 'reason' => 'CSRF token invalid']));
    }
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

// ============================================================
// Rate Limiting
// ============================================================
function check_rate_limit(): bool {
    $db = get_db();
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $cutoff = time() - LOGIN_LOCKOUT_SECONDS;

    // Bersihin attempt lama
    $db->prepare("DELETE FROM login_attempts WHERE attempted_at < ?")->execute([$cutoff]);

    // Hitung percobaan dalam window
    $count = $db->prepare(
        "SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempted_at > ?"
    );
    $count->execute([$ip, $cutoff]);
    $attempts = (int) $count->fetchColumn();

    return $attempts < MAX_LOGIN_ATTEMPTS;
}

function record_failed_attempt(): void {
    $db = get_db();
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $db->prepare("INSERT INTO login_attempts (ip, attempted_at) VALUES (?, ?)")
        ->execute([$ip, time()]);
}

function get_remaining_attempts(): int {
    $db = get_db();
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $cutoff = time() - LOGIN_LOCKOUT_SECONDS;
    $count = $db->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempted_at > ?");
    $count->execute([$ip, $cutoff]);
    return MAX_LOGIN_ATTEMPTS - (int) $count->fetchColumn();
}

// ============================================================
// File Integrity Baseline
// ============================================================
function get_file_hash(string $path): string {
    if (!file_exists($path)) return '';
    return hash_file('sha256', $path);
}
define('INDEX_BASELINE_HASH', get_file_hash(INDEX_PATH));

// ============================================================
// Security Logging + Discord Alert
// ============================================================
function log_security_event(string $event_type, string $detail): void {
    $ts  = date('Y-m-d H:i:s');
    $ip  = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $msg = "[{$ts}] ALERT={$event_type} IP={$ip} DETAIL={$detail}";

    // Terminal output — live monitoring di terminal SOC lead!
    // Warna ANSI: merah untuk alert, kuning untuk warning, putih untuk info
    $termColors = match (true) {
        str_contains($event_type, 'SQLI')       => "\033[1;31m",  // MERAH bold
        str_contains($event_type, 'BLOCKED')    => "\033[1;31m",  // MERAH bold
        str_contains($event_type, 'INTEGRITY')  => "\033[1;35m",  // MAGENTA
        str_contains($event_type, 'FAILED')     => "\033[1;33m",  // KUNING
        str_contains($event_type, 'RATE')       => "\033[1;33m",  // KUNING
        str_contains($event_type, 'CSRF')       => "\033[1;31m",  // MERAH
        default                                  => "\033[0;37m",  // PUTIH
    };
    $reset = "\033[0m";
    file_put_contents('php://stderr', "{$termColors}🛡️ {$msg}{$reset}\n", FILE_APPEND);

    // Tulis ke security.log
    @file_put_contents(LOG_PATH, $msg . "\n", FILE_APPEND | LOCK_EX);

    // Discord Webhook
    if (DISCORD_WEBHOOK) {
        $payload = json_encode(['content' => "**🛡️ SOC ALERT:** {$msg}"]);
        $ch = curl_init(DISCORD_WEBHOOK);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 3,
        ]);
        curl_exec($ch);
        curl_close($ch);
    }
}

// ============================================================
// Magic bytes validation
// ============================================================
function is_valid_image_magic_bytes(string $filepath): bool {
    $fp = fopen($filepath, 'rb');
    if (!$fp) return false;
    $header = fread($fp, 8);
    fclose($fp);
    return str_starts_with($header, "\x89PNG\r\n\x1a\n")
        || str_starts_with($header, "\xff\xd8\xff");
}

// ============================================================
// Database
// ============================================================
function get_db(): PDO {
    static $instance = null;
    if ($instance === null) {
        $instance = new PDO('sqlite:' . DB_PATH);
        $instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        // Busy timeout — cegah "database is locked" saat concurrent access
        $instance->exec('PRAGMA busy_timeout = 5000');
        $instance->exec('PRAGMA journal_mode = WAL');
    }
    return $instance;
}

function init_db(): void {
    $db = get_db();

    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        role TEXT NOT NULL,
        full_name TEXT NOT NULL
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS posts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        category TEXT NOT NULL,
        author TEXT NOT NULL,
        created_at TEXT NOT NULL,
        summary TEXT NOT NULL,
        attachment_url TEXT
    )");

    // Rate limiting table
    $db->exec("CREATE TABLE IF NOT EXISTS login_attempts (
        ip TEXT NOT NULL,
        attempted_at INTEGER NOT NULL
    )");
    $db->exec("CREATE INDEX IF NOT EXISTS idx_attempts ON login_attempts(ip, attempted_at)");

    // Seed user — password DI-HASH!
    if ($db->query("SELECT COUNT(*) FROM users")->fetchColumn() == 0) {
        $stmt = $db->prepare("INSERT INTO users (username, password, role, full_name) VALUES (?, ?, ?, ?)");
        $stmt->execute(['admin', password_hash('AdminKampus#2026', PASSWORD_BCRYPT), 'admin',  'Bagian Akademik']);
        $stmt->execute(['dosen', password_hash('DosenKPL#2026', PASSWORD_BCRYPT),    'editor', 'Koordinator KPL']);
    }

    // Seed posts — data DISANITASI
    if ($db->query("SELECT COUNT(*) FROM posts")->fetchColumn() == 0) {
        $stmt = $db->prepare("INSERT INTO posts (title, category, author, created_at, summary, attachment_url) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            'Jadwal Pelaksanaan Asesmen 3 KPL — Pekan 16',
            'Akademik', 'Koordinator KPL', '2026-12-21',
            'Pengumpulan source code pada repository GitHub dan video simulasi Red Team vs Blue Team dijadwalkan pada Pekan 16.', null
        ]);
        $stmt->execute([
            'Pendaftaran Asisten Praktikum Semester Genap',
            'Kemahasiswaan', 'Laboratorium RPL', '2026-12-19',
            'Mahasiswa aktif angkatan 2023 dan 2024 dengan IPK minimal 3.25 dapat mengajukan berkas pendaftaran melalui admin prodi.', null
        ]);
        $stmt->execute([
            'Pembaruan Sistem Keamanan Portal Akademik',
            'Event', 'Blue Team 2', '2026-12-24',
            'Otentikasi menggunakan parameterized query + password hashing bcrypt, validasi magic bytes untuk unggahan media, CSRF protection, rate limiting login, security headers, session hardening, dan pemantauan integritas berkas.', null
        ]);
    }
}

init_db();

// ============================================================
// Helpers
// ============================================================
function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// XSS-safe sanitize for display
function sanitize_post(array $post): array {
    foreach (['title', 'category', 'author', 'summary'] as $field) {
        if (isset($post[$field])) {
            $post[$field] = htmlspecialchars($post[$field], ENT_QUOTES, 'UTF-8');
        }
    }
    if (!empty($post['attachment_url'])) {
        $post['attachment_url'] = htmlspecialchars($post['attachment_url'], ENT_QUOTES, 'UTF-8');
    }
    return $post;
}

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
