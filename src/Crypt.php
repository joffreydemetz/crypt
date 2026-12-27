<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Crypt;

use JDZ\Crypt\CipherInterface;
use JDZ\Crypt\Key;

/**
 * One cipher and one key: encrypt() and decrypt() with both.
 *
 * The ciphers obfuscate, they do not encrypt: a repeating-key XOR, hex-encoded.
 * Not for anything that must stay confidential (see the README).
 */
class Crypt
{
    protected CipherInterface $cipher;
    protected Key $key;

    public function __construct(CipherInterface $cipher, Key $key)
    {
        $this->cipher = $cipher;
        $this->key = $key;
    }

    /**
     * @throws \InvalidArgumentException on an empty key or an input that is not
     *                                   the cipher's hex
     */
    public function decrypt(string $data): string
    {
        return $this->cipher->decrypt($data, $this->key);
    }

    /**
     * @throws \InvalidArgumentException on an empty key
     */
    public function encrypt(string $data): string
    {
        return $this->cipher->encrypt($data, $this->key);
    }
}
