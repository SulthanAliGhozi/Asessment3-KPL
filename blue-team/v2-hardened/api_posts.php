<?php
/**
 * API Posts v2 — HARDENED
 * GET: daftar post (public)
 * POST: buat post (login required, upload divalidasi ketat)
 * DELETE: hapus post (login required)
 */
require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

// GET
if ($method === 'GET') {
    $category = trim($_GET['category'] ?? '');
    $q        = trim($_GET['q'] ?? '');
    $db = get_db();
    $rows = $db->query("SELECT * FROM posts ORDER BY id DESC")->fetchAll();
    $posts = [];
    foreach ($rows as $r) {
        if ($category && $category !== 'Semua' && $r['category'] !== $category) continue;
        if ($q && stripos($r['title'], $q) === false && stripos($r['summary'], $q) === false) continue;
        // Sanitize XSS on output
        $posts[] = sanitize_post($r);
    }
    echo json_encode(['posts' => $posts], JSON_UNESCAPED_UNICODE);
    exit;
}

// POST — Create post (HARDENED upload)
if ($method === 'POST') {
    require_login();

    $title    = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? 'Akademik');
    $summary  = trim($_POST['summary'] ?? '');

    if (!$title || !$summary) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'reason' => 'Judul dan ringkasan wajib diisi']);
        exit;
    }

    $attachment_url = null;
    if (!empty($_FILES['file']['name'])) {
        $f = $_FILES['file'];

        // HARDENED: basename dulu
        $cleanName = basename($f['name']);
        if (!str_contains($cleanName, '.')) {
            http_response_code(403);
            echo json_encode(['status' => 'blocked', 'reason' => 'Jenis berkas ditolak']);
            exit;
        }

        // HARDENED: whitelist ekstensi
        $ext = strtolower(pathinfo($cleanName, PATHINFO_EXTENSION));
        if (!in_array($ext, ALLOWED_EXT)) {
            http_response_code(403);
            echo json_encode(['status' => 'blocked', 'reason' => 'Jenis berkas ditolak']);
            exit;
        }

        // HARDENED: magic bytes
        if (!is_valid_image_magic_bytes($f['tmp_name'])) {
            http_response_code(403);
            echo json_encode(['status' => 'blocked', 'reason' => 'Jenis berkas ditolak']);
            exit;
        }

        // HARDENED: UUID rename
        $safeName = bin2hex(random_bytes(16)) . '.' . $ext;
        move_uploaded_file($f['tmp_name'], UPLOAD_DIR . '/' . $safeName);
        $attachment_url = 'safe_uploads/' . $safeName;
    }

    $db = get_db();
    $stmt = $db->prepare("INSERT INTO posts (title, category, author, created_at, summary, attachment_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $category, $_SESSION['full_name'] ?? 'Admin', date('Y-m-d'), $summary, $attachment_url]);

    http_response_code(201);
    echo json_encode(['status' => 'ok']);
    exit;
}

// DELETE
if ($method === 'DELETE') {
    require_login();
    $id = intval($_GET['id'] ?? 0);
    if ($id <= 0) { http_response_code(400); echo json_encode(['status' => 'error']); exit; }
    $db = get_db();
    $db->prepare("DELETE FROM posts WHERE id = ?")->execute([$id]);
    echo json_encode(['status' => 'deleted']);
    exit;
}

http_response_code(405);
echo json_encode(['status' => 'error', 'reason' => 'Method not allowed']);
