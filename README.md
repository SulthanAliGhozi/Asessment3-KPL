██████╗ ███████╗██████╗     ████████╗███████╗ █████╗ ███╗   ███╗    ██████╗ 
██╔══██╗██╔════╝██╔══██╗    ╚══██╔══╝██╔════╝██╔══██╗████╗ ████║    ╚════██╗
██████╔╝█████╗  ██║  ██║       ██║   █████╗  ███████║██╔████╔██║     █████╔╝
██╔══██╗██╔══╝  ██║  ██║       ██║   ██╔══╝  ██╔══██║██║╚██╔╝██║    ██╔═══╝ 
██║  ██║███████╗██████╔╝       ██║   ███████╗██║  ██║██║ ╚═╝ ██║    ███████╗
╚═╝  ╚═╝╚══════╝╚═════╝        ╚═╝   ╚══════╝╚═╝  ╚═╝╚═╝     ╚═╝    ╚══════╝
                                                                            
██████╗ ██╗   ██╗██████╗ ████████╗███████╗ █████╗ ███╗   ███╗    ██████╗ 
██╔══██╗██║   ██║██╔══██╗╚══██╔══╝██╔════╝██╔══██╗████╗ ████║    ╚════██╗
██████╔╝██║   ██║██████╔╝   ██║   █████╗  ███████║██╔████╔██║     █████╔╝
██╔══██╗██║   ██║██╔══██╗   ██║   ██╔══╝  ██╔══██║██║╚██╔╝██║    ██╔═══╝ 
██████╔╝╚██████╔╝██║  ██║   ██║   ███████╗██║  ██║██║ ╚═╝ ██║    ███████╗
╚═════╝  ╚═════╝ ╚═╝  ╚═╝   ╚═╝   ╚══════╝╚═╝  ╚═╝╚═╝     ╚═╝    ╚══════╝

╔══════════════════════════════════════════════════════════════════╗
║   KONFIGURASI & MANAJEMEN PERANGKAT LUNAK — ASESMEN 3         ║
║   Kelompok Tim 2 | D3IF-49-02                                 ║
║   Tema: Unrestricted File Upload → Web Shell → Defacing       ║
╚══════════════════════════════════════════════════════════════════╝
```

# 🔴🔵 KPL Asesmen 3 — Red Team 2 vs Blue Team 2

Proyek simulasi serangan & pertahanan aplikasi web — **Portal Informasi Akademik** — yang dibangun dengan **PHP + SQLite**. Target `v1-vulnerable` sengaja dibuat memiliki celah validasi upload, sedangkan `v2-hardened` dilindungi 11 kontrol keamanan berlapis + SOC monitoring real-time.

| | Blue Team | Red Team |
|---|:---:|:---:|
| **Misi** | Membangun & mempertahankan | Menyerang & mengeksploitasi |
| **Senjata** | 11 kontrol keamanan + SOC | 5 tools Python + Burp Suite + webshell |
| **Target** | v2-hardened (aman) | v1-vulnerable (rentan) |

---

## 📁 Struktur Repository

```
asesmen3-kpl-tim2/
│
├── README.md                         ← Kamu di sini
├── requirements.txt
├── .gitignore
│
├── docs/
│   ├── pdf/                          ← Dokumentasi PDF
│   │   ├── DOKUMENTASI_LENGKAP_...pdf   (380K — gabungan semua)
│   │   ├── BURPSUITE_GUIDE_...pdf       (144K — panduan Burp Suite)
│   │   ├── Skema_Proyek_...pdf           (asli)
│   │   └── Modul_Teknis_...pdf          (asli)
│   │
│   └── md/                           ← Dokumentasi Markdown
│       ├── README.md
│       ├── SKEMA_LENGKAP.md
│       ├── PANDUAN_BLUE_TEAM.md
│       ├── PANDUAN_RED_TEAM.md
│       ├── BURPSUITE_GUIDE.md
│       └── POC_REPORT.md
│
├── 🔵 blue-team/
│   ├── v1-vulnerable/                ← Target RENTAN (PHP + SQLite)
│   ├── v2-hardened/                  ← Target AMAN + SOC (11 kontrol)
│   ├── run_v1.sh                     ← Jalankan target rentan
│   ├── run_v2.sh                     ← Jalankan target aman
│   ├── reset_v1.sh                   ← Reset setelah deface
│   └── soc_monitor.sh                ← SOC Live Terminal
│
└── 🔴 red-team/
    ├── shell.php                     ← Web shell custom (DEFAULT)
    ├── c99.php                       ← C99 full shell
    ├── webshell.php                  ← Mini shell
    ├── deface_page.html              ← Halaman deface EPIC
    ├── sqli_login.py                 ← Tool #1: SQLi Bypass
    ├── upload_webshell.py            ← Tool #2: Upload Webshell
    ├── deface.py                     ← Tool #3: Deface Executor
    ├── db_exfil.py                   ← Tool #4: Data Exfiltration
    └── test_normal_upload.py         ← Tool #5: Verifikasi v2
```

---

## 👥 Pembagian Peran & Jobdesk

### 🔵 TIM BLUE 2 — Defender & Builder (6 orang)

| # | Peran | Jobdesk |
|:--:|-------|---------|
| 1 | **Lead App Developer** | Merancang struktur aplikasi (`v1` & `v2`), membangun halaman utama, menjaga kerapian repository |
| 2 | **Backend Dev (v1)** | Membangun backend `login.php` & `upload.php` pada `v1` yang **sengaja dibuat rentan** |
| 3 | **Security Engineer (v2)** | Menambal 11 celah di `v2`: parameterized query, bcrypt, whitelist, magic bytes, UUID, CSRF, rate limiting, security headers |
| 4 | **SOC / Monitoring Lead** | Menjalankan `soc_monitor.sh` — real-time logging, Discord Webhook alert, SHA-256 integrity check |
| 5 | **Host & Tunneling Operator** | Menjalankan server (`run_v1.sh` / `run_v2.sh`), menyalakan Cloudflare Tunnel, switch v1 → v2 |
| 6 | **Docs & Video Coordinator** | Menyusun README, perbandingan kode v1 vs v2, merekam layar sisi Blue Team |

### 🔴 TIM RED 2 — Attacker (6 orang)

| # | Peran | Jobdesk | Tools |
|:--:|-------|---------|-------|
| 1 | **Team Lead & Defacing Specialist** | Mengoordinasikan serangan, mendesain deface page, **mengeksekusi penimpaan index.php** | Browser manual via web shell |
| 2 | **Reconnaissance Specialist** | Memetakan endpoint, inspeksi form via DevTools & **Burp Suite**, identifikasi celah validasi | Burp Suite Community |
| 3 | **Exploit & Bypass Specialist** | **SQL Injection** bypass → dapatkan session admin | `sqli_login.py` |
| 4 | **PoC Developer & Deployer** | Membangun tools + **upload web shell** dengan Content-Type spoofing | `upload_webshell.py` |
| 5 | **Re-Test & Verification** | Menguji ulang `v2-hardened` — **upload PNG valid harus BERHASIL**, semua serangan harus ditolak | `test_normal_upload.py` |
| 6 | **Post-Exploitation & Docs** | **Curi database** via web shell → bongkar kredensial + susun laporan | `db_exfil.py` |

---

## 🔴 Alur Serangan Red Team

```
┌───────────────────────────────────────────────────────────────┐
│                                                               │
│  ① RECON — Burp Suite                                         │
│     → Proxy browser → Intercept traffic → Mapping endpoint   │
│     → Identifikasi: upload.php cuma cek Content-Type         │
│                                                               │
│  ② SQLi BYPASS                                                │
│     POST /login.php → username=admin' --                     │
│     → Session admin didapat → cookie.txt                      │
│                                                               │
│  ③ UPLOAD WEBSHELL                                            │
│     POST /upload.php → shell.php (Content-Type: image/jpeg)  │
│     → Web shell live di /uploads/shell.php                   │
│                                                               │
│  ④ DEFACE 🔥💀                                                │
│     Buka /uploads/shell.php → panel deface                   │
│     → Upload deface_page.html → overwrite ../index.php       │
│     → Buka homepage → "HACKED BY RED TEAM 2"                 │
│                                                               │
│  ⑤ DATA EXFILTRATION 🗄️                                      │
│     Download portal.db via web shell                          │
│     → Bongkar username & password (PLAINTEXT!)               │
│                                                               │
│  ⑥ RE-TEST v2                                                 │
│     Semua serangan ke v2 → DITOLAK + TERCATAT SOC            │
│     Upload PNG valid → HARUS BERHASIL (UUID rename)          │
│                                                               │
└───────────────────────────────────────────────────────────────┘
```

---

## 🛡️ 11 Kontrol Keamanan v2

| # | Kontrol | v1 (RENTAN) | v2 (AMAN) |
|:--:|---------|-------------|-----------|
| 1 | Query Login | String interpolation | Parameterized query |
| 2 | SQLi Detection | Tidak ada | Regex + logging |
| 3 | Validasi Upload | Content-Type client | Whitelist ekstensi |
| 4 | Magic Bytes | Tidak ada | Cek PNG/JPEG header |
| 5 | Path Traversal | Nama asli | `basename()` |
| 6 | File Overwrite | Nama tidak berubah | UUID random rename |
| 7 | Password Hash | **PLAINTEXT** ❌ | `password_hash(bcrypt)` ✅ |
| 8 | CSRF Token | Tidak ada | Generated per-session |
| 9 | Rate Limiting | Tidak ada | 5x gagal → lock 15 menit |
| 10 | Session Cookie | Default | HttpOnly + SameSite |
| 11 | Security Headers | Tidak ada | CSP + X-Frame + NoSniff |

---

## 🚀 Cara Menjalankan

### Blue Team (Defense)
```bash
# Terminal 1 — Host Server
cd blue-team && ./run_v2.sh        # http://0.0.0.0:8000

# Terminal 2 — SOC Live Monitor
cd blue-team && ./soc_monitor.sh   # real-time alert!
```

### Red Team (Attack — step by step)
```bash
cd red-team

# 1. SQLi Bypass
python3 sqli_login.py http://127.0.0.1:8000

# 2. Upload Web Shell  
python3 upload_webshell.py http://127.0.0.1:8000

# 3. Deface (buka browser → /uploads/shell.php → upload deface_page.html)
#    atau: python3 deface.py http://127.0.0.1:8000

# 4. Data Exfiltration
python3 db_exfil.py http://127.0.0.1:8000

# 5. Re-test v2
python3 test_normal_upload.py http://127.0.0.1:8000
```

### Tunneling Publik
```bash
cloudflared tunnel --url http://localhost:8000
```

---

## 📊 Hasil Simulasi

| Serangan | v1-vulnerable | v2-hardened |
|----------|:---:|:---:|
| SQLi Login Bypass | ✅ Tembus (302) | ❌ Diblok (200) |
| Upload Web Shell | ✅ Tembus (200) | ❌ Diblok (403) |
| Upload PNG Valid | ✅ Bisa | ✅ Bisa (UUID rename) |
| Deface index.php | ✅ Berhasil | ❌ Mustahil |
| Data Exfiltration | ✅ Database dicuri | ❌ Mustahil |
| SOC Detection | ❌ Tidak ada | ✅ 3 alert real-time |

---

## 📋 Checklist Pengumpulan

- [x] Repository terstruktur: `blue-team/` + `red-team/` + `docs/`
- [x] v1-vulnerable: target PHP rentan
- [x] v2-hardened: 11 kontrol keamanan + SOC monitoring
- [x] Red Team tools: 5 Python script
- [x] Web shells: 3 payload (custom + C99 + mini)
- [x] Deface page: dark hacker aesthetic
- [x] Dokumentasi: 6 dokumen (PDF + Markdown)
- [x] Burp Suite Attack Guide
- [x] SOC Live Terminal Monitor
- [ ] Video YouTube (upload & link)

---

**[Video Simulasi YouTube]** `[link akan dicantumkan di sini]`
