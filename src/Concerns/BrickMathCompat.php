<?php

namespace O21\Numeric\Concerns;

use Brick\Math\BigNumber;
use Brick\Math\RoundingMode;

/**
 * Smooths over API differences between the supported brick/math versions.
 *
 * @internal
 */
trait BrickMathCompat
{
    /**
     * strippedOfTrailingZeros() was added in 0.14.4, stripTrailingZeros() was removed in 0.15.
     */
    private static function stripTrailingZeros(BigNumber $value): BigNumber
    {
        foreach (['strippedOfTrailingZeros', 'stripTrailingZeros'] as $method) {
            if (method_exists($value, $method)) {
                return $value->$method();
            }
        }

        return $value;
    }

    /**
     * Older versions only have upper case names (CEILING), 0.15+ only pascal case ones (Ceiling).
     */
    private static function roundingMode(string $name): int|RoundingMode
    {
        $constant = RoundingMode::class.'::'.$name;

        return defined($constant)
            ? constant($constant)
            : constant(RoundingMode::class.'::'.strtoupper($name));
    }
}
