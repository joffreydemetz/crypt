<?php

/**
 * Example: Performance Benchmark
 * 
 * This example times SimpleCipher with keys of different lengths: the
 * passphrase, its md5() and sha1() (what the deprecated hash-named ciphers'
 * examples used to do), and a generated 256-character key.
 */

require_once realpath(__DIR__ . '/../vendor/autoload.php');

use JDZ\Crypt\Crypt;
use JDZ\Crypt\SimpleCipher;
use JDZ\Crypt\SimpleGenerator;
use JDZ\Crypt\Key;

/**
 * Benchmark the cipher with one key
 */
function benchmarkCipher(string $name, $cipher, Key $key, string $text, int $iterations): array
{
    $crypt = new Crypt($cipher, $key);
    
    // Warmup
    $crypt->encrypt($text);
    $crypt->decrypt($crypt->encrypt($text));
    
    // Benchmark encryption
    $startEncrypt = microtime(true);
    for ($i = 0; $i < $iterations; $i++) {
        $encrypted = $crypt->encrypt($text);
    }
    $encryptTime = microtime(true) - $startEncrypt;
    
    // Benchmark decryption
    $startDecrypt = microtime(true);
    for ($i = 0; $i < $iterations; $i++) {
        $crypt->decrypt($encrypted);
    }
    $decryptTime = microtime(true) - $startDecrypt;
    
    $totalTime = $encryptTime + $decryptTime;
    
    return [
        'name' => $name,
        'encrypt' => $encryptTime,
        'decrypt' => $decryptTime,
        'total' => $totalTime,
        'ops_per_sec' => $iterations / $totalTime,
    ];
}

/**
 * Format time in appropriate unit
 */
function formatTime(float $seconds): string
{
    if ($seconds < 0.001) {
        return number_format($seconds * 1000000, 2) . ' μs';
    } elseif ($seconds < 1) {
        return number_format($seconds * 1000, 2) . ' ms';
    } else {
        return number_format($seconds, 3) . ' s';
    }
}

try {
    echo "Performance Benchmark\n";
    echo str_repeat('=', 70) . "\n\n";
    
    $iterations = 10000;
    $passphrase = 'benchmark-passphrase-123';
    $generated = (new SimpleGenerator())->generateKey()->public;
    
    // Test with different text sizes
    $testCases = [
        'Short' => 'Hello',
        'Medium' => str_repeat('This is a test message. ', 10),
        'Long' => str_repeat('Lorem ipsum dolor sit amet, consectetur adipiscing elit. ', 50),
    ];
    
    foreach ($testCases as $size => $text) {
        echo "{$size} text (" . strlen($text) . " bytes)\n";
        echo str_repeat('-', 70) . "\n";
        
        $results = [];
        
        // One cipher, four keys
        foreach ([
            'passphrase' => $passphrase,
            'md5 (32)' => md5($passphrase),
            'sha1 (40)' => sha1($passphrase),
            'generated (256)' => $generated,
        ] as $name => $value) {
            $results[] = benchmarkCipher($name, new SimpleCipher(), new Key($value), $text, $iterations);
        }

        // Sort by total time (fastest first)
        usort($results, fn($a, $b) => $a['total'] <=> $b['total']);
        
        // Display results
        foreach ($results as $i => $result) {
            $medal = ['🥇', '🥈', '🥉'][$i] ?? '  ';
            $percent = $i === 0 ? '100%' : number_format(($results[0]['total'] / $result['total']) * 100, 1) . '%';
            
            echo sprintf(
                "%s %-15s | Encrypt: %10s | Decrypt: %10s | Total: %10s | Speed: %s\n",
                $medal,
                $result['name'],
                formatTime($result['encrypt']),
                formatTime($result['decrypt']),
                formatTime($result['total']),
                $percent
            );
        }
        
        echo "\nOperations per second:\n";
        foreach ($results as $result) {
            echo sprintf(
                "  %-15s: %s ops/sec\n",
                $result['name'],
                number_format($result['ops_per_sec'], 0)
            );
        }
        
        echo "\n";
    }
    
    echo str_repeat('=', 70) . "\n";
    echo "Iterations per test: " . number_format($iterations) . "\n\n";
    
    echo "Summary:\n";
    echo "- One cipher (a repeating-key XOR); only the key changes\n";
    echo "- The key is repeated to the input's length, so its own length barely matters\n";
    echo "- The md5 / sha1 keys are computed here, before the Key: the cipher hashes nothing\n";
    echo "- For most use cases, the difference is negligible\n";
    
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
    exit(1);
}

exit(0);
