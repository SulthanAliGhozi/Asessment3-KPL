# KPL Asesmen 3 — Kelompok Tim 2 (Red Team 2 vs Blue Team 2)

Proyek simulasi serangan dan pertahanan aplikasi web dengan tema **Unrestricted File Upload → Web Shell → Defacing → Data Breach**. Kedua target dibangun dengan **PHP + SQLite** — realistis seperti website beneran, web shell bisa dieksekusi langsung.

- **Video Simulasi (YouTube):** `[Link YouTube]`
- **Dokumentasi:**
  - [Skema Proyek KPL](docs/Skema_Proyek_KPL_Asesmen3_Tim2.pdf)
  - [Modul Teknis KPL](docs/Modul_Teknis_KPL_Tim2.pdf)
  - [🔵 Panduan Blue Team](blue-team/PANDUAN_BLUE_TEAM.md)
  - [🔴 Panduan Red Team](red-team/PANDUAN_RED_TEAM.md)

---

## 🏗️ Struktur Folder

```text
asesmen3-kpl-tim2/
├── README.md
├── requirements.txt
├── .gitignore
├── docs/
│
├── blue-team/                 # 🔵 BLUE TEAM — Defender & Builder
│   ├── v1-vulnerable/         # Target RENTAN (PHP)
│   ├── v2-hardened/           # Target AMAN + SOC (PHP)
│   ├── run_v1.sh              # Jalankan v1
│   ├── run_v2.sh              # Jalankan v2
│   └── reset_v1.sh            # Reset v1 setelah deface
│
└── red-team/                  # 🔴 RED TEAM — Attacker Arsenal
    ├── deface_page.html       # Deface EPIC (Ali)
    ├── webshell.php           # Mini Web Shell (Kelvin)
    ├── c99.php                # Full C99 Shell (Kelvin)
    ├── sqli_login.py          # Tool #1: SQLi Bypass (Arsa → Kelvin)
    ├── upload_webshell.py     # Tool #2: Upload Webshell (Arsa)
    ├── deface.py              # Tool #3: Deface Executor (Ali)
    ├── db_exfil.py            # Tool #4: DB Exfiltration (Lutfi)
    ├── test_normal_upload.py  # Tool #5: Verifikasi v2 (Andi)
    ├── BURPSUITE_GUIDE.md     # Panduan Burp Suite (Adit)
    └── POC_REPORT.md          # Laporan Lengkap (Lutfi)
```

---

## 🔴 Red Team 2 — 6 Orang, 6 Senjata!

| No | Nama | Peran | Senjata | Aksi Serangan |
|:---:|:---|:---|:---|:---|
| 1 | **Adit** | Recon Specialist | 🔍 **Burp Suite** | Petakan endpoint, intercept traffic, inspeksi form, identifikasi celah validasi |
| 2 | **Kelvin** | Exploit & Bypass | 🔓 `sqli_login.py` | SQL Injection bypass → dapatkan session admin → `cookie.txt` |
| 3 | **Arsa** | Toolsmith & Deployer | 🐚 `upload_webshell.py` | Bangun 4 tools + jalankan upload webshell ke server! |
| 4 | **Ali** | Team Lead & Defacing | 🔥 **Manual via Browser** | Buka webshell → edit `index.php` → paste deface → **BOOM!** |
| 5 | **Lutfi** | Post-Exploitation | 🗄️ `db_exfil.py` | Curi `portal.db` → bongkar kredensial → **DATA BREACH!** |
| 6 | **Andi** | Re-Test & Verify | 🛡️ `test_normal_upload.py` | Ulangi serangan ke v2 → buktikan semua ditolak & tercatat |

---

## 🔴 Alur Serangan Step-by-Step

```
┌─────────────────────────────────────────────────────────────────┐
│  ① RECON — Adit (Burp Suite)                                    │
│  Proxy browser ke Burp → Target Scope → Site map                │
│  Intercept traffic → analisis form upload → identifikasi celah  │
│  Tools: Burp Suite Community + Browser                          │
├─────────────────────────────────────────────────────────────────┤
│  ② SQLi BYPASS — Kelvin                                         │
│  cd red-team && python3 sqli_login.py http://127.0.0.1:8000    │
│  Hasil: PHPSESSID admin → cookie.txt                            │
├─────────────────────────────────────────────────────────────────┤
│  ③ UPLOAD WEBSHELL — Arsa                                       │
│  python3 upload_webshell.py http://127.0.0.1:8000               │
│  Content-Type spoofed: image/jpeg → lolos!                      │
│  Hasil: webshell.php live → webshell_url.txt                    │
├─────────────────────────────────────────────────────────────────┤
│  ④ DEFACE — Ali AMBIL ALIH! 🔥💀                                │
│  Buka browser → akses URL di webshell_url.txt                   │
│  File Manager → klik index.php → Edit → PASTE deface_page.html  │
│  SAVE → buka homepage → "HACKED BY RED TEAM 2" 🔥              │
├─────────────────────────────────────────────────────────────────┤
│  ⑤ DATA EXFILTRATION — Lutfi 🗄️                                │
│  python3 db_exfil.py http://127.0.0.1:8000                      │
│  Download portal.db → bongkar username & password!              │
│  Hasil: stolen_portal.db + stolen_credentials.txt               │
├─────────────────────────────────────────────────────────────────┤
│  ⑥ RE-TEST v2 — Andi                                            │
│  python3 test_normal_upload.py http://127.0.0.1:8000            │
│  Upload PNG valid → HARUS BERHASIL                              │
│  Buka /soc.php → semua serangan tercatat!                       │
└─────────────────────────────────────────────────────────────────┘
```

---

## Perbandingan v1 vs v2

| Aspek | `v1-vulnerable` — RENTAN | `v2-hardened` — AMAN |
|:---|:---|:---|
| **Query Login** | String interpolation → SQLi | Parameterized query + SQLi detection |
| **Validasi Upload** | Hanya cek `Content-Type` header | Whitelist ekstensi + magic bytes |
| **Nama File** | Nama asli → path traversal | `basename()` + UUID rename |
| **Folder Upload** | `uploads/` → PHP executable | `safe_uploads/` → terisolasi |
| **Monitoring** | Tidak ada | SOC Dashboard + `security.log` + Discord |
| **Integritas** | Tidak ada | SHA-256 file integrity check |

---

## Cara Menjalankan

### 1. Target v1 (Rentan)
```bash
cd blue-team
./run_v1.sh           # http://0.0.0.0:8000
./reset_v1.sh         # Reset setelah demo
```

### 2. Target v2 (Aman + SOC)
```bash
cd blue-team
./run_v2.sh           # http://0.0.0.0:8000
# SOC: http://127.0.0.1:8000/soc.php
```

### 3. Tunnel Publik (Alya)
```bash
cloudflared tunnel --url http://localhost:8000
```

### 4. Serangan Red Team — STEP BY STEP
```bash
cd red-team

# Adit: Recon via Burp Suite (lihat BURPSUITE_GUIDE.md)
# Kelvin: SQLi bypass
python3 sqli_login.py http://127.0.0.1:8000

# Arsa: Upload webshell
python3 upload_webshell.py http://127.0.0.1:8000

# Ali: Deface manual (buka browser → webshell → edit index.php)
# Atau via terminal:
python3 deface.py http://127.0.0.1:8000

# Lutfi: Curi database
python3 db_exfil.py http://127.0.0.1:8000

# Andi: Verifikasi v2
python3 test_normal_upload.py http://127.0.0.1:8000
```

---

## 📋 Checklist Pengumpulan
- [x] Repository dengan struktur `blue-team/` + `red-team/`
- [x] Target v1 (PHP rentan) + v2 (PHP hardened + SOC)
- [x] 5 tools Red Team (`sqli_login`, `upload_webshell`, `deface`, `db_exfil`, `test_normal_upload`)
- [x] Payload: `webshell.php` + `c99.php`
- [x] Deface page EPIC (`deface_page.html`)
- [x] Panduan Burp Suite (`BURPSUITE_GUIDE.md`)
- [x] Laporan PoC (`POC_REPORT.md`)
- [ ] Video YouTube
