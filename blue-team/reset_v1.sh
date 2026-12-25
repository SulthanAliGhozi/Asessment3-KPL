#!/usr/bin/env bash
set -e
cd "$(dirname "$0")"

# Kembalikan index.php ke kondisi awal
cp v1-vulnerable/index.default.php v1-vulnerable/index.php

# Hapus semua file upload kecuali .gitkeep
find v1-vulnerable/uploads -type f ! -name '.gitkeep' -delete 2>/dev/null || true

echo "[+] v1-vulnerable berhasil di-reset ke kondisi awal."
echo "    - index.php dikembalikan"
echo "    - folder uploads/ dibersihkan"
