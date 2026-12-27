<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Crypt;

/**
 * One cipher and one key: encrypt() and decrypt() with both.
 *
 * The cipher obfuscates, it does not encrypt: a repeating-key XOR, hex-encoded.
 * Not for anything that must stay confidential (see the README).
 */
final readonly class Crypt
{
    public function __construct(
        private CipherInterface $cipher,
        private Key $key,
    ) {}

    /**
     * @throws \InvalidArgumentException on an input that is not the cipher's hex
     */
    public function decrypt(string $data): string
    {
        return $this->cipher->decrypt($data, $this->key);
    }

    public function encrypt(string $data): string
    {
        return $this->cipher->encrypt($data, $this->key);
    }
}
