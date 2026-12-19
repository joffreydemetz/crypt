<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Crypt;

use JDZ\Crypt\GeneratorInterface;
use JDZ\Crypt\Key;

/**
 * Draws a random key from an alphabet (the "salt": nothing is salted) with
 * random_int(): 256 characters of [a-zA-Z0-9] unless told otherwise.
 */
class SimpleGenerator implements GeneratorInterface
{
    private const DEFAULT_LENGTH = 256;
    private const DEFAULT_SALT = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

    protected int $length = self::DEFAULT_LENGTH;
    protected string $salt = self::DEFAULT_SALT;

    /**
     * How many characters the key has.
     *
     * @throws \InvalidArgumentException below 1
     */
    public function setLength(int $length): void
    {
        if ($length < 1) {
            throw new \InvalidArgumentException('The key length must be at least 1.');
        }

        $this->length = $length;
    }

    /**
     * The alphabet the key is drawn from. A UTF-8 string is drawn character by
     * character, any other string byte by byte.
     *
     * @throws \InvalidArgumentException on an empty string
     */
    public function setSalt(string $salt): void
    {
        if ('' === $salt) {
            throw new \InvalidArgumentException('The salt must not be empty.');
        }

        $this->salt = $salt;
    }

    /**
     * A new key, the same on both parts.
     */
    public function generateKey(): Key
    {
        return new Key($this->generatePublicKey());
    }

    protected function generatePublicKey(): string
    {
        // whole characters from a UTF-8 salt (it used to be indexed byte by
        // byte, which broke a multibyte alphabet), bytes from any other
        $chars = \preg_split('//u', $this->salt, -1, \PREG_SPLIT_NO_EMPTY);
        if (false === $chars) {
            $chars = \str_split($this->salt);
        }
        $last = \count($chars) - 1;

        $key = '';
        for ($i = 0; $i < $this->length; $i++) {
            // a CSPRNG: mt_rand() is replayable from its seed (D23)
            $key .= $chars[\random_int(0, $last)];
        }

        return $key;
    }
}
