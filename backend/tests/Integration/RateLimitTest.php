<?php

declare(strict_types=1);

namespace Tests\Integration;

use App\Database;
use PHPUnit\Framework\Attributes\Group;

/**
 * El rate limit no se puede eludir falsificando X-Forwarded-For
 * (con TRUSTED_PROXIES vacío se usa REMOTE_ADDR).
 */
#[Group('integration')]
final class RateLimitTest extends IntegrationTestCase
{
    /** Solo hay BD que limpiar si el stack estaba disponible (si no, el test se salta). */
    private bool $stackDisponible = false;

    protected function setUp(): void
    {
        parent::setUp();
        $this->stackDisponible = true;
        Database::pdo()->exec('DELETE FROM rate_limits');
    }

    protected function tearDown(): void
    {
        // Los demás tests comparten IP y fallarían con 429
        if ($this->stackDisponible) {
            Database::pdo()->exec('DELETE FROM rate_limits');
        }
        parent::tearDown();
    }

    public function testXForwardedForFalsificadoNoEludeElLimiteDeContacto(): void
    {
        $status = [];
        for ($i = 1; $i <= 6; $i++) {
            $status[] = $this->postContacto("198.51.100.$i");
        }

        $this->assertNotContains(429, array_slice($status, 0, 5), 'Los 5 primeros no deben estar limitados');
        $this->assertSame(429, $status[5], 'El sexto debe devolver 429 pese al X-Forwarded-For distinto');
    }

    private function postContacto(string $forwardedFor): int
    {
        $ch = curl_init(self::baseUrl() . '/api/v1/contacto');
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'Content-Type: application/json',
                'X-Forwarded-For: ' . $forwardedFor,
            ],
            CURLOPT_POSTFIELDS => '{}',
        ]);
        curl_exec($ch);
        return (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    }
}
