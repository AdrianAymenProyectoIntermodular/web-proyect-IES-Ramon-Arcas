<?php

declare(strict_types=1);

namespace App\Http;

use App\Config;

/**
 * Envoltorio inmutable del request HTTP actual.
 * Separa lectura de query/body/headers del resto de la app.
 */
final class Request
{
    /** @param array<string, mixed> $query */
    /** @param array<string, mixed> $body */
    /** @param array<string, string> $headers */
    public function __construct(
        public readonly string $method,
        public readonly string $path,
        public readonly array $query,
        public readonly array $body,
        public readonly array $headers,
        public readonly string $rawBody,
        public readonly string $ip,
    ) {
    }

    public static function fromGlobals(): self
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        // Normaliza prefijo /api si Nginx no lo recorta
        $path = rawurldecode($path);

        $headers = [];
        foreach ($_SERVER as $key => $value) {
            if (str_starts_with($key, 'HTTP_') && is_string($value)) {
                $name = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($key, 5)))));
                $headers[$name] = $value;
            }
        }
        if (isset($_SERVER['CONTENT_TYPE'])) {
            $headers['Content-Type'] = (string) $_SERVER['CONTENT_TYPE'];
        }

        $raw = file_get_contents('php://input') ?: '';
        $body = [];
        $contentType = $headers['Content-Type'] ?? '';
        if (str_contains($contentType, 'application/json') && $raw !== '') {
            $decoded = json_decode($raw, true);
            $body = is_array($decoded) ? $decoded : [];
        } elseif ($method === 'POST' || $method === 'PUT' || $method === 'PATCH') {
            $body = $_POST;
        }

        $ip = self::clientIp($_SERVER, Config::trustedProxies());

        return new self($method, $path, $_GET, $body, $headers, $raw, $ip);
    }

    /**
     * IP real del cliente. X-Forwarded-For solo se consulta si la conexión
     * viene de un proxy de confianza y se recorre de derecha a izquierda:
     * lo que hay a la izquierda lo puede inventar el cliente.
     *
     * @param array<string, mixed> $server
     * @param list<string> $trustedProxies
     */
    public static function clientIp(array $server, array $trustedProxies): string
    {
        $remote = $server['REMOTE_ADDR'] ?? null;
        if (!is_string($remote) || filter_var($remote, FILTER_VALIDATE_IP) === false) {
            return '0.0.0.0';
        }

        $esConfiable = static function (string $ip) use ($trustedProxies): bool {
            foreach ($trustedProxies as $entry) {
                if (self::ipInRange($ip, $entry)) {
                    return true;
                }
            }
            return false;
        };

        $forwarded = $server['HTTP_X_FORWARDED_FOR'] ?? null;
        if (!$esConfiable($remote) || !is_string($forwarded)) {
            return $remote;
        }

        foreach (array_reverse(explode(',', $forwarded)) as $candidate) {
            $candidate = trim($candidate);
            if (filter_var($candidate, FILTER_VALIDATE_IP) === false) {
                continue;
            }
            if (!$esConfiable($candidate)) {
                return $candidate;
            }
        }

        return $remote;
    }

    /** Acepta IP exacta o CIDR (IPv4/IPv6); una entrada inválida nunca coincide. */
    private static function ipInRange(string $ip, string $cidrOrIp): bool
    {
        $cidrOrIp = trim($cidrOrIp);
        $prefix = null;
        if (str_contains($cidrOrIp, '/')) {
            [$cidrOrIp, $bits] = explode('/', $cidrOrIp, 2);
            if ($bits === '' || !ctype_digit($bits)) {
                return false;
            }
            $prefix = (int) $bits;
        }

        $a = @inet_pton($ip);
        $b = @inet_pton($cidrOrIp);
        if ($a === false || $b === false || strlen($a) !== strlen($b)) {
            return false;
        }

        $total = strlen($a) * 8;
        $prefix ??= $total;
        if ($prefix > $total) {
            return false;
        }

        $bytes = intdiv($prefix, 8);
        if (substr($a, 0, $bytes) !== substr($b, 0, $bytes)) {
            return false;
        }
        $resto = $prefix % 8;
        if ($resto === 0) {
            return true;
        }
        $mask = (0xFF << (8 - $resto)) & 0xFF;
        return (ord($a[$bytes]) & $mask) === (ord($b[$bytes]) & $mask);
    }

    public function header(string $name, ?string $default = null): ?string
    {
        foreach ($this->headers as $key => $value) {
            if (strcasecmp($key, $name) === 0) {
                return $value;
            }
        }
        return $default;
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $default;
    }
}
