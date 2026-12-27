<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Crypt;

use JDZ\Crypt\Key;

/**
 * Turns a string into its ciphertext and back with a Key.
 */
interface CipherInterface
{
    /**
     * @throws \InvalidArgumentException on an empty key
     */
    public function encrypt(string $decrypted, Key $key): string;

    /**
     * @throws \InvalidArgumentException on an empty key or an input that is not
     *                                   a ciphertext
     */
    public function decrypt(string $encrypted, Key $key): string;
}
