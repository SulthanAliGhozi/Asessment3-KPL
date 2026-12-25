<?php
/**
 * Endpoint Upload File — VULNERABLE
 * 
 * Celah:
 * 1. Hanya memvalidasi Content-Type header (bisa di-spoof)
 * 2. Tidak cek ekstensi file (whitelist)
 * 3. Tidak cek magic bytes isi file
 * 4. Pakai nama file asli tanpa sanitasi -> Path Traversal
 * 5. Folder uploads/ bisa mengeksekusi PHP -> Web Shell
 */

require_once __DIR__ . '/config.php';
require_login();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'reason' => 'Method not allowed']);
    exit;
}

if (empty($_FILES['file']['name'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'reason' => 'File tidak ditemukan']);
    exit;
}

$f = $_FILES['file'];
$filename = $f['name'];       // NAMA ASLI — TIDAK DISANITASI!
$tmpPath  = $f['tmp_name'];

// ================================================================
// VULNERABLE #1: Hanya cek Content-Type dari client (bisa spoofing)
// Penyerang bisa set Content-Type: image/jpeg meskipun upload .php
// ================================================================
$clientMime = $f['type'];  // Ini datangnya dari client, TIDAK BISA DIPERCAYA!

if (!in_array($clientMime, ['image/jpeg', 'image/png'])) {
    http_response_code(400);
    echo json_encode(['status' => 'rejected', 'reason' => 'Hanya menerima Content-Type gambar (JPG/PNG)']);
    exit;
}

// ================================================================
// VULNERABLE #2: Pakai nama file asli tanpa basename()
// Penyerang bisa kirim: ../index.php -> overwrite halaman utama!
// ================================================================
$targetPath = UPLOAD_DIR . '/' . $filename;

// Buat folder tujuan jika belum ada (makin parah: bikin folder rekursif)
$targetDir = dirname($targetPath);
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}

if (move_uploaded_file($tmpPath, $targetPath)) {
    $url = 'uploads/' . $filename;
    http_response_code(200);
    echo json_encode([
        'status'   => 'ok',
        'saved_as' => $filename,
        'url'      => $url
    ], JSON_UNESCAPED_UNICODE);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'reason' => 'Gagal menyimpan file']);
}
