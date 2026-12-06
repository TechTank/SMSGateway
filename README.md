# SMS Gateway

![SMS Gateway — Your phone. Your gateway. Your data.](assets/sms-gateway-banner.png)

**Your phone. Your gateway. Your data.**

Turn an Android phone into a self-hosted SMS gateway for your applications, websites and services without relying on a third-party SMS delivery service.

## Features

- Send SMS and access incoming messages through an authenticated HTTP/HTTPS API.
- Forward incoming messages to your own HTTP endpoint.
- Test integrations using simulation mode.
- Manage message queues, SIM routing and sender access lists.
- Keep message history on your device and control where messages are forwarded.

## Availability

- **Google Play:** Currently in testing.
- **Legacy edition (Android 4.1–6.0):** [Download the latest signed APK](https://github.com/TechTank/SMSGateway/releases/latest).

## Getting started

1. Install the appropriate edition and open SMS Gateway.
2. Configure Network & API, enable authentication and start the gateway.
3. Test using Simulation mode before enabling cellular messaging.
4. Configure a secure connection to your own applications.

- [Quick start](docs/quick-start.md)
- [API reference](API.md) · [OpenAPI specification](docs/openapi.yaml)
- [Integration examples: PHP, Python, JavaScript, PowerShell and cURL](examples/README.md)
- [PHP dashboard](examples/php/README.md#local-dashboard)
- [FAQ](FAQ.md) · [Troubleshooting](docs/troubleshooting.md) · [Changelog](CHANGELOG.md) · [Security](SECURITY.md)

Use the gateway for authorized messaging only. Carrier charges and restrictions may apply.

## Support

Report bugs using GitHub Issues or contact support@brogan.at. Include your app version, Android version and steps to reproduce. Never post API tokens, pairing codes, private messages or phone numbers.

SMS Gateway is proprietary software. This repository contains distribution materials, documentation and integration examples, not the Android application source code.
