# Crypt
Repeating-key XOR obfuscation, hex-encoded.

> **Not for real secrets.** The ciphers are a repeating-key XOR, hex-encoded.
> They obfuscate a value; they do not protect it against an attacker. Use
> `sodium_crypto_secretbox()` or `openssl_encrypt()` for anything that must
> stay confidential.

## Installation
To install the package, you can use Composer:

```bash
composer require jdz/crypt
```

## Requirements
- PHP 8.2 or higher (tested on 8.2 to 8.6)
- Composer for dependency management

## Usage

### Basic Example

```php
use JDZ\Crypt\Crypt;
use JDZ\Crypt\SimpleCipher;
use JDZ\Crypt\Key;

// Create a key
$key = new Key('my-secret-passphrase');

// Create cipher and crypt instances
$cipher = new SimpleCipher();
$crypt = new Crypt($cipher, $key);

// Encrypt
$originalText = 'Secret message';
$encrypted = $crypt->encrypt($originalText);

// Decrypt
$decrypted = $crypt->decrypt($encrypted);

echo $decrypted; // Output: Secret message
```

### Available Ciphers

The library provides three cipher implementations:

1. **SimpleCipher** - Uses the passphrase directly as the encryption key
2. **Md5Cipher** - *deprecated since 3.1.0*: an alias of `SimpleCipher`, nothing is hashed
3. **Sha1Cipher** - *deprecated since 3.1.0*: an alias of `SimpleCipher`, nothing is hashed

All ciphers use XOR-based encryption and extend from `SimpleCipher`. The two hash-named
ciphers never hashed anything; they are kept so that whatever was stored with them decodes the
same, and are removed in 4.0.0 (see [UPGRADE.md](UPGRADE.md)) — use `SimpleCipher`, and hash
the key yourself if you want a hashed key.

`decrypt()` is strict about its input: two hex digits per byte, upper or lower case (the
high nibble of a byte below 16 may be a space, which is what `encrypt()` writes). Anything
else — an odd length, a non-hex character, a tampered cookie — throws an
`\InvalidArgumentException`; it used to decode to garbage. Catch it where the ciphertext
comes from a visitor.

### Key Generation

`SimpleGenerator` draws a random key with `random_int()`: 256 characters of `[a-zA-Z0-9]` by
default.

```php
use JDZ\Crypt\SimpleGenerator;

$generator = new SimpleGenerator();
$key = $generator->generateKey();

// A shorter key, from another alphabet
$generator->setLength(32);         // at least 1
$generator->setSalt('0123456789'); // the alphabet the key is drawn from (not empty)
$key = $generator->generateKey();
```

The "salt" is the alphabet, nothing is salted. A UTF-8 alphabet is drawn character by character
(`setSalt('éàü')` gives whole characters), any other string byte by byte.

`Md5Generator` and `Sha1Generator` are *deprecated since 3.2.0* and removed in 4.0.0: they
return the `md5()` / `sha1()` of a random key, 32 or 40 lowercase hex characters, so each byte of
the key takes one of 16 values. Use `SimpleGenerator`.

### Manual Key Creation

```php
use JDZ\Crypt\Key;

$key = new Key('my-passphrase');
```

`encrypt()` uses the key's `private` part and `decrypt()` its `public` part; with one argument
both are the same. A second, different argument (`new Key('a', 'b')`) never decodes what it
encoded, since XOR needs the same key both ways: it is *deprecated since 3.2.0* and removed in
4.0.0.

## Examples

The `examples/` directory contains:

- **simple.php** - Basic usage with SimpleCipher and key generation
- **comparison.php** - One cipher, three keys (the passphrase, its md5, its sha1): what changes the output
- **benchmark.php** - Timing of SimpleCipher with keys of different lengths

Run an example:
```bash
php examples/simple.php
```

Compare and benchmark:
```bash
php examples/comparison.php
php examples/benchmark.php
```
## Testing

### Run Tests

Run all tests:

```bash
composer test
# or
vendor/bin/phpunit
```

Run tests with coverage report (HTML):

```bash
composer test-coverage
# Coverage report will be generated in the coverage/ directory
```

### Test Structure

Tests are located in the `tests/` directory and follow the PSR-4 autoloading standard under the `JDZ\Crypt\Tests` namespace.

- `KeyTest.php` - Tests for the Key class
- `SimpleCipherTest.php` - Tests for the SimpleCipher implementation
- `CryptTest.php` - Tests for the main Crypt class
- `SimpleGeneratorTest.php`, `Md5GeneratorTest.php`, `Sha1GeneratorTest.php` - Tests for the key generators

## Changelog

[CHANGELOG.md](CHANGELOG.md). What 4.0.0 removes, and how to move: [UPGRADE.md](UPGRADE.md).

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.
