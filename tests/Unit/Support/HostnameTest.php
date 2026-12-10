<?php

namespace Tests\Unit\Support;

use App\Support\Hostname;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class HostnameTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function rawAndNormalizedHosts(): array
    {
        return [
            'uppercase' => ['Loja.Exemplo.COM', 'loja.exemplo.com'],
            'port' => ['loja.exemplo.com:8010', 'loja.exemplo.com'],
            'trailing dot' => ['loja.exemplo.com.', 'loja.exemplo.com'],
            'surrounding spaces' => ['  loja.exemplo.com  ', 'loja.exemplo.com'],
            'pasted url' => ['https://Loja.Exemplo.com:8443/oferta?utm=x', 'loja.exemplo.com'],
            'path without scheme' => ['loja.exemplo.com/oferta', 'loja.exemplo.com'],
            'idn' => ['München.de', 'xn--mnchen-3ya.de'],
        ];
    }

    #[DataProvider('rawAndNormalizedHosts')]
    public function test_normalizes_hosts(string $raw, string $expected): void
    {
        $this->assertSame($expected, Hostname::normalize($raw));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidHosts(): array
    {
        return [
            'single label' => ['localhost'],
            'ipv4' => ['192.168.0.10'],
            'spaces' => ['minha loja.com'],
            'leading hyphen' => ['-loja.exemplo.com'],
            'underscore' => ['loja_exemplo.com'],
            'numeric tld' => ['loja.123'],
            'empty label' => ['loja..com'],
            'label too long' => [str_repeat('a', 64).'.com'],
            'empty' => [''],
        ];
    }

    #[DataProvider('invalidHosts')]
    public function test_rejects_invalid_hosts(string $host): void
    {
        $this->assertFalse(Hostname::isValid($host));
    }

    public function test_accepts_regular_and_punycode_hosts(): void
    {
        $this->assertTrue(Hostname::isValid('loja.exemplo.com.br'));
        $this->assertTrue(Hostname::isValid('xn--mnchen-3ya.de'));
    }
}
