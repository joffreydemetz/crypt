<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Crypt;

/**
 * The key a cipher XORs with, the same to encrypt and to decrypt. It cannot change
 * once built.
 */
final readonly class Key
{
    /**
     * @param string $value the key
     *
     * @throws \InvalidArgumentException on an empty key
     */
    public function __construct(public string $value)
    {
        if ('' === $value) {
            throw new \InvalidArgumentException('The key is empty.');
        }
    }
}
