<?php

namespace Tests\Unit;

use App\Support\TrustedProxies;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TrustedProxiesTest extends TestCase
{
    /**
     * @return array<string, array{value: ?string, expected: string|array<int, string>|null}>
     */
    public static function values(): array
    {
        return [
            'kosong' => ['value' => null, 'expected' => null],
            'string kosong' => ['value' => '  ', 'expected' => null],
            'hanya koma' => ['value' => ' , , ', 'expected' => null],
            'semua proxy' => ['value' => '*', 'expected' => '*'],
            'satu ip' => ['value' => '127.0.0.1', 'expected' => ['127.0.0.1']],
            'daftar' => [
                'value' => ' 127.0.0.1 , 10.0.0.0/8 , ',
                'expected' => ['127.0.0.1', '10.0.0.0/8'],
            ],
        ];
    }

    #[DataProvider('values')]
    public function test_parse_normalizes_the_environment_value(?string $value, string|array|null $expected): void
    {
        $this->assertSame($expected, TrustedProxies::parse($value));
    }
}
