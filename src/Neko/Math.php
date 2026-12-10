<?php declare(strict_types=1);
namespace Neko;

use InvalidArgumentException;
use function intdiv;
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
     * @param int|float $value The value to clamp.
     * @param int|float $min The lower bound of the range.
     * @param int|float $max The upper bound of the range.
     *
     * @return int|float The value if it lies within the range; otherwise, the nearest bound.
     *
     * @throws InvalidArgumentException If the minimum value is greater than the maximum.
     */
    public static function clamp(int|float $value, int|float $min, int|float $max): int|float
    {
        if ($min > $max) {
            throw new InvalidArgumentException("Minimum value '$min' cannot be greater than the maximum value '$max'");
        }

        return max($min, min($value, $max));
    }

    /**
     * Returns the value clamped to the inclusive range between 0 and 1.
     *
     * @param float $value The value to clamp.
     *
     * @return float The value if it lies within the range; otherwise, the nearest bound.
     */
    public static function clamp01(float $value): float
    {
        return Math::clamp($value, 0.0, 1.0);
    }

    /**
     * Returns the quotient of two integers and passes back the remainder.
     *
     * @param int $a The dividend.
     * @param int $b The divisor.
     * @param int|null $remainder [out] Receives the remainder of the division, which has the sign of the dividend.
     *
     * @return int The quotient, truncated toward zero.
     *
     * @throws \ArithmeticError If the dividend is `PHP_INT_MIN` and the divisor is -1.
     * @throws \DivisionByZeroError If the divisor is zero.
     */
    public static function divRem(int $a, int $b, ?int &$remainder): int
    {
        $quotient = intdiv($a, $b);
        $remainder = $a % $b;
        return $quotient;
    }

    /**
     * Static class.
     */
    private function __construct()
    {
    }
}
