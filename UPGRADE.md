# Upgrade guide

## From 3.x to 4.0.0

4.0.0 requires **PHP 8.5** and runs on 8.6. The ciphertext format does not change: what 3.x encrypted,
4.0.0 decrypts. On PHP 8.2 to 8.4, stay on the 3.2 line (`^3.2`): it still gets fixes.

If you only use `Crypt`, `SimpleCipher` and a `Key` with one argument, there is nothing to change.

### Removed

| 3.x | 4.0.0 |
|---|---|
| `Md5Cipher`, `Sha1Cipher` (deprecated since 3.1.0) | `SimpleCipher`: they were aliases of it, nothing was hashed, the output is the same |
| `Md5Generator`, `Sha1Generator` (deprecated since 3.2.0) | `SimpleGenerator` (`setLength()` for a shorter key); for a hex key, `new Key(md5($generator->generateKey()->value))` |
| `new Key($public, $private)` (deprecated since 3.2.0) | `new Key($key)`: one key. Two different parts never decoded what they encoded |
| `$key->public`, `$key->private` | `$key->value`, read only |

```php
// 3.x
$crypt = new Crypt(new Md5Cipher(), new Key(md5($passphrase)));
// 4.0.0 — same ciphertext
$crypt = new Crypt(new SimpleCipher(), new Key(md5($passphrase)));
```

### Changed

- **An empty key** throws its `\InvalidArgumentException` from `new Key('')`; 3.x threw it from
  `encrypt()` and `decrypt()`. If you catch it, build the `Key` inside the `try`. A `CipherInterface` of
  your own never gets an empty key.
- **`Crypt`, `Key`, `SimpleCipher` and `SimpleGenerator` are `final`.** For another cipher or generator,
  implement `CipherInterface` or `GeneratorInterface`.

### Also in 4.0.0

- `declare(strict_types=1)` in every file. It applies to the package's own code: how your code calls it
  does not change.
- PHPUnit 13 for the package's own tests.
