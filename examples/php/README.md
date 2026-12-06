# SMS Gateway PHP examples

Requires PHP 8.1+ with cURL. Use the CLI examples from a trusted computer
on the gateway's network. Enable authentication on the phone and start the
gateway. Test in Simulation mode first; cellular mode sends real messages.

Set environment variables privately (never commit their values):

- SMSGW_URL: HTTPS origin, e.g. https://192.168.1.50:9443
- SMSGW_TOKEN: API token from the app
- SMSGW_PIN: optional public-key pin copied directly from the phone (sha256//...)

With a publicly trusted certificate, omit the pin for standard TLS validation.
With the embedded self-signed certificate, supply the verified public-key pin.
The client then relies on pin verification instead of CA and hostname validation.
Never accept a pin learned from an untrusted network response. Android versions
without embedded HTTPS need a trusted TLS tunnel or proxy.

Commands:

```sh
php gateway-status.php
php send-sms.php '+15550100123' 'Hello from PHP' demo-001
php message-status.php 123
```

Use your own consenting test recipient. The send result contains jobId; use that
instead of 123. Queued does not mean delivered. Preserve an idempotency key and
identical payload for retries of the same logical send (seven-day retention).
Use a new key for a genuinely new send. Queue reads are redacted by default.

## Incoming SMS

Host receive-sms.php behind HTTPS. Configure HTTP forwarding in the app to
the endpoint with a long random secret query parameter matching the server's
SMSGW_WEBHOOK_SECRET. Restrict access to trusted gateway devices; the shared
secret is not a signed event. Disable URL/query logging and avoid logging
message contents, because the gateway forwards SMS in query parameters.
The sample acknowledges an SMS without storing it or replying. Implement
your own durable deduplication using X-SMS-Gateway-Event-ID before adding
side effects. MMS uses a different multipart POST format and is not handled
by this example.

These examples are independent integration code, not Android application source.

## Local dashboard

From this directory run `php -S 127.0.0.1:8080 -t dashboard` and open
http://127.0.0.1:8080. The read-only dashboard displays counters and queue
metadata; it never requests full message content. Keep the server bound
to loopback, or build proper authentication before hosting it elsewhere.

## Optional automatic reply

`auto-reply.php` uses the gateway's SMS forwarding response header
`text` to reply to an exact PING from one consenting test sender.
Set SMSGW_REPLY_SENDER to that sender, SMSGW_EVENT_DIR to a private
writable directory outside the webroot, and configure the same webhook
secret as above. Keep event markers for the entire retry window;
this is intentionally at-most-once and may lose a reply after a crash.
Do not use these demos for unsolicited messaging.
