#!/usr/bin/env bash
set -e
cd "$(dirname "$0")"

echo "[*] Menjalankan v1-vulnerable (PHP) di http://0.0.0.0:8000 ..."
echo "[*] Target portal akademik — rentan terhadap SQLi & Unrestricted File Upload"
echo "[*] Buka terminal baru lalu jalankan: cloudflared tunnel --url http://localhost:8000"
echo ""
cd v1-vulnerable
php -S 0.0.0.0:8000
