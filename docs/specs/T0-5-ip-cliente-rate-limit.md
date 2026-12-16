# T0-5 — IP de cliente fiable para el rate limit

| Campo | Valor |
|---|---|
| Tarea | T0-5 (cierre formal de la Fase 2) |
| Responsable | Adrián |
| Estado de la spec | Aprobada (16-12-2026) |
| Requisitos de origen | `docs/seguridad.md` (rate limit en login y contacto), `docs/permisos.md` (escritura pública con rate limit por IP) |

## 1. Problema

`backend/src/Http/Request.php` calcula la IP del cliente así:

```php
$ip = (string) ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
```

`X-Forwarded-For` es una cabecera que **envía el cliente**, y Nginx (`infra/nginx/default.conf`) no la fija ni la limpia. Cualquiera puede mandar un valor distinto en cada petición y el `RateLimiter` creerá que son clientes diferentes. Así se eluden los tres límites del sistema:

| Endpoint | Límite | Riesgo si se elude |
|---|---|---|
| `POST /api/v1/admin/login` | 10 / 300 s | fuerza bruta contra el panel |
| `POST /api/v1/contacto` | 5 / 600 s | spam en el buzón |
| `POST /api/v1/solicitudes-secretaria` | 5 / 600 s | spam en la bandeja de secretaría |

## 2. Objetivo

La IP usada para el rate limit (y para los logs) debe ser la de la conexión real, salvo que esa conexión venga de un proxy declarado de confianza.

## 3. Requisitos

- **RF-1** Nueva variable `TRUSTED_PROXIES` (`.env`): lista separada por comas de IPs o rangos CIDR IPv4/IPv6. Vacía por defecto.
- **RF-2** Si `REMOTE_ADDR` **no** está en `TRUSTED_PROXIES`, la IP del cliente es `REMOTE_ADDR` y `X-Forwarded-For` se ignora.
- **RF-3** Si `REMOTE_ADDR` **sí** es de confianza, se recorre `X-Forwarded-For` de **derecha a izquierda**, saltando las IPs de confianza, y la primera IP válida que no lo sea es la del cliente. Si no hay ninguna válida, se usa `REMOTE_ADDR`.
- **RF-4** Las entradas que no son IPs válidas (`filter_var(..., FILTER_VALIDATE_IP)`) se descartan; nunca llegan a la clave del rate limit.
- **RF-5** Si falta `REMOTE_ADDR` (CLI, tests), la IP es `0.0.0.0`.
- **RNF-1** La lógica vive en una función pura y estática, testeable sin servidor: `Request::clientIp(array $server, array $trustedProxies): string`. `Request::fromGlobals()` la usa con `Config::trustedProxies()`.
- **RNF-2** `Config::trustedProxies(): array` lee `TRUSTED_PROXIES` como hace `Config::corsOrigins()` (recortar espacios, quitar vacíos).
- **RNF-3** Sin dependencias nuevas de Composer.

## 4. Casos límite

| `REMOTE_ADDR` | `X-Forwarded-For` | `TRUSTED_PROXIES` | IP resultante |
|---|---|---|---|
| `203.0.113.7` | `1.2.3.4` | vacío | `203.0.113.7` |
| `172.18.0.5` | `1.2.3.4` | `172.18.0.0/16` | `1.2.3.4` |
| `172.18.0.5` | `9.9.9.9, 1.2.3.4` | `172.18.0.0/16` | `1.2.3.4` (la de más a la derecha no confiable; la de la izquierda la puede inventar el cliente) |
| `172.18.0.5` | `1.2.3.4, 172.18.0.9` | `172.18.0.0/16` | `1.2.3.4` |
| `172.18.0.5` | `basura, 1.2.3.4` | `172.18.0.0/16` | `1.2.3.4` |
| `172.18.0.5` | `basura` | `172.18.0.0/16` | `172.18.0.5` |
| `172.18.0.5` | (sin cabecera) | `172.18.0.0/16` | `172.18.0.5` |
| `10.0.0.1` | `1.2.3.4` | `10.0.0.1` (IP exacta) | `1.2.3.4` |
| `2001:db8::1` | `1.2.3.4` | `2001:db8::/32` | `1.2.3.4` |
| (no existe) | — | — | `0.0.0.0` |
| `203.0.113.7` | — | `no-es-un-cidr` | `203.0.113.7` (la entrada inválida de la configuración se ignora) |

## 5. Seguridad

- Por defecto nadie es de confianza: el despliegue actual (Nginx → PHP-FPM en la misma red Docker, sin balanceador delante) usa `REMOTE_ADDR`, que Nginx pasa en `fastcgi_params` con la IP de quien se conectó a Nginx.
- Documentar en `docs/seguridad.md` y en «Producción (notas)» del README que, si se pone un balanceador o CDN delante, hay que declarar su rango en `TRUSTED_PROXIES`.

## 6. Criterios de aceptación

- **CA-1** Todos los casos de §4 pasan en tests unitarios.
- **CA-2** Test de integración contra el stack real: con `TRUSTED_PROXIES` vacío, 6 envíos a `POST /api/v1/contacto` con un `X-Forwarded-For` distinto cada vez → el sexto devuelve **429**.
- **CA-3** Suite completa de PHPUnit (unitarios, contrato e integración) en verde; frontend sin cambios.
- **CA-4** `.env.example`, `docs/seguridad.md` y README documentan `TRUSTED_PROXIES`.

## 7. Pruebas

- `backend/tests/Http/RequestClientIpTest.php` (nuevo, unitario): un caso por fila de §4 (data provider).
- `backend/tests/Integration/RateLimitTest.php` (nuevo, grupo `integration`): CA-2. Borra `rate_limits` al empezar y al terminar (`tearDown`), porque el resto de tests comparten IP y fallarían con 429.

## 8. Diseño técnico

| Archivo | Cambio |
|---|---|
| `backend/src/Http/Request.php` | `public static function clientIp(array $server, array $trustedProxies): string` + uso en `fromGlobals()`; helper privado `ipInRange(string $ip, string $cidrOrIp): bool` con `inet_pton` (IPv4 e IPv6, prefijo por bits) |
| `backend/src/Config.php` | `public static function trustedProxies(): array` |
| `.env.example` | `TRUSTED_PROXIES=` con comentario |
| `docs/seguridad.md`, `README.md` | documentación (§5) |
| `backend/tests/Http/RequestClientIpTest.php`, `backend/tests/Integration/RateLimitTest.php` | §7 |

No hace falta tocar `openapi.yaml` (no cambia ningún contrato), ni Nginx, ni el frontend.

**Orden:** test unitario → `clientIp` + `ipInRange` → `Config::trustedProxies` → `fromGlobals` → test de integración → docs → suite completa.
