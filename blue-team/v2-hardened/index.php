<?php
require_once __DIR__ . '/config.php';

// File Integrity Check (silent — cuma log)
if (INDEX_BASELINE_HASH && get_file_hash(INDEX_PATH) !== INDEX_BASELINE_HASH) {
    log_security_event('INTEGRITY_VIOLATION', 'index.php has been modified!');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Portal Informasi Akademik — D3IF-49-02</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: #f6f7f9; color: #111827; line-height: 1.55; }
    .header { background: #ffffff; border-bottom: 1px solid #e5e7eb; }
    .header-inner { max-width: 1040px; margin: 0 auto; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
    .brand { font-weight: 700; font-size: 16px; color: #111827; text-decoration: none; letter-spacing: -0.01em; }
    .nav { display: flex; align-items: center; gap: 20px; font-size: 14px; }
    .nav a { color: #374151; text-decoration: none; font-weight: 500; }
    .nav a:hover { color: #111827; }
    .nav-btn { background: #1e3a5f; color: #ffffff !important; padding: 7px 14px; border-radius: 6px; }
    .masthead { background: #ffffff; border-bottom: 1px solid #e5e7eb; padding: 36px 24px; }
    .masthead-inner { max-width: 1040px; margin: 0 auto; }
    .masthead h1 { margin: 0 0 8px; font-size: 28px; font-weight: 700; letter-spacing: -0.02em; }
    .masthead p { margin: 0; color: #4b5563; font-size: 15px; max-width: 620px; }
    .main { max-width: 1040px; margin: 28px auto; padding: 0 24px; }
    .toolbar { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
    .search { flex: 1; min-width: 220px; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; background: #ffffff; }
    .tab { background: #ffffff; color: #374151; border: 1px solid #d1d5db; padding: 8px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; }
    .tab.active { background: #1e3a5f; color: #ffffff; border-color: #1e3a5f; }
    .feed { display: flex; flex-direction: column; gap: 12px; }
    .article { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; }
    .meta { font-size: 12px; color: #6b7280; margin-bottom: 6px; display: flex; gap: 10px; align-items: center; }
    .cat { color: #1e3a5f; font-weight: 600; }
    .article h2 { margin: 0 0 6px; font-size: 17px; font-weight: 700; }
    .article p { margin: 0; font-size: 14px; color: #4b5563; }
    .attachment { margin-top: 12px; max-height: 220px; border-radius: 6px; border: 1px solid #e5e7eb; }
    .footer { max-width: 1040px; margin: 40px auto 0; padding: 20px 24px 36px; border-top: 1px solid #e5e7eb; font-size: 13px; color: #6b7280; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
  </style>
</head>
<body>
  <header class="header">
    <div class="header-inner">
      <a class="brand" href="/"><?= APP_NAME ?></a>
      <nav class="nav">
        <a href="/">Pengumuman</a>
        <?php if (is_logged_in()): ?>
          <span style="font-size:13px;color:#4b5563;"><?= h($_SESSION['full_name']) ?></span>
          <a class="nav-btn" href="dashboard.php">Panel Redaksi</a>
        <?php else: ?>
          <a class="nav-btn" href="login.php">Masuk Staf</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <section class="masthead">
    <div class="masthead-inner">
      <h1>Pengumuman Akademik &amp; Kemahasiswaan</h1>
      <p>Informasi resmi jadwal perkuliahan, asesmen praktikum, dan kegiatan program studi D3 Rekayasa Perangkat Lunak Aplikasi.</p>
    </div>
  </section>

  <main class="main">
    <div class="toolbar">
      <input id="searchInput" class="search" type="text" placeholder="Cari pengumuman..." />
      <button class="tab active" data-cat="Semua">Semua</button>
      <button class="tab" data-cat="Akademik">Akademik</button>
      <button class="tab" data-cat="Kemahasiswaan">Kemahasiswaan</button>
      <button class="tab" data-cat="Event">Event</button>
    </div>
    <div id="feed" class="feed"></div>
  </main>

  <footer class="footer">
    <span><?= APP_NAME ?> — Tim 2 KPL</span>
    <span>Fakultas Ilmu Terapan</span>
  </footer>

  <script>
    let activeCategory = 'Semua';
    async function loadPosts() {
      const q = document.getElementById('searchInput').value;
      const params = new URLSearchParams({ category: activeCategory, q });
      const res = await fetch('api_posts.php?' + params.toString());
      const data = await res.json();
      const feed = document.getElementById('feed');
      if (!data.posts.length) {
        feed.innerHTML = '<div class="article"><p>Belum ada pengumuman.</p></div>';
        return;
      }
      feed.innerHTML = data.posts.map(p => `
        <article class="article">
          <div class="meta"><span class="cat">${p.category}</span><span>${p.created_at}</span><span>${p.author}</span></div>
          <h2>${p.title}</h2><p>${p.summary}</p>
          ${p.attachment_url ? `<img class="attachment" src="${p.attachment_url}" alt="Lampiran" />` : ''}
        </article>`).join('');
    }
    document.querySelectorAll('.tab').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.tab').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        activeCategory = btn.dataset.cat;
        loadPosts();
      });
    });
    document.getElementById('searchInput').addEventListener('input', loadPosts);
    loadPosts();
  </script>
</body>
</html>
