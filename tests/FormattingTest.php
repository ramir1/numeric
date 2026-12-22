<?php

namespace O21\Numeric\Tests;

use Brick\Math\RoundingMode;
use PHPUnit\Framework\TestCase;

use function O21\Numeric\Helpers\num;

class FormattingTest extends TestCase
{
    private const LONG_FLOAT = 0.0000000000025;

    public function testPositive(): void
    {
        $num = num(-self::LONG_FLOAT);

        $this->assertEquals('-0.0000000000025', $num->get());
        $this->assertEquals('0.0000000000025', $num->positive());
    }

    public function testNegative(): void
    {
        $num = num(self::LONG_FLOAT);

        $this->assertEquals('0.0000000000025', $num->get());
        $this->assertEquals('-0.0000000000025', $num->negative());
    }

    public function testScale(): void
    {
        $num = num(self::LONG_FLOAT);

        $this->assertEquals('0.0000000000025', $num->get());
        $this->assertEquals(
            '0.000000000',
            $num->scale(9, $this->roundDown())
                ->get(raw: true)
        );
    }

    public function testScaleWithoutRoundingMode(): void
    {
        $num = num(self::LONG_FLOAT);

        $this->assertEquals('0.0000000000025', $num->get());
        $this->assertEquals(
            '0.000000000',
            $num->scale(9)
                ->get(raw: true)
        );
    }

    public function testScaleRoundsDownByDefault(): void
    {
        $this->assertEquals('1.2', num('1.25')->scale(1)->get());
        $this->assertEquals('-1.3', num('-1.25')->scale(1)->get());
    }

    public function testTrailingZeros(): void
    {
        $num = num('1.500');

        $this->assertSame('1.5', $num->get());
        $this->assertSame('1.500', $num->get(raw: true));
        $this->assertSame('1.5', $num->positive());
        $this->assertSame('-1.5', $num->negative());
    }

    private function roundDown(): int|RoundingMode
    {
        // DOWN before brick/math 0.14.2, Down since then
        return defined(RoundingMode::class.'::Down')
            ? RoundingMode::Down
            : RoundingMode::DOWN;
    }
}
