<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Crypt;

/**
 * Turns a string into its ciphertext and back with a Key.
 */
interface CipherInterface
{
    public function encrypt(string $decrypted, Key $key): string;

    /**
     * @throws \InvalidArgumentException on an input that is not a ciphertext
     */
    public function decrypt(string $encrypted, Key $key): string;
}
