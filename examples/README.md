# Integration examples
 
Code in this examples directory is available under the [MIT License](LICENSE). The Android application and branding are not covered.

- [PHP client, CLI, webhook and dashboard](php/README.md)
- [cURL](curl/status.sh) — supports independently verified public-key pins.
- [Python](python/status.py) — standard certificate validation; optional SMSGW_CA PEM file.
- [Node.js](javascript/status.mjs) — standard TLS validation; optional NODE_EXTRA_CA_CERTS.
- [PowerShell](powershell/status.ps1) — standard OS certificate validation.

Set SMSGW_URL and SMSGW_TOKEN privately. For a self-signed embedded identity use the PHP or cURL pin example; other examples require a certificate with valid hostname and trusted CA (or a trusted TLS proxy). Never disable TLS verification without an independently verified pin. Keep tokens out of source control and use only authorized recipients.

The status examples are read-only; see the PHP client for sending and tracking.
