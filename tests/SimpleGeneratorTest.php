<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Crypt\Tests;

use JDZ\Crypt\SimpleGenerator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SimpleGeneratorTest extends TestCase
{
    public function testDefaultKeyIs256AsciiAlphanumericCharactersOnBothHalves(): void
    {
        $key = (new SimpleGenerator())->generateKey();

        $this->assertMatchesRegularExpression('/\A[a-zA-Z0-9]{256}\z/', $key->public);
        $this->assertSame($key->public, $key->private);
    }

    public function testTwoDefaultKeysDiffer(): void
    {
        $generator = new SimpleGenerator();

        $this->assertNotSame($generator->generateKey()->public, $generator->generateKey()->public);
    }

    /**
     * @return iterable<string, array{int}>
     */
    public static function lengthProvider(): iterable
    {
        yield 'one character' => [1];
        yield 'shorter than the default' => [17];
        yield 'longer than the default' => [1000];
    }

    #[DataProvider('lengthProvider')]
    public function testSingleCharacterSaltGivesADeterministicKeyOfTheSetLength(int $length): void
    {
        $generator = new SimpleGenerator();
        $generator->setSalt('x');
        $generator->setLength($length);

        $this->assertSame(str_repeat('x', $length), $generator->generateKey()->public);
    }

    public function testKeyDrawsFromEveryCharacterOfTheSaltAndNothingElse(): void
    {
        $generator = new SimpleGenerator();
        $generator->setSalt('ab');
        $generator->setLength(500);

        $public = $generator->generateKey()->public;

        $this->assertMatchesRegularExpression('/\A[ab]{500}\z/', $public);
        // both ends of the salt are drawn (a one-letter key has a 2^-499 chance)
        $this->assertStringContainsString('a', $public);
        $this->assertStringContainsString('b', $public);
    }

    /**
     * An empty salt used to be accepted, and generateKey() then threw a bare
     * ValueError from random_int(0, -1). It is refused where it is set, as a
     * length below 1 is.
     */
    public function testAnEmptySaltIsRefused(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('The salt must not be empty.');

        (new SimpleGenerator())->setSalt('');
    }

    /**
     * The salt was indexed byte by byte, so a multibyte alphabet gave a key of
     * broken characters. A UTF-8 salt is drawn character by character.
     */
    public function testAMultibyteSaltGivesWholeCharacters(): void
    {
        $generator = new SimpleGenerator();
        $generator->setSalt('éà€');
        $generator->setLength(60);

        $public = $generator->generateKey()->public;

        $this->assertTrue(\mb_check_encoding($public, 'UTF-8'));
        $this->assertMatchesRegularExpression('/\A[éà€]{60}\z/u', $public);
    }

    public function testASaltThatIsNotUtf8IsStillDrawnByteByByte(): void
    {
        $generator = new SimpleGenerator();
        $generator->setSalt("\xFF\xFE");
        $generator->setLength(40);

        $this->assertMatchesRegularExpression('/\A[\xFF\xFE]{40}\z/', $generator->generateKey()->public);
    }

    /**
     * A length below 1 used to produce Key(''), which then hung the cipher.
     *
     * @return iterable<string, array{int}>
     */
    public static function invalidLengthProvider(): iterable
    {
        yield 'zero' => [0];
        yield 'negative' => [-5];
    }

    #[DataProvider('invalidLengthProvider')]
    public function testALengthBelowOneIsRefused(int $length): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('The key length must be at least 1.');

        (new SimpleGenerator())->setLength($length);
    }

    /**
     * D23: the keys came from mt_rand(), whose sequence anyone can replay from
     * its seed. A CSPRNG does not follow mt_srand().
     */
    public function testTheKeyDoesNotFollowTheMtRandSeed(): void
    {
        $generator = new SimpleGenerator();
        $generator->setLength(32);

        \mt_srand(42);
        $first = $generator->generateKey()->public;
        \mt_srand(42);
        $second = $generator->generateKey()->public;

        $this->assertNotSame($first, $second);
    }
}
