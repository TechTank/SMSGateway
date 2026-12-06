# Troubleshooting

- **Cannot connect:** Confirm gateway running, correct IP/port, same trusted network and network access setting. Check client isolation and firewall rules.
- **TLS errors:** Check certificate/pin, URL and port. Copy the pin directly from the phone; do not disable validation. Older phones need an encrypted tunnel or proxy.
- **401/403:** Check the token, local remote-administration setting for writes, and access lists.
- **429/503:** Check quota and licensing connectivity; do not retry endlessly.
- **Sent but no delivery:** Queue acceptance and carrier submission are not delivery. Delivery reports may be unavailable.
- **No incoming SMS:** Check Android SMS permissions, default SMS role where required, whitelist and daily allowance.
- **Unknown send outcome:** Reuse the original idempotency key and identical payload within seven days; never blindly generate a new key.
- **Legacy Pro:** Check internet, device time, eligible OS and licensed Play device.
