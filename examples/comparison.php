<?php

/**
 * Example: what changes the ciphertext
 *
 * There is one cipher, SimpleCipher (a repeating-key XOR). What changes the
 * output is the key: the passphrase itself, or a hash of it that you compute
 * before building the Key. The deprecated Md5Cipher / Sha1Cipher never hashed
 * anything; hashing the key is up to you.
 */

require_once realpath(__DIR__ . '/../vendor/autoload.php');

use JDZ\Crypt\Crypt;
use JDZ\Crypt\SimpleCipher;
use JDZ\Crypt\Key;

try {
    $text = 'Secret message';
    $passphrase = 'my-password-123';

    echo "Key comparison (one cipher: SimpleCipher)\n";
    echo str_repeat('=', 60) . "\n";
    echo "Original text: {$text}\n";
    echo "Passphrase: {$passphrase}\n";
    echo str_repeat('=', 60) . "\n\n";

    $keys = [
        'passphrase as it is' => $passphrase,
        'md5() of the passphrase (32 hex characters)' => md5($passphrase),
        'sha1() of the passphrase (40 hex characters)' => sha1($passphrase),
    ];

    $outputs = [];
    $n = 0;
    foreach ($keys as $label => $value) {
        $n++;
        echo "{$n}. Key: {$label}\n";
        echo str_repeat('-', 60) . "\n";

        $crypt = new Crypt(new SimpleCipher(), new Key($value));
        $encrypted = $crypt->encrypt($text);
        $decrypted = $crypt->decrypt($encrypted);
        $outputs[$label] = $encrypted;

        echo "Encrypted: {$encrypted}\n";
        echo "Decrypted: {$decrypted}\n";
        echo "Match: " . ($text === $decrypted ? 'YES' : 'NO') . "\n\n";
    }

    echo "Comparison\n";
    echo str_repeat('-', 60) . "\n";
    echo "Same cipher, three keys, three ciphertexts:\n";
    foreach ($outputs as $label => $encrypted) {
        echo "  - " . str_pad($label, 46) . (strlen($encrypted) > 30 ? substr($encrypted, 0, 30) . '...' : $encrypted) . "\n";
    }
    echo "\nA hashed key is longer but draws from 16 characters only; none of these\n";
    echo "is encryption. Use sodium_crypto_secretbox() for a real secret.\n";
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
    exit(1);
}

exit(0);
