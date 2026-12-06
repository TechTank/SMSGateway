# PowerShell 7+. Standard TLS validation; install a trusted CA if necessary.
$ErrorActionPreference = 'Stop'
$uri = [Uri]$env:SMSGW_URL
if ($uri.Scheme -ne 'https' -or $uri.UserInfo -or $uri.Query -or $uri.Fragment -or -not $env:SMSGW_TOKEN) {
    throw 'Configure an HTTPS origin and API token.'
}
Invoke-RestMethod -Uri ([Uri]::new($uri, '/api/v1/status')) -Headers @{'X-API-Key' = $env:SMSGW_TOKEN} -MaximumRedirection 0 -TimeoutSec 20
