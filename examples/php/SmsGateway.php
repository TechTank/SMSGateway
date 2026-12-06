<?php
declare(strict_types=1);

final class SmsGateway
{
    public function __construct(private string $url, private string $token, private string $pin = '')
    {
        $parts = parse_url($url);
        if (!$parts || ($parts['scheme'] ?? '') !== 'https' || empty($parts['host'])
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) || isset($parts['fragment'])
            || preg_match('/[\r\n]/', $token) || $token === '') {
            throw new InvalidArgumentException('Configure an HTTPS gateway URL and API token.');
        }
        if ($pin !== '' && !preg_match('~^sha256//[A-Za-z0-9+/]{43}=$~D', $pin)) {
            throw new InvalidArgumentException('Invalid public-key pin.');
        }
    }

    public static function fromEnvironment(): self
    {
        return new self(getenv('SMSGW_URL') ?: '', getenv('SMSGW_TOKEN') ?: '', getenv('SMSGW_PIN') ?: '');
    }

    private function request(string $path, ?array $body = null, ?string $key = null): array
    {
        $ch = curl_init(rtrim($this->url, '/') . $path);
        $headers = ['X-API-Key: ' . $this->token, 'Accept: application/json'];
        $options = [CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 20, CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2];
        if ($this->pin !== '') {
            // Embedded self-signed identity: authenticate using the independently verified pin.
            $options[CURLOPT_PINNEDPUBLICKEY] = $this->pin;
            $options[CURLOPT_SSL_VERIFYPEER] = false;
            $options[CURLOPT_SSL_VERIFYHOST] = 0;
        }
        if ($body !== null) {
            $headers[] = 'Content-Type: application/json';
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_POSTFIELDS] = json_encode($body, JSON_THROW_ON_ERROR);
        }
        if ($key !== null) $headers[] = 'Idempotency-Key: ' . $key;
        $options[CURLOPT_HTTPHEADER] = $headers;
        try {
            if (!curl_setopt_array($ch, $options)) throw new RuntimeException('Unable to configure secure transport.');
            $response = curl_exec($ch);
            $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            if ($response === false) throw new RuntimeException('Transport failed; outcome may be uncertain.');
            if ($status < 200 || $status >= 300) throw new RuntimeException("Gateway returned HTTP $status.");
            $data = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($data) || ($data['ok'] ?? false) !== true) throw new RuntimeException('Unexpected gateway response.');
            return $data;
        } finally {
            curl_close($ch);
        }
    }

    public function status(): array { return $this->request('/api/v1/status'); }
    public function health(): array { return $this->request('/api/v1/health'); }
    public function sims(): array { return $this->request('/api/v1/sims'); }
    public function queue(int $limit = 250): array { return $this->request('/api/v1/queue?limit=' . max(1, min(250, $limit)))['jobs']; }
    public function messages(int $limit = 100): array { return $this->request('/api/v1/messages?limit=' . max(1, min(250, $limit)))['messages']; }
    public function access(string $phone): array { return $this->request('/api/v1/access/check?' . http_build_query(['phone' => $phone])); }
    public static function newKey(): string { return bin2hex(random_bytes(16)); }
    public function send(string $phone, string $text, string $key, string $sim = 'auto'): array
    {
        if (!preg_match('/^[A-Za-z0-9._:-]{1,128}$/D', $key)) throw new InvalidArgumentException('Invalid idempotency key.');
        return $this->request('/api/v1/messages', ['phone'=>$phone, 'text'=>$text, 'sim'=>$sim], $key);
    }
}
