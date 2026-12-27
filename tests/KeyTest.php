<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Crypt\Tests;

use JDZ\Crypt\Key;
use PHPUnit\Framework\TestCase;

class KeyTest extends TestCase
{
    public function testTheKeyIsReadBack(): void
    {
        $this->assertSame('my-passphrase', (new Key('my-passphrase'))->value);
        // "0" is a key: only '' is empty
        $this->assertSame('0', (new Key('0'))->value);
    }

    public function testTheKeyCannotChange(): void
    {
        $key = new Key('my-passphrase');

        $this->expectException(\Error::class);

        $key->value = 'another';
    }

    /**
     * An empty key hung the cipher before 3.0.3, and the cipher refused it until 4.0.0:
     * it is refused where it is built.
     */
    public function testAnEmptyKeyIsRefused(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('The key is empty.');

        new Key('');
    }

    /** One key: a second part never decoded what the first encoded. */
    public function testTheKeyHasOnePart(): void
    {
        $constructor = (new \ReflectionClass(Key::class))->getConstructor();

        $this->assertSame(1, $constructor?->getNumberOfParameters());
    }
}
