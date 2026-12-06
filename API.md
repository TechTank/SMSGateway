# SMS Gateway API

## Connection and authentication

Use the address displayed on your phone. Default HTTP port: 9090; HTTPS port: 9443. Embedded HTTPS is available on supported devices (Android 6.0+). Prefer HTTPS with a trusted certificate or the independently verified public-key pin displayed by the app. On older devices use a trusted encrypted tunnel or proxy. Do not expose a plaintext gateway directly to the internet.

Authenticate versioned API requests with `X-API-Key: YOUR_TOKEN` or `Authorization: Bearer YOUR_TOKEN`. Do not put tokens in URLs.

## Messaging

| Method | Endpoint | Purpose |
| --- | --- | --- |
| GET | /api/v1/status | Gateway state and counters |
| GET | /api/v1/health | Health information |
| POST | /api/v1/messages | Queue an outbound SMS |
| GET | /api/v1/messages?limit=100 | Message history |
| GET | /api/v1/queue?limit=100 | Outbound jobs |
| GET | /api/v1/sims | SIM information |
| GET | /api/v1/access/check?phone=%2B15550100123 | Check recipient rules |

### Send a message

Send a JSON body containing `phone`, `text` and optionally `sim` (auto, 1, 2, default, roundrobin or failover; availability depends on hardware).

Example body:

```json
{"phone":"+15550100123","text":"Hello from SMS Gateway","sim":"auto"}
```

Set `Content-Type: application/json` and a unique `Idempotency-Key` header for each logical send. Reuse the same key and identical payload to retry an uncertain request within seven days. Changed content with the same key returns HTTP 409. Quota exhaustion returns HTTP 429.

The response includes `jobId`, `queued`, `mode` and `routing`. Queue acceptance is not proof of delivery. Locate the job by its ID in the queue response; an absent job does not establish success or failure.

Test in Simulation mode first. Cellular mode sends real SMS and may incur charges.

### Incoming SMS forwarding

Configure the forwarding URL locally in the app. SMS forwarding sends GET parameters `phone`, `smscenter`, `type` and `text`, plus headers `X-SMS-Gateway-Event-ID` and `X-SMS-Gateway-Message-Time`. MMS forwarding uses multipart POST and is not covered by the SMS-only PHP sample.

Use HTTPS, restrict the endpoint to authorized gateway devices, avoid logging query strings and message bodies, and deduplicate processing by event ID. A successful HTTP response acknowledges receipt; the sample does not automatically reply.

## Privacy and access

Queue and message history responses are redacted by default. Full content requires explicit local configuration. Administrative writes require the corresponding local permission. Keep API tokens and private message content out of logs and public issue reports.

See the [PHP examples](examples/php/README.md) for code and configuration.


The [OpenAPI specification](docs/openapi.yaml) covers the core messaging endpoints. All versioned write operations require **Allow authenticated remote administration** enabled locally on the phone.
