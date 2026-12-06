#!/bin/sh
set -eu
: "${SMSGW_URL:?Set HTTPS gateway URL}"
: "${SMSGW_TOKEN:?Set API token}"
case "$SMSGW_URL" in https://*) ;; *) exit 2;; esac
# No redirects. Use a trusted CA or an independently verified pin.
if [ -n "${SMSGW_PIN:-}" ]; then
  curl --proto '=https' --max-time 20 --fail --silent --show-error --insecure --pinnedpubkey "$SMSGW_PIN" -H "X-API-Key: $SMSGW_TOKEN" "${SMSGW_URL%/}/api/v1/status"
else
  curl --proto '=https' --max-time 20 --fail --silent --show-error -H "X-API-Key: $SMSGW_TOKEN" "${SMSGW_URL%/}/api/v1/status"
fi
