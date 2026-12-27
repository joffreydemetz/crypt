<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Crypt;

/**
 * The key a cipher XORs with. SimpleCipher::encrypt() reads $private and
 * decrypt() reads $public, so a value only decodes when the two are equal:
 * give one key and both parts take it.
 */
class Key
{
    /** The part decrypt() uses. */
    public string $public;

    /** The part encrypt() uses (null or '' is refused by the cipher: an empty key). */
    public ?string $private;

    /**
     * @param string      $public  the key
     * @param string|null $private deprecated since 3.2.0, removed in 4.0.0: a second
     *                             part that differs from the first never decodes what
     *                             it encoded (XOR needs the same key both ways)
     */
    public function __construct(string $public, ?string $private = null)
    {
        $this->public = $public;
        $this->private = null !== $private ? $private : $public;
    }
}
