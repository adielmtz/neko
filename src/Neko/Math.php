<?php declare(strict_types=1);
namespace Neko;

use ValueError;
use function is_float;
use function is_nan;
use function max;
use function min;

/**
 * Provides methods for common mathematical operations.
 */
final class Math
{
    /**
     * Returns the value clamped to the inclusive range between a minimum and maximum.
     *
     * Values are compared numerically, so ints and floats can be mixed. The result
     * is whichever argument was chosen, unchanged: `$value` if it lies within the
     * range, otherwise `$min` or `$max`. Because of this, the result's type may differ
     * from the type of `$value`. For example, `clamp(-1, 0.0, 10)` returns `0.0`
     * (a float), while `clamp(5, 0.0, 10)` returns `5` (an int).
     *
     * If `$value` is NAN, it is returned unchanged. The bounds are still validated first.
     *
     * @param int|float $value The value to clamp.
     * @param int|float $min The lower bound of the range. Must not be NAN.
     * @param int|float $max The upper bound of the range. Must not be NAN.
     *
     * @return int|float The value if it lies within the range, NAN if the value is NAN;
     *                   otherwise, the nearest bound.
     *
     * @throws ValueError If `$min` or `$max` is NAN, or if `$min` is greater than `$max`.
     */
    public static function clamp(int|float $value, int|float $min, int|float $max): int|float
    {
        if (is_float($min) && is_nan($min)) {
            throw new ValueError('Argument #2 ($min) must not be NAN');
        }

        if (is_float($max) && is_nan($max)) {
            throw new ValueError('Argument #3 ($max) must not be NAN');
        }

        if ($min > $max) {
            throw new ValueError('Argument #2 ($min) must be smaller than or equal to argument #3 ($max)');
        }

        if (is_float($value) && is_nan($value)) {
            return $value;
        }

        return max($min, min($value, $max));
    }

    /**
     * Returns the value clamped to the inclusive range between 0 and 1.
     *
     * If `$value` is NAN, it is returned unchanged.
     *
     * @param float $value The value to clamp.
     *
     * @return float The value if it lies within the range, NAN if the value is NAN;
     *               otherwise, the nearest bound (0.0 or 1.0).
     */
    public static function clamp01(float $value): float
    {
        return self::clamp($value, 0.0, 1.0);
    }

    /**
     * Static class.
     */
    private function __construct()
    {
    }
}
