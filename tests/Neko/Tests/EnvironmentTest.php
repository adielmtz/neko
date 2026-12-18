<?php declare(strict_types=1);
namespace Neko\Tests;

use Neko\Environment;
use Override;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use function array_key_exists;
use function getenv;
use function in_array;
use function putenv;
use const PHP_OS_FAMILY;

#[CoversClass(Environment::class)]
final class EnvironmentTest extends TestCase
{
    /**
     * Original values of the variables changed by a test, restored in tearDown().
     * A value of false means the variable was not defined.
     *
     * @var array<string, string|false>
     */
    private array $saved = [];

    #[Override]
    protected function tearDown(): void
    {
        foreach ($this->saved as $name => $value) {
            putenv($value === false ? $name : "$name=$value");
        }

        $this->saved = [];
    }

    /**
     * Sets a variable for the duration of the current test. A null value undefines it.
     */
    private function setVar(string $name, ?string $value): void
    {
        if (!array_key_exists($name, $this->saved)) {
            $this->saved[$name] = getenv($name);
        }

        putenv($value === null ? $name : "$name=$value");
    }

    private function requireUnix(): void
    {
        if (!Environment::IS_UNIX) {
            $this->markTestSkipped('Requires a Unix-like platform.');
        }
    }

    private function requireWindows(): void
    {
        if (!Environment::IS_WINDOWS) {
            $this->markTestSkipped('Requires a Windows platform.');
        }
    }

#region platform tests
    public function testPlatformConstantsMatchOsFamily(): void
    {
        self::assertSame(Environment::IS_WINDOWS, PHP_OS_FAMILY === 'Windows');
        self::assertSame(
            Environment::IS_UNIX,
            in_array(PHP_OS_FAMILY, ['Linux', 'Darwin', 'BSD', 'Solaris'], strict: true),
        );
    }

    public function testPlatformConstantsAreMutuallyExclusive(): void
    {
        self::assertFalse(Environment::IS_WINDOWS && Environment::IS_UNIX);
    }
#endregion

#region var()
    public function testVarReturnsDefinedValue(): void
    {
        $this->setVar('NEKO_TEST_VAR', 'hello world');
        self::assertSame('hello world', Environment::var('NEKO_TEST_VAR'));
    }

    public function testVarIgnoresFallbackWhenDefined(): void
    {
        $this->setVar('NEKO_TEST_VAR', 'hello world');
        self::assertSame('hello world', Environment::var('NEKO_TEST_VAR', 'fallback'));
    }

    public function testVarReturnsNullWhenUndefined(): void
    {
        $this->setVar('NEKO_TEST_VAR', null);
        self::assertNull(Environment::var('NEKO_TEST_VAR'));
    }

    public function testVarReturnsFallbackWhenUndefined(): void
    {
        $this->setVar('NEKO_TEST_VAR', null);
        self::assertSame('fallback', Environment::var('NEKO_TEST_VAR', 'fallback'));
    }

    public function testVarTreatsEmptyValueAsUndefined(): void
    {
        $this->setVar('NEKO_TEST_VAR', '');
        self::assertNull(Environment::var('NEKO_TEST_VAR'));
        self::assertSame('fallback', Environment::var('NEKO_TEST_VAR', 'fallback'));
    }
#endregion

#region vars()
    public function testVarsIncludesDefinedVariable(): void
    {
        $this->setVar('NEKO_TEST_VARS', 'value');
        $vars = Environment::vars();
        self::assertArrayHasKey('NEKO_TEST_VARS', $vars);
        self::assertSame('value', $vars['NEKO_TEST_VARS']);
    }

    public function testVarsOmitsEmptyVariable(): void
    {
        $this->setVar('NEKO_TEST_VARS', '');
        self::assertArrayNotHasKey('NEKO_TEST_VARS', Environment::vars());
    }

    public function testVarsOmitsUndefinedVariable(): void
    {
        $this->setVar('NEKO_TEST_VARS', null);
        self::assertArrayNotHasKey('NEKO_TEST_VARS', Environment::vars());
    }

    public function testVarsContainsOnlyNonEmptyStrings(): void
    {
        $this->setVar('NEKO_TEST_VARS', '');
        foreach (Environment::vars() as $name => $value) {
            self::assertIsString($name);
            self::assertIsString($value);
            self::assertNotSame('', $value);
        }
    }

    public function testVarsAgreesWithVar(): void
    {
        $this->setVar('NEKO_TEST_VARS', 'value');
        foreach (Environment::vars() as $name => $value) {
            self::assertSame($value, Environment::var($name), "Mismatch for $name");
        }
    }
#endregion
}
