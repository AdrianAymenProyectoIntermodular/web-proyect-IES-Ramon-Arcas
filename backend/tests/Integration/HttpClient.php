<?php

declare(strict_types=1);

namespace Tests\Integration;

/**
 * Cliente HTTP mínimo (curl) con cookie jar propio: cada instancia es un
 * navegador distinto con su sesión. Habla con el stack real (Nginx → PHP → MariaDB).
 */
final class HttpClient
{
    private string $cookieFile;
    private ?string $csrf = null;

    public function __construct(private readonly string $baseUrl)
    {
        $this->cookieFile = (string) tempnam(sys_get_temp_dir(), 'iesweb-cookies-');
    }

    public function __destruct()
    {
        if (is_file($this->cookieFile)) {
            @unlink($this->cookieFile);
        }
    }

    /**
     * @param array<string,mixed>|null $json
     * @return array{status:int, json:mixed, body:string, headers:array<string,string>}
     */
    public function request(string $method, string $path, ?array $json = null, bool $withCsrf = true): array
    {
        $ch = curl_init($this->baseUrl . $path);
        $headers = ['Accept: application/json'];
        if ($json !== null) {
            $headers[] = 'Content-Type: application/json';
        }
        if ($withCsrf && $this->csrf !== null && $method !== 'GET') {
            $headers[] = 'X-CSRF-Token: ' . $this->csrf;
        }
        $respHeaders = [];
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIEFILE => $this->cookieFile,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HEADERFUNCTION => static function ($ch, string $line) use (&$respHeaders): int {
                if (str_contains($line, ':')) {
                    [$k, $v] = explode(':', $line, 2);
                    $respHeaders[strtolower(trim($k))] = trim($v);
                }
                return strlen($line);
            },
        ]);
        if ($json !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($json, JSON_THROW_ON_ERROR));
        }
        $body = curl_exec($ch);
        if ($body === false) {
            throw new \RuntimeException('HTTP error: ' . curl_error($ch));
        }
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $decoded = json_decode((string) $body, true);
        return ['status' => $status, 'json' => $decoded, 'body' => (string) $body, 'headers' => $respHeaders];
    }

    public function get(string $path): array
    {
        return $this->request('GET', $path);
    }

    /** Obtiene CSRF de la sesión anónima y hace login; guarda el token rotado. */
    public function login(string $email, string $password): array
    {
        $csrf = $this->get('/api/v1/admin/csrf');
        $this->csrf = (string) ($csrf['json']['csrf_token'] ?? '');
        $res = $this->request('POST', '/api/v1/admin/login', ['email' => $email, 'password' => $password]);
        if ($res['status'] === 200) {
            $this->csrf = (string) $res['json']['csrf_token'];
        }
        return $res;
    }

    public function csrfToken(): ?string
    {
        return $this->csrf;
    }
}
