# Quick start

1. Install the [Legacy APK](https://github.com/TechTank/SMSGateway/releases/latest) on an eligible older device; the Play edition is in testing.
2. Configure Network & API: enable authentication, generate a token, restrict network access, start the gateway in Simulation mode.
3. Enable HTTPS on supported devices and copy the public-key pin directly from the phone to your trusted computer. Older devices require a trusted encrypted tunnel or TLS proxy.
4. Read gateway status with the [PHP examples](../examples/php/README.md).
5. Enable Allow authenticated remote administration locally if testing a send. Send to a consenting test recipient with a unique idempotency key, then inspect the queue.
6. Switch to cellular only when ready for real SMS. Carrier fees and limits apply. Keep the gateway off the public internet.
