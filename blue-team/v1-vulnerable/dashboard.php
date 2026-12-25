<?php
/**
 * Panel Redaksi (Dashboard Admin)
 * Hanya bisa diakses setelah login
 */
require_once __DIR__ . '/config.php';
require_login();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Panel Redaksi — <?= APP_NAME ?></title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: #f6f7f9; color: #111827; line-height: 1.5; }
    .header { background: #ffffff; border-bottom: 1px solid #e5e7eb; }
    .header-inner { max-width: 1040px; margin: 0 auto; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
    .brand { font-weight: 700; font-size: 16px; color: #111827; text-decoration: none; }
    .nav { display: flex; align-items: center; gap: 18px; font-size: 14px; }
    .nav a { color: #374151; text-decoration: none; font-weight: 500; }
    .nav a:hover { color: #111827; }
    .user-name { font-size: 13px; color: #4b5563; }
    .container { max-width: 1040px; margin: 28px auto; padding: 0 24px; display: grid; grid-template-columns: 1fr 1.2fr; gap: 24px; align-items: start; }
    .panel { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 22px; }
    h1 { margin: 0 0 18px; font-size: 18px; font-weight: 700; }
    h2 { margin: 0 0 14px; font-size: 16px; font-weight: 700; }
    label { display: block; font-size: 13px; font-weight: 600; margin: 12px 0 5px; color: #374151; }
    input[type="text"], select, textarea { width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; font-family: inherit; }
    textarea { min-height: 88px; resize: vertical; }
    input[type="file"] { font-size: 13px; width: 100%; margin-top: 4px; }
    .btn { margin-top: 16px; background: #1e3a5f; color: #ffffff; border: none; padding: 10px 16px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; }
    .btn:hover { background: #162d4a; }
    .btn-del { background: #ffffff; color: #b91c1c; border: 1px solid #fecaca; padding: 5px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; }
    .post-row { border-bottom: 1px solid #e5e7eb; padding: 14px 0; display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }
    .post-row:last-child { border-bottom: none; padding-bottom: 0; }
    .post-title { font-weight: 600; font-size: 14px; margin: 0 0 4px; }
    .post-meta { font-size: 12px; color: #6b7280; }
    .status { margin-top: 12px; padding: 10px 12px; border-radius: 6px; font-family: monospace; font-size: 12px; background: #f3f4f6; border: 1px solid #e5e7eb; display: none; word-break: break-all; }
    @media (max-width: 820px) { .container { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  <header class="header">
    <div class="header-inner">
      <a class="brand" href="/"><?= APP_NAME ?></a>
      <nav class="nav">
        <span class="user-name"><?= h($_SESSION['full_name']) ?> (<?= h($_SESSION['role']) ?>)</span>
        <a href="/">Lihat Portal</a>
        <a href="logout.php">Keluar</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <div style="display:flex; flex-direction:column; gap:20px;">
      <!-- Form Buat Pengumuman -->
      <section class="panel">
        <h1>Terbitkan Pengumuman</h1>
        <form id="postForm" enctype="multipart/form-data">
          <label for="title">Judul</label>
          <input id="title" name="title" type="text" required />

          <label for="category">Kategori</label>
          <select id="category" name="category">
            <option value="Akademik">Akademik</option>
            <option value="Kemahasiswaan">Kemahasiswaan</option>
            <option value="Event">Event</option>
          </select>

          <label for="summary">Ringkasan</label>
          <textarea id="summary" name="summary" required></textarea>

          <label for="postFile">Lampiran gambar (JPG atau PNG)</label>
          <input id="postFile" name="file" type="file" accept=".jpg,.jpeg,.png" />

          <button class="btn" type="submit">Simpan Pengumuman</button>
        </form>
        <div id="postStatus" class="status"></div>
      </section>

      <!-- Form Upload Media -->
      <section class="panel">
        <h2>Unggah Media</h2>
        <form id="uploadForm" action="upload.php" method="POST" enctype="multipart/form-data">
          <label for="mediaFile">Berkas gambar (JPG atau PNG)</label>
          <input id="mediaFile" name="file" type="file" accept=".jpg,.jpeg,.png" required />
          <button class="btn" type="submit">Unggah Berkas</button>
        </form>
        <div id="uploadStatus" class="status"></div>
      </section>
    </div>

    <!-- Daftar Pengumuman -->
    <section class="panel">
      <h1>Daftar Pengumuman</h1>
      <div id="adminPostList"></div>
    </section>
  </main>

  <script>
    async function loadAdminPosts() {
      const res = await fetch('api_posts.php');
      const data = await res.json();
      const wrap = document.getElementById('adminPostList');
      if (!data.posts.length) {
        wrap.innerHTML = '<p style="font-size:14px;color:#6b7280;">Belum ada pengumuman.</p>';
        return;
      }
      wrap.innerHTML = data.posts.map(p => `
        <div class="post-row">
          <div>
            <p class="post-title">${p.title}</p>
            <div class="post-meta">${p.category} &bull; ${p.created_at} &bull; ${p.author}</div>
          </div>
          <button class="btn-del" onclick="deletePost(${p.id})">Hapus</button>
        </div>
      `).join('');
    }

    async function deletePost(id) {
      await fetch('api_posts.php?id=' + id, { method: 'DELETE' });
      loadAdminPosts();
    }

    document.getElementById('postForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const box = document.getElementById('postStatus');
      const res = await fetch('api_posts.php', { method: 'POST', body: new FormData(e.target) });
      box.style.display = 'block';
      box.textContent = `HTTP ${res.status}: ${await res.text()}`;
      if (res.ok) {
        e.target.reset();
        loadAdminPosts();
      }
    });

    document.getElementById('uploadForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const box = document.getElementById('uploadStatus');
      const formData = new FormData(e.target);
      const res = await fetch('upload.php', { method: 'POST', body: formData });
      box.style.display = 'block';
      box.textContent = `HTTP ${res.status}: ${await res.text()}`;
    });

    loadAdminPosts();
  </script>
</body>
</html>
