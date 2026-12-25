# 🔵 PANDUAN LENGKAP BLUE TEAM 2 — Defender & Builder

> **Tema:** Pertahanan terhadap Unrestricted File Upload → Web Shell → Defacing
> **Target:** `blue-team/v1-vulnerable` (rentan) vs `blue-team/v2-hardened` (aman)
> **Tujuan:** Membangun aplikasi rentan (v1), menambalnya (v2), memantau serangan (SOC), dan membuktikan pertahanan berhasil.

---

## 👥 Peran & Tanggung Jawab

| # | Nama | Peran | Tanggung Jawab |
|---|------|-------|----------------|
| 1 | **Zevldo** | Lead App Developer | Merancang struktur aplikasi (v1 & v2), halaman utama (index), jaga kerapian repo |
| 2 | **Fasya** | Backend Dev (v1) | Bangun backend login & upload yang **sengaja rentan** |
| 3 | **Moses** | Security Engineer (v2) | Menambal semua celah: parameterized query, whitelist, magic bytes, UUID |
| 4 | **Alma** | SOC / Monitoring | Logging serangan, Discord webhook, file integrity check, dashboard `/soc` |
| 5 | **Alya** | Host & Tunneling | Jalankan server, nyalakan cloudflared, switch v1 → v2 |
| 6 | **Lala** | Docs & Video | README, perbandingan v1 vs v2, rekam layar Blue Team |

---

## 🏗️ Arsitektur Aplikasi

```
blue-team/
├── v1-vulnerable/        # Target RENTAN (dibuat sengaja ada celah)
│   ├── index.php         # Halaman utama
│   ├── login.php         # Login — SQL Injection
│   ├── upload.php        # Upload — File Upload vuln
│   ├── dashboard.php     # Panel admin
│   ├── api_posts.php     # JSON API
│   ├── config.php        # Config + database
│   └── uploads/          # Folder upload (PHP executable!)
│
├── v2-hardened/          # Target AMAN + SOC
│   ├── index.php         # Halaman utama + integrity check
│   ├── login.php         # Login — parameterized query
│   ├── upload.php        # Upload — whitelist + magic bytes + UUID
│   ├── dashboard.php     # Panel admin
│   ├── api_posts.php     # JSON API
│   ├── soc.php           # SOC Dashboard (monitoring!)
│   ├── config.php        # Config + logging + Discord webhook
│   ├── safe_uploads/     # Upload aman (UUID rename)
│   └── security.log      # Log serangan
│
├── run_v1.sh             # Jalankan v1 (rentan)
├── run_v2.sh             # Jalankan v2 (aman)
└── reset_v1.sh           # Reset v1 setelah deface
```

---

## 📋 Cara Menjalankan

### v1-vulnerable (rentan)
```bash
cd blue-team
./run_v1.sh              # http://127.0.0.1:8000
```

### v2-hardened (aman)
```bash
cd blue-team
./run_v2.sh              # http://127.0.0.1:8000

# di terminal TERPISAH (Alma/SOC lead):
./soc_monitor.sh         # Live monitoring terminal!
```

### Reset v1 setelah demo (Alya)
```bash
cd blue-team
./reset_v1.sh            # Kembalikan index.php + bersihkan uploads/
```

---

## 🛡️ 5 KONTROL KEAMANAN v2 (Penjelasan Detail)

Ini inti pertahanan Blue Team. Moses menambal celah dari v1 satu per satu.

---

### Kontrol #1 — Parameterized Query (Cegah SQL Injection)

**❌ v1 (RENTAN)** — string interpolation:
```php
// login.php (v1)
$query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
$user = $db->query($query)->fetch();
```
> Payload `admin' --` bisa nutup string SQL & bypass password.

**✅ v2 (AMAN)** — prepared statement:
```php
// login.php (v2)
$stmt = $db->prepare(
    "SELECT id, username, role, full_name FROM users
     WHERE username = :username AND password = :password"
);
$stmt->execute(['username' => $username, 'password' => $password]);
$user = $stmt->fetch();
```
> Input dipisah dari query — SQL injection mustahil.

**Bonus:** v2 juga deteksi pola SQLi sebelum query:
```php
if (preg_match(SQLI_PATTERN, $username) || preg_match(SQLI_PATTERN, $password)) {
    log_security_event('SQLI_ATTEMPT', "username={$username}");
}
```

---

### Kontrol #2 — Whitelist Ekstensi (Cegah Upload PHP)

**❌ v1** — cuma cek Content-Type dari client (bisa spoof):
```php
if ($f['type'] !== 'image/jpeg' && $f['type'] !== 'image/png') {
    // tolak — TAPI Content-Type bisa diubah attacker!
}
```

**✅ v2** — validasi ekstensi di server:
```php
$ext = strtolower(pathinfo($cleanName, PATHINFO_EXTENSION));
if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
    log_security_event('BLOCKED_UPLOAD', "bad_extension:{$origName}");
    http_response_code(403);
    exit;
}
```

---

### Kontrol #3 — Magic Bytes Validation (Cegah File Palsu)

**❌ v1** — gak cek isi file, cuma header HTTP.

**✅ v2** — baca isi beneran:
```php
function is_valid_image_magic_bytes($filepath): bool {
    $header = file_get_contents($filepath, false, null, 0, 8);
    // PNG: \x89 P N G \r\n\x1a\n
    // JPEG: \xff\xd8\xff
    return str_starts_with($header, "\x89PNG\r\n\x1a\n")
        || str_starts_with($header, "\xff\xd8\xff");
}
```
> Walau file di-rename `.jpg`, kalau isinya PHP → tetap ditolak.

---

### Kontrol #4 — UUID Rename + basename (Cegah Path Traversal)

**❌ v1** — pakai nama asli → `../index.php` bisa overwrite:
```php
$target = UPLOAD_DIR . '/' . $f['name'];   // "..\\..\\index.php" lolos!
```

**✅ v2** — sanitasi + rename acak:
```php
$cleanName = basename($origName);           // buang path traversal
$safeName  = bin2hex(random_bytes(16)) . '.' . $ext;  // UUID acak
move_uploaded_file($tmpPath, UPLOAD_DIR . '/' . $safeName);
```
> File jadi `92bb6539f1a4d2e7...png` — attacker gak bisa tebak/overwrite.

---

### Kontrol #5 — Logging & Alerting (SOC Monitoring)

Setiap serangan dicatat oleh Alma:
```php
function log_security_event($event_type, $detail): void {
    $msg = "[{$ts}] ALERT={$event_type} IP={$ip} DETAIL={$detail}";
    file_put_contents('security.log', $msg, FILE_APPEND);   // log file
    if (DISCORD_WEBHOOK) {
        // kirim ke Discord real-time
    }
}
```

**File integrity check** (SHA-256):
```php
define('INDEX_BASELINE_HASH', hash_file('sha256', 'index.php'));
// Setiap index.php diakses, cek hash-nya
if (get_file_hash(INDEX_PATH) !== INDEX_BASELINE_HASH) {
    log_security_event('INTEGRITY_VIOLATION', 'index.php modified!');
}
```

---

## 📊 SOC Live Terminal (`soc_monitor.sh`)

**SOC Lead** jalankan di terminal terpisah:
```bash
cd blue-team
./soc_monitor.sh
```
Setiap serangan Red Team → langsung muncul di terminal ini **WARNING** dengan warna (merah = alert, kuning = warning).

Security log juga tersedia di web: `http://127.0.0.1:8000/soc.php`

```
┌─────────────────────────────────────────┐
│  Statistik serangan:                    │
│  • Total Alerts                         │
│  • SQLi Attempts                        │
│  • Blocked Uploads                      │
│  • Failed Logins                        │
│  • Integrity Violations                 │
├─────────────────────────────────────────┤
│  File Integrity: ✅ INTACT / 🚨 MODIFIED│
├─────────────────────────────────────────┤
│  Security Log (100 terakhir):           │
│  [timestamp] ALERT=SQLI_ATTEMPT ...     │
│  [timestamp] ALERT=BLOCKED_UPLOAD ...   │
└─────────────────────────────────────────┘
```

Auto-refresh setiap 5 detik.

---

## 🔔 Setup Discord Webhook (Alma)

1. Discord → Server → Channel → **Edit** → **Integrations** → **Webhooks**
2. Klik **New Webhook** → copy URL
3. Set sebelum run:
```bash
export DISCORD_WEBHOOK_URL="https://discord.com/api/webhooks/..."
cd blue-team
./run_v2.sh
```

---

## 📈 Perbandingan Serangan: v1 vs v2

| Serangan Red Team | v1 (RENTAN) | v2 (AMAN) |
|-------------------|:-----------:|:---------:|
| SQLi Login Bypass | ✅ Berhasil (302) | ❌ Ditolak (200) + log |
| Upload Web Shell | ✅ Berhasil (200) | ❌ Ditolak (403) |
| Upload PNG valid | ✅ Berhasil | ✅ Berhasil (UUID) |
| Deface index.php | ✅ Berhasil | ❌ Ditolak |
| Data Exfiltration | ✅ Berhasil | ❌ Terblokir |
| Deteksi serangan | ❌ Tidak ada | ✅ Tercatat SOC |

---

## 🔬 Celah yang MASIH BISA DIPERBAIKI (Battle Plan)

Kalau mau nilai maksimal, Blue Team bisa nambah:

| Prioritas | Perbaikan | Cara |
|-----------|-----------|------|
| 🔴 KRITIS | Password hash | `password_hash($pw, PASSWORD_BCRYPT)` |
| 🟠 TINGGI | CSRF token | Generate token per session, cek di form |
| 🟠 TINGGI | Rate limiting | Lockout setelah 5x gagal login |
| 🟡 MENENGAH | Cookie hardening | `session_set_cookie_params(httponly, samesite, secure)` |
| 🟡 MENENGAH | Security headers | CSP, X-Frame-Options, X-Content-Type-Options |
| 🔵 RENDAH | File permission | `chmod 444 index.php` |

---

## 🎬 Alur Demo Blue Team (Rundown Video)

### Scene: Blue Team Hardening (3 menit)
1. **Lala** — jelasin struktur kode v1 vs v2
2. **Moses** — tunjukin SQLi fix (string interpolation → parameterized query)
3. **Moses** — tunjukin upload fix (whitelist + magic bytes + UUID)
4. **Alma** — demo SOC dashboard + log serangan masuk
5. **Zevldo** — rapikan repo & presentasi struktur

### Scene: Final Battle (2 menit)
- Split screen: Andi (Red) kirim serangan → Alma (Blue) tampilin alert di SOC

---

## ✅ Checklist Blue Team

- [x] v1-vulnerable jalan (rentan, buat demo serangan)
- [x] v2-hardened jalan (aman + SOC)
- [x] 5 kontrol keamanan terpasang
- [x] SOC dashboard monitoring real-time
- [x] Discord webhook alert
- [x] File integrity check (SHA-256)
- [x] Logging serangan ke `security.log`
- [ ] (Opsional) Tambah password hash + CSRF + rate limiting