# Upgrade guide

## From 3.x to 4.0.0

4.0.0 requires **PHP 8.5** and runs on 8.6. The ciphertext format does not change in 4.0.0: what
3.x encrypted, 4.0.0 decrypts. Everything below is deprecated in 3.2.0, so a 3.2 install shows
you what to change before you move.

### Removed

| 3.x | 4.0.0 |
|---|---|
| `Md5Cipher`, `Sha1Cipher` (deprecated since 3.1.0) | `SimpleCipher`: they were aliases of it, nothing was hashed, the output is the same |
| `Md5Generator`, `Sha1Generator` (deprecated since 3.2.0) | `SimpleGenerator` (`setLength()` for a shorter key); hash the generated key yourself if you need a hex key |
| `new Key($public, $private)` with two different parts (deprecated since 3.2.0) | `new Key($key)`: one key. Two different parts never decoded what they encoded |

```php
// 3.x
$crypt = new Crypt(new Md5Cipher(), new Key(md5($passphrase)));
// 4.0.0 — same ciphertext
$crypt = new Crypt(new SimpleCipher(), new Key(md5($passphrase)));
```

### Also in 4.0.0

- `declare(strict_types=1)` in every file, full parameter and return types.
- PHPUnit 13 for the package's own tests.

The exact shape of `Key` in 4.0.0 (one immutable key) is settled with the release; reading
`$key->public` / `$key->private` keeps working until then.