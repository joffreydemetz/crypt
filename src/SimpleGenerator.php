<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Crypt;

/**
 * Draws a random key from an alphabet (the "salt": nothing is salted) with
 * random_int(): 256 characters of [a-zA-Z0-9] unless told otherwise.
 */
final class SimpleGenerator implements GeneratorInterface
{
    private int $length = 256;

    private string $salt = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

    /**
     * How many characters the key has.
     *
     * @throws \InvalidArgumentException below 1
     */
    public function setLength(int $length): static
    {
        if ($length < 1) {
            throw new \InvalidArgumentException('The key length must be at least 1.');
        }

        $this->length = $length;

        return $this;
    }

    /**
     * The alphabet the key is drawn from. A UTF-8 string is drawn character by
     * character, any other string byte by byte.
     *
     * @throws \InvalidArgumentException on an empty string
     */
    public function setSalt(string $salt): static
    {
        if ('' === $salt) {
            throw new \InvalidArgumentException('The salt must not be empty.');
        }

        $this->salt = $salt;

        return $this;
    }

    public function generateKey(): Key
    {
        // whole characters from a UTF-8 salt, bytes from any other
        $chars = \preg_split('//u', $this->salt, -1, \PREG_SPLIT_NO_EMPTY);
        if (false === $chars) {
            $chars = \str_split($this->salt);
        }
        $last = \count($chars) - 1;

        $key = '';
        for ($i = 0; $i < $this->length; $i++) {
            $key .= $chars[\random_int(0, $last)];
        }

        return new Key($key);
    }
}
