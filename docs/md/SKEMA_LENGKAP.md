# 🎯 SKEMA LENGKAP — Red Team 2 vs Blue Team 2

> **KPL Asesmen 3 — Kelompok Tim 2**
> **Tema:** Unrestricted File Upload → Web Shell → Defacing → Data Breach
>
> ✅ Semua kontrol keamanan sudah dipasang. Semua tool sudah di-test. Semua panduan sudah lengkap.

---

## 📁 STRUKTUR PROYEK

```
asesmen3-kpl-tim2/
│
├── README.md                        ← Landing page proyek
├── requirements.txt                 ← Python deps (requests)
├── .gitignore
│
├── docs/
│   ├── Skema_Proyek_KPL_Asesmen3_Tim2.pdf
│   └── Modul_Teknis_KPL_Tim2.pdf
│
├── 🔵 blue-team/
│   ├── PANDUAN_BLUE_TEAM.md         ← Panduan lengkap Blue Team
│   │
│   ├── v1-vulnerable/               ← Target RENTAN
│   │   ├── index.php, login.php, upload.php, dashboard.php
│   │   ├── api_posts.php, config.php, logout.php
│   │   ├── portal.db, index.default.php
│   │   └── uploads/
│   │
│   ├── v2-hardened/                 ← Target AMAN + SOC
│   │   ├── index.php, login.php, upload.php, dashboard.php
│   │   ├── api_posts.php, config.php, soc.php
│   │   ├── logout.php, portal.db
│   │   ├── safe_uploads/, security.log
│   │   └── (SOC Dashboard tersembunyi di /soc.php)
│   │
│   ├── run_v1.sh                    ← Jalankan v1 (rentan)
│   ├── run_v2.sh                    ← Jalankan v2 (aman)
│   └── reset_v1.sh                  ← Reset v1 setelah deface
│
└── 🔴 red-team/
    ├── PANDUAN_RED_TEAM.md          ← Panduan lengkap Red Team
    ├── BURPSUITE_GUIDE.md           ← Panduan Burp Suite (Adit)
    ├── POC_REPORT.md                ← Laporan celah keamanan
    │
    ├── 🛠️ Tools:
    ├── sqli_login.py                ← Tool #1: SQLi Bypass (Kelvin)
    ├── upload_webshell.py           ← Tool #2: Upload Webshell (Arsa)
    ├── deface.py                    ← Tool #3: Deface (Ali)
    ├── db_exfil.py                  ← Tool #4: Data Exfiltration (Lutfi)
    ├── test_normal_upload.py        ← Tool #5: Re-test v2 (Andi)
    │
    ├── 🐚 Payload:
    ├── shell.php                    ← Custom shell (⭐ DEFAULT)
    ├── c99.php                      ← C99 full shell
    ├── webshell.php                 ← Mini shell
    │
    └── 🎨 Deface:
        └── deface_page.html         ← EPIC deface (Ali)
```

---

## 👥 PERAN LENGKAP

### 🔵 BLUE TEAM 2 (6 orang)

| No | Nama | Peran | Tanggung Jawab |
|:--:|------|-------|----------------|
| 1 | **Zevldo** | Lead App Developer | Struktur aplikasi, halaman utama, kerapian repo |
| 2 | **Fasya** | Backend Dev (v1) | Login & upload yang sengaja RENTAN |
| 3 | **Moses** | Security Engineer (v2) | Menambal 11 celah keamanan |
| 4 | **Alma** | SOC / Monitoring | Logging, alert, integrity check |
| 5 | **Alya** | Host & Tunneling | Jalankan server, cloudflared |
| 6 | **Lala** | Docs & Video | README.md, rekam layar, penjelasan v1 vs v2 |

### 🔴 RED TEAM 2 (6 orang)

| No | Nama | Peran | Aksi Serangan | Tools |
|:--:|------|-------|---------------|-------|
| 1 | **Adit** | Recon Specialist | Petakan target, inspeksi form, identifikasi celah | Burp Suite |
| 2 | **Kelvin** | Exploit & Bypass | SQLi bypass → dapetin session admin | `sqli_login.py` |
| 3 | **Arsa** | Toolsmith & Deployer | Bangun tools + upload webshell ke server | `upload_webshell.py` |
| 4 | **Ali** | Defacing Specialist | Buka webshell → upload deface → overwrite index.php | Browser manual |
| 5 | **Lutfi** | Post-Exploitation | Curi database → bongkar kredensial | `db_exfil.py` |
| 6 | **Andi** | Re-Test & Verify | Uji v2 — buktikan semua gagal & tercatat | `test_normal_upload.py` |

---

## 🔴 ALUR SERANGAN RED TEAM

```
┌───────────────────────────────────────────────────────────────┐
│                                                               │
│  ① ADIT — RECON (Burp Suite)                                  │
│      → Proxy browser ke Burp (127.0.0.1:8080)                │
│      → Intercept traffic → mapping endpoint                   │
│      → Identifikasi: upload.php cuma cek Content-Type         │
│                                                               │
│  ② KELVIN — SQLi BYPASS                                       │
│      → Intercept POST /login.php di Burp                     │
│      → Ubah: username=admin' --                              │
│      → Forward → 302 Redirect ke dashboard                   │
│      → Hasil: Session admin didapat                          │
│      ATAU: python3 sqli_login.py http://127.0.0.1:8000       │
│      → cookie.txt                                             │
│                                                               │
│  ③ ARSA — UPLOAD WEBSHELL                                     │
│      → Intercept POST /upload.php di Burp                    │
│      → Spoof Content-Type: application/x-php → image/jpeg    │
│      → Forward → shell.php terupload                         │
│      ATAU: python3 upload_webshell.py http://127.0.0.1:8000  │
│      → webshell_url.txt                                       │
│                                                               │
│  ④ ALI — DEFACE 🔥💀                                          │
│      → Buka /uploads/shell.php                               │
│      → Panel "💀 DEFACE" (merah)                              │
│      → Pilih deface_page.html → target ../index.php          │
│      → Klik "OVERWRITE SEKARANG"                              │
│      → Buka homepage → "HACKED BY RED TEAM 2"               │
│                                                               │
│  ⑤ LUTFI — DATA EXFILTRATION 🗄️                              │
│      → python3 db_exfil.py http://127.0.0.1:8000             │
│      → Download portal.db → bongkar kredensial               │
│      → Hasil: stolen_portal.db + stolen_credentials.txt       │
│                                                               │
│  ⑥ ANDI — RE-TEST v2                                         │
│      → Alya switch ke v2: ./run_v2.sh                        │
│      → python3 test_normal_upload.py (PNG harus BERHASIL)    │
│      → Semua serangan lain ke v2 → DITOLAK + TERCATAT        │
│                                                               │
└───────────────────────────────────────────────────────────────┘
```

---

## 🛡️ 11 KONTROL KEAMANAN v2 (Moses)

| # | Kontrol | v1 (RENTAN) | v2 (AMAN) | Tipe
|:--:|---------|-------------|-----------|------|
| 1 | Query Login | String interpolation | Parameterized query | SQLi |
| 2 | SQLi Detection | Tidak ada | Regex + logging | SQLi |
| 3 | Validasi Upload | Content-Type (client) | Whitelist ekstensi | Upload |
| 4 | Magic Bytes | Tidak ada | Cek PNG/JPEG header | Upload |
| 5 | Path Traversal | Nama asli spoofable | `basename()` | Upload |
| 6 | Overwrite File | Nama asli tidak berubah | UUID random rename | Upload |
| 7 | Password Hash | PLAINTEXT ❌ | `password_hash(bcrypt)` | Auth |
| 8 | CSRF Token | Tidak ada | Generated per-session | Auth |
| 9 | Rate Limiting | Tidak ada | 5x gagal → lock 15 menit | Auth |
| 10 | Session Cookie | Default | HttpOnly + SameSite + Strict | Session |
| 11 | Security Headers | Tidak ada | CSP + X-Frame + NoSniff | Header |

### Layering Pertahanan (Defense in Depth):
```
Layer 1: Network     → Security Headers (CSP, X-Frame-Options)
Layer 2: Session     → Cookie hardening + CSRF token
Layer 3: Auth        → Parameterized query + bcrypt + rate limit
Layer 4: Upload      → Whitelist + magic bytes + basename + UUID
Layer 5: Monitoring  → SOC dashboard + security.log + Discord webhook
Layer 6: Integrity   → SHA-256 file hash + integrity violation alert
```

---

## 📊 SOC MONITORING (Alma)

### Dashboard
```
██╗    ██╗ █████╗ ██████╗ ███╗   ██╗██╗███╗   ██╗ ██████╗
██║    ██║██╔══██╗██╔══██╗████╗  ██║██║████╗  ██║██╔════╝
██║ █╗ ██║███████║██████╔╝██╔██╗ ██║██║██╔██╗ ██║██║  ███╗
██║███╗██║██╔══██║██╔══██╗██║╚██╗██║██║██║╚██╗██║██║   ██║
╚███╔███╔╝██║  ██║██║  ██║██║ ╚████║██║██║ ╚████║╚██████╔╝
 ╚══╝╚══╝ ╚═╝  ╚═╝╚═╝  ╚═╝╚═╝  ╚═══╝╚═╝╚═╝  ╚═══╝ ╚═════╝

SOC Monitor — Portal Informasi Akademik v2-hardened
══════════════════════════════════════════════════
  Host: Linux ...
  PID:  12345
  Time: 2026-12-25 15:00:00
══════════════════════════════════════════════════

▶ Total Alerts       : 3
▶ SQLi Attempts      : 1
▶ Blocked Uploads    : 1
▶ Failed Logins      : 1
▶ Rate Limits        : 0
▶ Integrity Violation: 0

▶ index.php Integrity: [✔] INTACT
▶ Baseline SHA-256   : a0d4793a80aa17f9...

──────────────────────────────────────────────────
[2026-12-25 15:31:05] ALERT=SQLI_ATTEMPT IP=127.0.0.1 DETAIL=username=admin' --
[2026-12-25 15:31:05] ALERT=LOGIN_FAILED IP=127.0.0.1 DETAIL=username=admin' --
[2026-12-25 15:31:11] ALERT=BLOCKED_UPLOAD IP=127.0.0.1 DETAIL=bad_extension:shell.php
──────────────────────────────────────────────────
[auto-refresh 3s]
```

### Akses SOC Monitor
```
http://127.0.0.1:8000/soc.php
```

---

## 🎬 RUNDOWN VIDEO (8-12 Menit)

| Scene | Durasi | Konten | Pemain |
|-------|--------|--------|--------|
| **1. Intro** | 1 min | Perkenalan Tim 2, tema serangan, skema localhost + tunnel | Semua |
| **2. Kondisi Awal** | 1 min | Alya tampilkan v1 normal + nyalakan cloudflared | Alya, Lala |
| **3. Red Team Attack** | 3-4 min | Adit recon → Kelvin bypass → Arsa upload → **Ali DEFACE** → Lutfi curi data | Red Team |
| **4. Blue Team Hardening** | 3 min | Lala jelaskan v1 vs v2, Moses tunjukkan 11 kontrol, Alma demo SOC | Blue Team |
| **5. Final Battle** | 2 min | Split screen: Andi serang v2 (gagal) + Alma tampilkan alert SOC | Andi, Alma |
| **6. Outro** | 30 sec | Kesimpulan, penutup | Semua |

---

## 🚀 CARA MENJALANKAN

### Setup Blue Team (Alya)
```bash
# Terminal 1 — v1 (rentan, target serangan)
cd blue-team && ./run_v1.sh     # http://127.0.0.1:8000

# Terminal 2 — Tunnel publik (opsional)
cloudflared tunnel --url http://localhost:8000

# Reset setelah demo
cd blue-team && ./reset_v1.sh

# Switch ke v2 (untuk re-test)
cd blue-team && ./run_v2.sh     # http://127.0.0.1:8000
# SOC Monitor: ./soc_monitor.sh (terminal LIVE)
```

### Attack Red Team (Step-by-step)
```bash
cd red-team

# Adit: Burp Suite → manual recon
# Kelvin: bypass login
python3 sqli_login.py http://127.0.0.1:8000

# Arsa: upload webshell
python3 upload_webshell.py http://127.0.0.1:8000

# Ali: buka browser → /uploads/shell.php → upload deface → overwrite index.php

# Lutfi: curi database
python3 db_exfil.py http://127.0.0.1:8000

# Andi: re-test v2
python3 test_normal_upload.py http://127.0.0.1:8000
```

### Attack Red Team (Manual — Burp Suite)
```
1. Setup Burp proxy browser ke 127.0.0.1:8080
2. Intercept POST /login.php → ubah username=admin' --
3. Forward → masuk dashboard
4. Intercept POST /upload.php → spoof Content-Type jadi image/jpeg
5. Forward → webshell terupload
6. Browser → /uploads/shell.php → deface panel → upload deface_page.html
```

---

## ✅ CHECKLIST PENGUMPULAN AKHIR

- [x] Repository: struktur `blue-team/` + `red-team/` rapi
- [x] v1-vulnerable: target PHP rentan
- [x] v2-hardened: 11 kontrol keamanan + SOC + bcrypt + CSRF + rate limiter
- [x] SOC Dashboard: terminal-style, real-time, tersembunyi
- [x] Red Team Tools: 5 Python script (1 per pemain)
- [x] Web Shell: `shell.php` (custom, dark theme, upload+overwrite)
- [x] Deface Page: EPIC — matrix rain + glitch + skull ASCII
- [x] Panduan Blue Team: peran, penjelasan kontrol, cara run, rundown
- [x] Panduan Red Team: manual Burp Suite + tools otomatis
- [x] Panduan Burp Suite: setup proxy → intercept → spoof → forward
- [x] PoC Report: kerentanan, langkah reproduksi, dampak, re-test
- [ ] Video YouTube (upload & link di README)
