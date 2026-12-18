<?php declare(strict_types=1);
namespace Neko\Tests;

use Neko\Math;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ValueError;
use const INF;
use const NAN;
use const PHP_INT_MAX;
use const PHP_INT_MIN;

#[CoversClass(Math::class)]
final class MathTest extends TestCase
{
#region clamp()
    public static function clampProvider(): iterable
    {
        // Integers
        yield 'int within range' => [5, 0, 10, 5];
        yield 'int below range' => [-5, 0, 10, 0];
        yield 'int above range' => [15, 0, 10, 10];
        yield 'int equal to min' => [0, 0, 10, 0];
        yield 'int equal to max' => [10, 0, 10, 10];
        yield 'int negative range' => [-15, -10, -5, -10];
        yield 'int min equals max' => [7, 3, 3, 3];
        yield 'int extreme values' => [PHP_INT_MIN, PHP_INT_MIN + 1, PHP_INT_MAX, PHP_INT_MIN + 1];

        // Floats
        yield 'float within range' => [0.5, 0.0, 1.0, 0.5];
        yield 'float below range' => [-0.5, 0.0, 1.0, 0.0];
        yield 'float above range' => [1.5, 0.0, 1.0, 1.0];
        yield 'float negative range' => [-2.5, -2.0, -1.0, -2.0];

        // Infinities
        yield 'INF clamped to max' => [INF, 0.0, 1.0, 1.0];
        yield '-INF clamped to min' => [-INF, 0.0, 1.0, 0.0];
        yield 'infinite bounds' => [42, -INF, INF, 42];
        yield 'INF within infinite bounds' => [INF, -INF, INF, INF];

        // Mixed types: the chosen argument is returned unchanged, with its own type
        yield 'int value, float bounds, within' => [5, 0.0, 10.0, 5];
        yield 'int value, float bounds, below' => [-1, 0.0, 10.0, 0.0];
        yield 'float value, int bounds, within' => [5.5, 0, 10, 5.5];
        yield 'float value, int bounds, above' => [10.5, 0, 10, 10];
    }

    #[DataProvider('clampProvider')]
    public function testClamp(int|float $value, int|float $min, int|float $max, int|float $expected): void
    {
        self::assertSame($expected, Math::clamp($value, $min, $max));
    }

    public function testClampReturnsNanWhenValueIsNan(): void
    {
        self::assertNan(Math::clamp(NAN, 0, 10));
        self::assertNan(Math::clamp(NAN, 0.0, 1.0));
        self::assertNan(Math::clamp(NAN, -INF, INF));
    }

    public function testClampThrowsWhenMinIsNan(): void
    {
        $this->expectException(ValueError::class);
        $this->expectExceptionMessageIs('Argument #2 ($min) must not be NAN');

        Math::clamp(5, NAN, 10);
    }

    public function testClampThrowsWhenMaxIsNan(): void
    {
        $this->expectException(ValueError::class);
        $this->expectExceptionMessageIs('Argument #3 ($max) must not be NAN');

        Math::clamp(5, 0, NAN);
    }

    public function testClampThrowsWhenMinIsGreaterThanMax(): void
    {
        $this->expectException(ValueError::class);
        $this->expectExceptionMessageIs('Argument #2 ($min) must be smaller than or equal to argument #3 ($max)');

        Math::clamp(5, 10, 0);
    }

    public function testClampThrowsWhenMinIsGreaterThanMaxWithMixedTypes(): void
    {
        $this->expectException(ValueError::class);

        Math::clamp(5, 1.5, 1);
    }

    public function testClampValidatesBoundsBeforeHandlingNanValue(): void
    {
        $this->expectException(ValueError::class);

        Math::clamp(NAN, 10, 0);
    }
#endregion

#region clamp01()
    public static function clamp01Provider(): iterable
    {
        yield 'within range' => [0.5, 0.5];
        yield 'zero' => [0.0, 0.0];
        yield 'one' => [1.0, 1.0];
        yield 'below range' => [-0.1, 0.0];
        yield 'above range' => [1.1, 1.0];
        yield 'large negative' => [-1e300, 0.0];
        yield 'large positive' => [1e300, 1.0];
        yield 'INF' => [INF, 1.0];
        yield '-INF' => [-INF, 0.0];
        yield 'smallest positive float' => [5e-324, 5e-324];
    }

    #[DataProvider('clamp01Provider')]
    public function testClamp01(float $value, float $expected): void
    {
        self::assertSame($expected, Math::clamp01($value));
    }

    public function testClamp01ReturnsNanWhenValueIsNan(): void
    {
        self::assertNan(Math::clamp01(NAN));
    }

    public function testClamp01AlwaysReturnsFloatForIntArgument(): void
    {
        // Ints are widened to float on the way in, even under strict_types.
        self::assertSame(1.0, Math::clamp01(1));
        self::assertSame(0.0, Math::clamp01(0));
        self::assertSame(1.0, Math::clamp01(5));
        self::assertSame(0.0, Math::clamp01(-5));
    }
#endregion
}
