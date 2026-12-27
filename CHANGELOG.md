# Changelog

## 4.0.0 — 2026-12-27

PHP >= 8.5, tested on 8.5 and 8.6. The ciphertext does not change: what 3.x encrypted, 4.0.0
decrypts. The 3.2 line stays open for fixes on PHP 8.2 to 8.4. How to move: [UPGRADE.md](UPGRADE.md).

### Changed

- `Key` is one immutable key, read as `$key->value` (it had a `public` and a `private` part, which
  only worked when they were equal).
- An empty key is refused when the `Key` is built, with the same exception and message; the cipher
  refused it when it was used.
- `SimpleGenerator::setLength()` and `setSalt()` return the generator, so they chain.
- `Crypt`, `Key`, `SimpleCipher` and `SimpleGenerator` are `final`.
- `declare(strict_types=1)` in every file.

### Removed

- `Md5Cipher` and `Sha1Cipher`: use `SimpleCipher`, same output.
- `Md5Generator` and `Sha1Generator`: use `SimpleGenerator`.
- The second argument of `Key`.

### Tests

- PHPUnit 13.

## 3.2.0

PHP 8.2 to 8.6: tested on each, no deprecation (`failOnDeprecation` on). No change to the
ciphertext: what was encrypted with 3.x decrypts the same.

- **Fix**: a `Key` whose `private` part is set to `null` after construction hung `encrypt()` (the
  loop that repeats the key, as an empty key did before 3.0.3); it is refused like an empty key.
- **Fix**: `SimpleGenerator::setSalt('')` is refused with an `\InvalidArgumentException` (it was
  accepted, and `generateKey()` then threw a bare `\ValueError`). A UTF-8 salt is drawn character by
  character; it was indexed byte by byte, which broke a multibyte alphabet.
- **Deprecated**, removed in 4.0.0 (see [UPGRADE.md](UPGRADE.md)): `Md5Generator`,
  `Sha1Generator`, and the second argument of `Key` (a different `private` part never round-trips).
  `Md5Cipher` / `Sha1Cipher` (deprecated since 3.1.0) are removed in 4.0.0 too.
- Docs: class and method docblocks; the README no longer shows the two-part `Key`, documents
  `setLength()` / `setSalt()`, and says "obfuscation" (composer description too). The `md5.php` /
  `sha1.php` examples are gone (they showed the deprecated ciphers); `comparison.php` and
  `benchmark.php` compare keys with `SimpleCipher` and no longer claim the hash-named ciphers hash
  anything.

## 3.1.0

**Security**: `decrypt()` refuses what is not its hex (odd length, non-hex characters) with an `\InvalidArgumentException` — a lowercase digit was read as 0, any other character as 0 and an odd input gained a byte, so a tampered value decoded to garbage; lowercase hex is accepted. The generators draw from `random_int()` instead of `mt_rand()`. `Md5Cipher` / `Sha1Cipher` are deprecated (aliases of `SimpleCipher`, behaviour kept).

## 3.0.3

An empty key, or a generator length below 1, throws an `InvalidArgumentException` instead of hanging `encrypt()` / `decrypt()`; known-answer tests pin the ciphertext format.

## 3.0.2

PHPUnit 11.

## 3.0.1

`composer test` runs with testdox output.

## 3.0.0

Breaking rewrite: `CryptCipher`, `CryptKey` and the `Crypt*Interface` classes are replaced by `SimpleCipher` / `Md5Cipher` / `Sha1Cipher`, `Key`, the matching generators and `CipherInterface` / `GeneratorInterface`; tests and examples added.
