<div align="center">

<!-- Animated Wave Header -->
<img src="https://capsule-render.vercel.app/api?type=waving&color=0:0f172a,50:1e293b,100:7f1d1d&height=210&section=header&text=KPL%20Asesmen%203%20-%20Tim%202&fontSize=42&fontColor=f8fafc&animation=fadeIn&fontAlignY=38&desc=Red%20Team%202%20vs%20Blue%20Team%202%20%7C%20D3IF-49-02&descAlignY=60&descSize=17" width="100%" alt="KPL Asesmen 3 Tim 2 Header" />

<!-- Animated Typing Subtitle -->
<a href="https://github.com/SulthanAliGhozi/Asessment3-KPL">
  <img src="https://readme-typing-svg.demolab.com?font=JetBrains+Mono&weight=600&size=18&duration=3200&pause=1000&color=EF4444&center=true&vCenter=true&multiline=false&width=760&lines=Unrestricted+File+Upload+%E2%86%92+Web+Shell+%E2%86%92+Defacement+%E2%86%92+Data+Breach;Portal+Informasi+Akademik+%7C+PHP+%2B+SQLite+%7C+11+Kontrol+Keamanan+%2B+SOC;Simulasi+Serangan+dan+Pertahanan+Aplikasi+Web+-+Kelompok+Tim+2" alt="Typing Animation" />
</a>

<br/>

<!-- Badges -->
<p>
  <img src="https://img.shields.io/badge/Mata_Kuliah-KPL_Asesmen_3-0f172a?style=for-the-badge" alt="KPL Asesmen 3" />
  <img src="https://img.shields.io/badge/Kelas-D3IF--49--02-1e3a8a?style=for-the-badge" alt="D3IF-49-02" />
  <img src="https://img.shields.io/badge/Stack-PHP_%2B_SQLite-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP + SQLite" />
  <img src="https://img.shields.io/badge/Red_Team_Tools-Python_3-3776AB?style=for-the-badge&logo=python&logoColor=white" alt="Python 3" />
  <img src="https://img.shields.io/badge/Testing-Burp_Suite-FF6633?style=for-the-badge&logo=burpsuite&logoColor=white" alt="Burp Suite" />
</p>

</div>

---

## Tentang Tugas Asesmen 3 KPL

Proyek ini adalah simulasi **Red Team vs Blue Team** pada mata kuliah **Keamanan Perangkat Lunak (KPL) — Asesmen 3** oleh **Kelompok Tim 2 (D3IF-49-02)**.  
Target simulasi berupa aplikasi web **Portal Informasi Akademik** berbasis **PHP + SQLite** (`portal.db`) yang dibangun dalam dua versi untuk membuktikan rantai eksploitasi dan efektivitas pertahanan:

| Versi Target | Direktori | Karakteristik |
| :--- | :--- | :--- |
| **v1-vulnerable** | [`blue-team/v1-vulnerable/`](blue-team/v1-vulnerable/) | Sengaja dibangun rentan: query login menggunakan interpolasi string (SQL Injection), validasi upload hanya mengecek `Content-Type` header dari klien, nama berkas tidak disanitasi (Path Traversal), dan folder `uploads/` mengizinkan eksekusi skrip PHP. |
| **v2-hardened** | [`blue-team/v2-hardened/`](blue-team/v2-hardened/) | Versi aman dengan **11 kontrol keamanan berlapis** (Prepared Statement, Whitelist Ekstensi, Magic Bytes, `basename()` + UUID rename, `bcrypt`, CSRF token, Rate Limiting, Cookie Hardening, Security Headers) serta **SOC Monitoring** real-time (`/soc.php`, `security.log`, `soc_monitor.sh`, dan SHA-256 integrity check). |

---

## Alur Simulasi (Attack vs Defense)

```mermaid
flowchart LR
    subgraph RED["Red Team 2 (Eksploitasi v1)"]
        R1["1. Recon\nBurp Suite\n(Adit)"] --> R2["2. SQLi Bypass\nsqli_login.py\n(Kelvin)"]
        R2 --> R3["3. Upload Webshell\nupload_webshell.py\n(Arsa)"]
        R3 --> R4["4. Defacement\ndeface.py / Browser\n(Ali)"]
        R4 --> R5["5. Data Exfiltration\ndb_exfil.py\n(Lutfi)"]
    end

    subgraph BLUE["Blue Team 2 (Pertahanan v2 + SOC)"]
        B1["Prepared Statement\n+ SQLi Detection"] --> B2["Whitelist + Magic Bytes\n+ basename + UUID"]
        B2 --> B3["bcrypt + CSRF\n+ Rate Limit + Headers"]
        B3 --> B4["SOC Dashboard (/soc.php)\n+ soc_monitor.sh\n+ SHA-256 Integrity"]
    end

    R5 -. "6. Re-Test & Verify (Andi)\ntest_normal_upload.py" .-> BLUE
```

---

## Pembagian Jobdesk Tim 2 (12 Anggota)

### Blue Team 2 — Defender & Builder (6 Orang)

| No | Nama | Peran | File / Perangkat | Jobdesk & Tanggung Jawab |
| :---: | :--- | :--- | :--- | :--- |
| 1 | **Zevldo** | Lead App Developer | `v1-vulnerable/`, `v2-hardened/` | Merancang arsitektur aplikasi `v1` dan `v2`, membangun halaman utama (`index.php`), dan menjaga kerapian struktur repositori. |
| 2 | **Fasya** | Backend Dev (`v1`) | `v1-vulnerable/login.php`, `upload.php` | Membangun alur autentikasi dan fitur unggah berkas pada `v1-vulnerable` yang sengaja memiliki celah SQLi dan Unrestricted File Upload. |
| 3 | **Moses** | Security Engineer (`v2`) | `v2-hardened/` | Menerapkan 11 kontrol keamanan pada `v2-hardened`: prepared statement, deteksi SQLi, whitelist ekstensi, magic bytes, `basename()`, UUID rename, bcrypt, CSRF, rate limit, cookie flags, dan security headers. |
| 4 | **Alma** | SOC / Monitoring Lead | `soc.php`, `soc_monitor.sh`, `security.log` | Membangun dan memantau sistem logging peristiwa keamanan, dashboard `/soc.php`, Discord Webhook alert, dan pengecekan integritas SHA-256 `index.php`. |
| 5 | **Alya** | Host & Tunneling Operator | `run_v1.sh`, `run_v2.sh`, `reset_v1.sh` | Menjalankan server lokal port `8000`, mengaktifkan `cloudflared` tunnel untuk pengujian jarak jauh, melakukan reset `v1`, dan beralih ke `v2`. |
| 6 | **Lala** | Docs & Video Coordinator | `docs/`, `README.md` | Menyusun dokumentasi perbandingan `v1` vs `v2`, merapikan panduan proyek, dan mengoordinasikan perekaman demo sisi Blue Team. |

### Red Team 2 — Attacker & Verifier (6 Orang)

| No | Nama | Peran | File / Perangkat | Jobdesk & Tanggung Jawab |
| :---: | :--- | :--- | :--- | :--- |
| 1 | **Adit** | Reconnaissance Specialist | Burp Suite, `BURPSUITE_GUIDE.md` | Memetakan seluruh endpoint (`/login.php`, `/dashboard.php`, `/upload.php`), menginspeksi form unggah berkas lewat DevTools & Burp Suite, dan menyusun panduan Burp Suite. |
| 2 | **Kelvin** | Exploit & Bypass Specialist | `sqli_login.py`, `webshell.php`, `c99.php` | Mengeksekusi SQL Injection bypass pada `POST /login.php` untuk memperoleh sesi admin (`cookie.txt`) serta menyiapkan payload web shell. |
| 3 | **Arsa** | Toolsmith & Deployer | `upload_webshell.py`, `shell.php` | Mengembangkan skrip otomatisasi Python Red Team dan menjalankan unggah web shell ke server `v1` dengan spoofing `Content-Type: image/jpeg`. |
| 4 | **Ali** | Team Lead & Defacing Specialist | `deface_page.html`, `deface.py` | Mengoordinasikan alur serangan Red Team, merancang `deface_page.html`, dan mengeksekusi penimpaan `index.php` melalui web shell atau `deface.py`. |
| 5 | **Lutfi** | Post-Exploitation, PoC & Video Red Team | `db_exfil.py`, `POC_REPORT.md` | Mengeksekusi ekstraksi basis data `portal.db` (`stolen_portal.db`), membongkar kredensial plaintext (`stolen_credentials.txt`), menyusun laporan PoC, dan **merekam layar sisi Red Team**. |
| 6 | **Andi** | Re-Test & Verification | `test_normal_upload.py` | Mengulang seluruh skenario serangan ke `v2-hardened` untuk memastikan penolakan (HTTP `401`/`403`) tercatat di SOC, serta memverifikasi upload PNG sah tetap berjalan. |

---

## Perbandingan Keamanan: `v1-vulnerable` vs `v2-hardened`

| # | Aspek Keamanan | `v1-vulnerable` (Rentan) | `v2-hardened` (Aman) |
| :---: | :--- | :--- | :--- |
| 1 | **Query Login** | String interpolation langsung | Prepared statement (`:username`) |
| 2 | **Deteksi SQLi** | Tidak ada | Pencocokan pola regex + log `SQLI_ATTEMPT` |
| 3 | **Validasi Ekstensi** | Hanya cek `Content-Type` dari klien | Whitelist ekstensi (`jpg`, `jpeg`, `png`, `gif`) |
| 4 | **Validasi Isi Berkas** | Tidak ada | Pemeriksaan *magic bytes* / `finfo` |
| 5 | **Path Traversal** | Nama berkas mentah | Sanitasi `basename()` |
| 6 | **Penamaan Berkas** | Nama asli (berisiko menimpa file) | Pengacakan nama UUID ke `safe_uploads/` |
| 7 | **Penyimpanan Password** | Plaintext | Hash `bcrypt` (`password_hash()`) |
| 8 | **Proteksi CSRF** | Tidak ada | Token CSRF unik per sesi |
| 9 | **Rate Limiting** | Tidak ada | Kunci sementara setelah 5 kali gagal login |
| 10 | **Session Cookie** | Default PHP | Flag `HttpOnly`, `SameSite`, dan `Strict` |
| 11 | **Security Headers & SOC** | Tidak ada | `CSP`, `X-Frame-Options`, `NoSniff`, `/soc.php`, SHA-256 check |

---

## Cara Menjalankan Simulasi

<details>
<summary><b>1. Menjalankan Server Target & SOC Monitor (Blue Team)</b></summary>

```bash
# Pasang dependensi Python (sekali saja)
pip install -r requirements.txt

cd blue-team

# Jalankan target rentan (port 8000)
./run_v1.sh

# Reset v1 setelah simulasi defacement selesai
./reset_v1.sh

# Jalankan target aman + SOC (port 8000)
./run_v2.sh

# Buka terminal baru untuk live SOC monitor
./soc_monitor.sh
# Dashboard Web SOC: http://127.0.0.1:8000/soc.php
```

Untuk akses lintas perangkat selama demo:
```bash
cloudflared tunnel --url http://localhost:8000
```

</details>

<details>
<summary><b>2. Menjalankan Rantai Serangan & Re-Test (Red Team)</b></summary>

```bash
cd red-team

# Tahap 2 (Kelvin): SQLi bypass -> menghasilkan cookie.txt
python3 sqli_login.py http://127.0.0.1:8000

# Tahap 3 (Arsa): Upload web shell -> menghasilkan webshell_url.txt
python3 upload_webshell.py http://127.0.0.1:8000

# Tahap 4 (Ali): Deface index.php
python3 deface.py http://127.0.0.1:8000

# Tahap 5 (Lutfi): Ekstraksi portal.db & kredensial
python3 db_exfil.py http://127.0.0.1:8000

# Tahap 6 (Andi): Verifikasi upload PNG sah pada v2-hardened
python3 test_normal_upload.py http://127.0.0.1:8000
```

</details>

<details>
<summary><b>3. Struktur Direktori & Dokumentasi PDF</b></summary>

- [`docs/pdf/DOKUMENTASI_LENGKAP_KPL_Asesmen_3_Tim_2.pdf`](docs/pdf/DOKUMENTASI_LENGKAP_KPL_Asesmen_3_Tim_2.pdf) — Dokumentasi teknis lengkap (arsitektur, peran, PoC, 11 kontrol keamanan, panduan).
- [`docs/pdf/BURPSUITE_GUIDE_Red_Team_2.pdf`](docs/pdf/BURPSUITE_GUIDE_Red_Team_2.pdf) — Panduan langkah demi langkah pengujian manual menggunakan Burp Suite.
- [`docs/pdf/Modul_Teknis_KPL_Tim2.pdf`](docs/pdf/Modul_Teknis_KPL_Tim2.pdf) — Modul teknis pelaksanaan praktikum.
- [`docs/pdf/Skema_Proyek_KPL_Asesmen3_Tim2.pdf`](docs/pdf/Skema_Proyek_KPL_Asesmen3_Tim2.pdf) — Skema proyek, pembagian tugas, dan lini masa Tim 2.

</details>

---

## Status Kelengkapan

- [x] Target `v1-vulnerable` dan `v2-hardened` (PHP + SQLite)
- [x] 5 skrip otomatisasi Red Team + 3 payload web shell + `deface_page.html`
- [x] 11 kontrol keamanan, dashboard `/soc.php`, dan `soc_monitor.sh`
- [x] 4 dokumen PDF formal dan dokumentasi Markdown di `docs/`
- [ ] Tautan video simulasi YouTube

<div align="center">
  <img src="https://capsule-render.vercel.app/api?type=waving&color=0:7f1d1d,50:1e293b,100:0f172a&height=110&section=footer" width="100%" alt="Footer Wave" />
</div>
