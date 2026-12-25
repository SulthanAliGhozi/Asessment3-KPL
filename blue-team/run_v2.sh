#!/usr/bin/env bash
set -e
cd "$(dirname "$0")"

echo "══════════════════════════════════════════════════════"
echo "  🔵 BLUE TEAM — Host Server"
echo "══════════════════════════════════════════════════════"
echo "  Target    : Portal Informasi Akademik v2"
echo "  URL Local : http://0.0.0.0:8000"
echo "  Hardened  : 11 kontrol keamanan (parameterized query,"
echo "              bcrypt, whitelist, magic bytes, UUID,"
echo "              CSRF, rate limit, security headers)"
echo ""
echo "  💡 SOC Monitor: jalankan './soc_monitor.sh' di"
echo "     terminal terpisah untuk monitoring LIVE"
echo "══════════════════════════════════════════════════════"

cd v2-hardened
php -S 0.0.0.0:8000
