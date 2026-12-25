<?php
/**
 * API Posts — JSON endpoint
 * GET  /api_posts.php          -> semua post
 * GET  /api_posts.php?category=Akademik&q=cari  -> filter
 * POST /api_posts.php          -> buat post baru (harus login)
 * DELETE /api_posts.php?id=5   -> hapus post (harus login)
 */

require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

// --- GET: Ambil daftar post ---
if ($method === 'GET') {
    $category = trim($_GET['category'] ?? '');
    $q        = trim($_GET['q'] ?? '');

    $db = get_db();
    $rows = $db->query("SELECT * FROM posts ORDER BY id DESC")->fetchAll();

    $posts = [];
    foreach ($rows as $r) {
        if ($category && $category !== 'Semua' && $r['category'] !== $category) continue;
        if ($q && stripos($r['title'], $q) === false && stripos($r['summary'], $q) === false) continue;
        $posts[] = $r;
    }

    echo json_encode(['posts' => $posts], JSON_UNESCAPED_UNICODE);
    exit;
}

// --- POST: Buat post baru ---
if ($method === 'POST') {
    require_login();

    $title    = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? 'Akademik');
    $summary  = trim($_POST['summary'] ?? '');

    if (!$title || !$summary) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'reason' => 'Judul dan ringkasan wajib diisi'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $attachment_url = null;
    if (!empty($_FILES['file']['name'])) {
        $f = $_FILES['file'];

        // VULNERABLE: cuma cek MIME type dari client
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $f['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, ['image/jpeg', 'image/png'])) {
            http_response_code(400);
            echo json_encode(['status' => 'rejected', 'reason' => 'Hanya menerima file gambar (JPG/PNG)'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // VULNERABLE: pakai nama asli, tanpa basename, rentan path traversal
        $target = UPLOAD_DIR . '/' . $f['name'];
        $targetDir = dirname($target);
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        move_uploaded_file($f['tmp_name'], $target);
        $attachment_url = 'uploads/' . $f['name'];
    }

    $db = get_db();
    $stmt = $db->prepare("INSERT INTO posts (title, category, author, created_at, summary, attachment_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $title,
        $category,
        $_SESSION['full_name'] ?? 'Admin',
        date('Y-m-d'),
        $summary,
        $attachment_url
    ]);

    http_response_code(201);
    echo json_encode(['status' => 'ok'], JSON_UNESCAPED_UNICODE);
    exit;
}

// --- DELETE: Hapus post ---
if ($method === 'DELETE') {
    require_login();
    $id = intval($_GET['id'] ?? 0);
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'reason' => 'ID tidak valid'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $db = get_db();
    $stmt = $db->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$id]);

    echo json_encode(['status' => 'deleted'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Method tidak didukung
http_response_code(405);
echo json_encode(['status' => 'error', 'reason' => 'Method not allowed']);
