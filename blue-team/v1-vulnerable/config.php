<?php
/**
 * Portal Informasi Akademik — v1-vulnerable
 * File konfigurasi & inisialisasi database
 * 
 * VULNERABLE BY DESIGN:
 * - Tidak ada proteksi CSRF
 * - Session cookie tidak di-hardening
 * - Error reporting verbose
 */

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_PATH', __DIR__ . '/portal.db');
define('UPLOAD_DIR', __DIR__ . '/uploads');
define('APP_NAME', 'Portal Informasi Akademik');
define('APP_SUBTITLE', 'D3 Rekayasa Perangkat Lunak Aplikasi');

// Pastikan folder uploads ada
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

/**
 * Buka koneksi SQLite via PDO
 */
function get_db(): PDO {
    $db = new PDO('sqlite:' . DB_PATH);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $db;
}

/**
 * Inisialisasi tabel & data awal
 */
function init_db(): void {
    $db = get_db();

    $db->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL,
            role TEXT NOT NULL,
            full_name TEXT NOT NULL
        )
    ");

    $db->exec("
        CREATE TABLE IF NOT EXISTS posts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            category TEXT NOT NULL,
            author TEXT NOT NULL,
            created_at TEXT NOT NULL,
            summary TEXT NOT NULL,
            attachment_url TEXT
        )
    ");

    // Seed user default jika belum ada
    $count = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    if ($count == 0) {
        $stmt = $db->prepare("INSERT INTO users (username, password, role, full_name) VALUES (?, ?, ?, ?)");
        $stmt->execute(['admin',    'AdminKampus#2026', 'admin',  'Bagian Akademik']);
        $stmt->execute(['dosen',    'DosenKPL#2026',    'editor', 'Koordinator KPL']);
    }

    // Seed pengumuman awal
    $count = $db->query("SELECT COUNT(*) FROM posts")->fetchColumn();
    if ($count == 0) {
        $stmt = $db->prepare("INSERT INTO posts (title, category, author, created_at, summary, attachment_url) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            'Jadwal Pelaksanaan Asesmen 3 KPL — Pekan 16',
            'Akademik',
            'Koordinator KPL',
            '2026-12-21',
            'Pengumpulan source code pada repository GitHub dan video simulasi Red Team vs Blue Team dijadwalkan pada Pekan 16.',
            null
        ]);
        $stmt->execute([
            'Pendaftaran Asisten Praktikum Semester Genap',
            'Kemahasiswaan',
            'Laboratorium RPL',
            '2026-12-19',
            'Mahasiswa aktif angkatan 2023 dan 2024 dengan IPK minimal 3.25 dapat mengajukan berkas pendaftaran melalui admin prodi.',
            null
        ]);
        $stmt->execute([
            'Kuliah Tamu Keamanan Perangkat Lunak',
            'Event',
            'Bagian Akademik',
            '2026-12-15',
            'Sesi pembahasan validasi input, otentikasi aman, dan pencegahan eksploitasi file upload pada aplikasi web.',
            null
        ]);
    }
}

// Jalankan inisialisasi
init_db();

/**
 * Helper: cek apakah user sudah login
 */
function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

/**
 * Helper: redirect ke login jika belum login
 */
function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Helper: escape HTML untuk output aman
 */
function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
