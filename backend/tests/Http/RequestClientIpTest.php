<?php

declare(strict_types=1);

namespace Tests\Http;

use App\Http\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RequestClientIpTest extends TestCase
{
    /**
     * @param array<string,string> $server
     * @param list<string> $trusted
     */
    #[DataProvider('casos')]
    public function testClientIp(array $server, array $trusted, string $esperada): void
    {
        $this->assertSame($esperada, Request::clientIp($server, $trusted));
    }

    /** @return array<string, array{0: array<string,string>, 1: list<string>, 2: string}> */
    public static function casos(): array
    {
        $red = ['172.18.0.0/16'];

        return [
            'remoto no confiable ignora XFF' => [
                ['REMOTE_ADDR' => '203.0.113.7', 'HTTP_X_FORWARDED_FOR' => '1.2.3.4'], [], '203.0.113.7',
            ],
            'proxy confiable usa XFF' => [
                ['REMOTE_ADDR' => '172.18.0.5', 'HTTP_X_FORWARDED_FOR' => '1.2.3.4'], $red, '1.2.3.4',
            ],
            'XFF falsificado a la izquierda se ignora' => [
                ['REMOTE_ADDR' => '172.18.0.5', 'HTTP_X_FORWARDED_FOR' => '9.9.9.9, 1.2.3.4'], $red, '1.2.3.4',
            ],
            'salta proxies confiables de la derecha' => [
                ['REMOTE_ADDR' => '172.18.0.5', 'HTTP_X_FORWARDED_FOR' => '1.2.3.4, 172.18.0.9'], $red, '1.2.3.4',
            ],
            'descarta basura' => [
                ['REMOTE_ADDR' => '172.18.0.5', 'HTTP_X_FORWARDED_FOR' => 'basura, 1.2.3.4'], $red, '1.2.3.4',
            ],
            'solo basura vuelve a REMOTE_ADDR' => [
                ['REMOTE_ADDR' => '172.18.0.5', 'HTTP_X_FORWARDED_FOR' => 'basura'], $red, '172.18.0.5',
            ],
            'sin cabecera' => [
                ['REMOTE_ADDR' => '172.18.0.5'], $red, '172.18.0.5',
            ],
            'IP exacta de confianza' => [
                ['REMOTE_ADDR' => '10.0.0.1', 'HTTP_X_FORWARDED_FOR' => '1.2.3.4'], ['10.0.0.1'], '1.2.3.4',
            ],
            'proxy IPv6 en rango' => [
                ['REMOTE_ADDR' => '2001:db8::1', 'HTTP_X_FORWARDED_FOR' => '1.2.3.4'], ['2001:db8::/32'], '1.2.3.4',
            ],
            'sin REMOTE_ADDR' => [
                [], [], '0.0.0.0',
            ],
            'entrada de configuración inválida se ignora' => [
                ['REMOTE_ADDR' => '203.0.113.7'], ['no-es-un-cidr'], '203.0.113.7',
            ],
        ];
    }
}
