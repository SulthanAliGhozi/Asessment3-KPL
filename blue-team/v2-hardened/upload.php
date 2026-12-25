<?php
/**
 * Upload v2 — HARDENED (MAX)
 * - CSRF protection
 * - basename() → cegah path traversal
 * - Whitelist ekstensi
 * - Magic bytes validation
 * - UUID rename → file gak bisa ditebak
 * - Simpan di safe_uploads/ → terisolasi
 */

require_once __DIR__ . '/config.php';
require_login();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'reason' => 'Method not allowed']);
    exit;
}

// CSRF check
csrf_check();

// Validasi: File harus ada
if (empty($_FILES['file']['name']) || empty($_FILES['file']['tmp_name'])) {
    log_security_event('MISSING_FILE', '-');
    http_response_code(400);
    echo json_encode(['status' => 'rejected', 'reason' => 'Berkas tidak valid']);
    exit;
}

$f        = $_FILES['file'];
$origName = $f['name'];
$tmpPath  = $f['tmp_name'];

// basename() → hapus path traversal
$cleanName = basename($origName);

// Harus punya ekstensi
if (!str_contains($cleanName, '.')) {
    log_security_event('BLOCKED_UPLOAD', "no_extension:{$origName}");
    http_response_code(403);
    echo json_encode(['status' => 'blocked', 'reason' => 'Jenis berkas ditolak']);
    exit;
}

// Whitelist ekstensi
$ext = strtolower(pathinfo($cleanName, PATHINFO_EXTENSION));
if (!in_array($ext, ALLOWED_EXT)) {
    log_security_event('BLOCKED_UPLOAD', "bad_extension:{$origName}");
    http_response_code(403);
    echo json_encode(['status' => 'blocked', 'reason' => 'Jenis berkas ditolak']);
    exit;
}

// Magic bytes validation
if (!is_valid_image_magic_bytes($tmpPath)) {
    log_security_event('BLOCKED_UPLOAD', "bad_magic_bytes:{$origName}");
    http_response_code(403);
    echo json_encode(['status' => 'blocked', 'reason' => 'Jenis berkas ditolak']);
    exit;
}

// UUID rename → file gak executable & gak bisa ditebak
$safeName = bin2hex(random_bytes(16)) . '.' . $ext;
$targetPath = UPLOAD_DIR . '/' . $safeName;

if (move_uploaded_file($tmpPath, $targetPath)) {
    http_response_code(200);
    echo json_encode([
        'status'   => 'ok',
        'saved_as' => $safeName,
        'url'      => 'safe_uploads/' . $safeName
    ], JSON_UNESCAPED_UNICODE);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'reason' => 'Gagal menyimpan file']);
}
