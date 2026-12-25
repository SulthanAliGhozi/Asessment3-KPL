#!/usr/bin/env bash
# ================================================================
# SOC MONITOR — Blue Team (SOC/Monitoring Specialist)
# Jalankan di terminal terpisah setelah server v2 running
# ================================================================

cd "$(dirname "$0")/v2-hardened"

echo "══════════════════════════════════════════════════════"
echo "  🛡️  SOC MONITOR — LIVE"
echo "══════════════════════════════════════════════════════"
echo "  Log      : security.log (real-time)"
echo "  Integrity: index.php SHA-256"
echo "  Discord  : $( [ -n "$DISCORD_WEBHOOK_URL" ] && echo '✅ ACTIVE' || echo '❌ NOT SET' )"
echo "══════════════════════════════════════════════════════"
echo ""

[ ! -f security.log ] && touch security.log

# Baseline integrity
echo "[*] index.php baseline: $(sha256sum index.php | cut -d' ' -f1)"
echo "[*] Monitoring dimulai..."
echo "──────────────────────────────────────────────────────"

tail -f security.log 2>/dev/null | while IFS= read -r line; do
  if echo "$line" | grep -qE "SQLI_ATTEMPT|BLOCKED_UPLOAD|INTEGRITY|CSRF"; then
    echo -e "\033[1;31m🚨 ${line}\033[0m"
  elif echo "$line" | grep -qE "LOGIN_FAILED|RATE_LIMIT"; then
    echo -e "\033[1;33m⚠️  ${line}\033[0m"
  else
    echo -e "${line}"
  fi
done
