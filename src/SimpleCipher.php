<?php

declare(strict_types=1);

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Crypt;

/**
 * A repeating-key XOR, hex-encoded: each byte of the input XORed with the key
 * repeated to the input's length, written as two upper-case hex digits (a high
 * nibble of zero is written as a space). Obfuscation, not encryption.
 */
final class SimpleCipher implements CipherInterface
{
    public function encrypt(string $decrypted, Key $key): string
    {
        $bytes = self::mask($decrypted, $key);

        $encrypted = '';
        for ($i = 0, $length = \strlen($bytes); $i < $length; $i++) {
            // the stored format: a byte below 16 is ' A', not '0A'
            $encrypted .= \sprintf('%2X', \ord($bytes[$i]));
        }

        return $encrypted;
    }

    /**
     * Reads two hex digits per byte, upper or lower case; the high one may be the
     * space encrypt() writes for a zero.
     *
     * @throws \InvalidArgumentException on an odd length or a character that is not hex
     */
    public function decrypt(string $encrypted, Key $key): string
    {
        // whole pairs only: a space may start a pair, never end it
        if (1 !== \preg_match('/\A(?:[ 0-9A-Fa-f][0-9A-Fa-f])*+\z/', $encrypted)) {
            throw new \InvalidArgumentException('The input is not a valid ciphertext.');
        }

        return self::mask((string) \hex2bin(\strtr($encrypted, ' ', '0')), $key);
    }

    /** Each byte of $data XORed with the key, repeated as many times as it takes. */
    private static function mask(string $data, Key $key): string
    {
        return $data ^ \str_pad('', \strlen($data), $key->value);
    }
}
