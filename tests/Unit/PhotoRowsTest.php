<?php

namespace Tests\Unit;

use App\Support\PhotoRows;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PhotoRowsTest extends TestCase
{
    /**
     * @return array<string, array{int, list<int>}>
     */
    public static function counts(): array
    {
        return [
            'kosong' => [0, []],
            'satu foto jadi baris lebar' => [1, [1]],
            'dua foto' => [2, [2]],
            'tiga foto' => [3, [3]],
            'empat foto' => [4, [2, 2]],
            'lima foto' => [5, [3, 2]],
            'enam foto' => [6, [3, 3]],
            'tujuh foto' => [7, [3, 2, 2]],
            'dua belas foto' => [12, [3, 2, 3, 2, 2]],
        ];
    }

    public function test_rows_can_open_with_a_pair(): void
    {
        $this->assertSame([2, 3], PhotoRows::sizes(5, 2));
        $this->assertSame([2, 2], PhotoRows::sizes(4, 2));
        $this->assertSame([2, 3, 2], PhotoRows::sizes(7, 2));
    }

    /**
     * @param  list<int>  $expected
     */
    #[DataProvider('counts')]
    public function test_rows_alternate_without_gaps(int $count, array $expected): void
    {
        $sizes = PhotoRows::sizes($count);

        $this->assertSame($expected, $sizes);
        $this->assertSame($count, array_sum($sizes));
    }
}
