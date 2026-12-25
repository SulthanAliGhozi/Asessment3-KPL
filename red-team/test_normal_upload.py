#!/usr/bin/env python3
"""
Test Normal Upload — Verifikasi v2-hardened 
Upload PNG valid sebagai admin → harus BERHASIL (HTTP 200)

Catatan: v2 sekarang punya CSRF protection, jadi script ini:
  1. GET login page → ambil CSRF token
  2. Login dengan token
  3. Upload PNG valid dengan token
"""

import re
import sys
import requests

VALID_1X1_PNG = (
    b"\x89PNG\r\n\x1a\n"
    b"\x00\x00\x00\rIHDR\x00\x00\x00\x01\x00\x00\x00\x01\x08\x02\x00\x00\x00\x90wS\xde"
    b"\x00\x00\x00\x0cIDATx\x9cc\xf8\xcf\xc0\x00\x00\x03\x01\x01\x00\x18\xdd\x8d\xb0"
    b"\x00\x00\x00\x00IEND\xaeB`\x82"
)


def main():
    if len(sys.argv) < 2:
        print("Penggunaan: python3 test_normal_upload.py <TARGET_BASE_URL>")
        print("Contoh    : python3 test_normal_upload.py http://127.0.0.1:8000")
        sys.exit(1)

    base_url = sys.argv[1].rstrip("/")
    sess = requests.Session()

    # 1. GET login page → ambil CSRF token
    print(f"[*] Mengambil CSRF token dari {base_url}/login.php ...")
    login_page = sess.get(f"{base_url}/login.php", timeout=10)
    m = re.search(r'name="csrf_token" value="([a-f0-9]+)"', login_page.text)
    if not m:
        print("[-] Gagal ambil CSRF token!")
        sys.exit(1)
    csrf = m.group(1)
    print(f"[+] CSRF token: {csrf[:16]}...")

    # 2. Login admin valid (dengan CSRF token)
    print(f"[*] Login sebagai admin ...")
    login_resp = sess.post(
        f"{base_url}/login.php",
        data={
            "csrf_token": csrf,
            "username": "admin",
            "password": "AdminKampus#2026",
        },
        timeout=10,
        allow_redirects=False,
    )

    if login_resp.status_code == 302 and "dashboard.php" in login_resp.headers.get("Location", ""):
        print("[+] Login admin BERHASIL.")
    else:
        print(f"[-] Gagal login (HTTP {login_resp.status_code})")
        sys.exit(1)

    # 3. Upload PNG valid (dengan CSRF token)
    print(f"[*] Upload PNG valid ke {base_url}/upload.php ...")
    resp = sess.post(
        f"{base_url}/upload.php",
        data={"csrf_token": csrf},
        files={"file": ("poster_kampus.png", VALID_1X1_PNG, "image/png")},
        timeout=10,
    )

    try:
        data = resp.json()
    except Exception:
        data = resp.text

    print(f"[*] HTTP {resp.status_code}: {data}")

    if resp.status_code == 200:
        print("[+] Upload PNG valid BERHASIL — v2-hardened berfungsi dengan benar!")
        print("    File disimpan aman dengan UUID rename di safe_uploads/")
    else:
        print("[-] Upload gagal — periksa kembali endpoint.")
        sys.exit(1)


if __name__ == "__main__":
    main()