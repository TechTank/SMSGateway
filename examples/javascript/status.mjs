// Node.js 18+. Standard TLS validation; use NODE_EXTRA_CA_CERTS for a trusted private CA.
const url = new URL(process.env.SMSGW_URL);
if (url.protocol !== 'https:' || url.username || url.password || url.search || url.hash) throw Error('Configure an HTTPS origin');
if (!process.env.SMSGW_TOKEN) throw Error('Missing API token');
const response = await fetch(new URL('/api/v1/status', url), {
  headers: {'X-API-Key': process.env.SMSGW_TOKEN},
  redirect: 'error', signal: AbortSignal.timeout(20000)
});
if (!response.ok) throw Error('Gateway HTTP ' + response.status);
console.log(await response.json());
