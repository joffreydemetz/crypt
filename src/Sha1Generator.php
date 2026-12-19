<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Crypt;

use JDZ\Crypt\SimpleGenerator;

/**
 * @deprecated since 3.2.0, removed in 4.0.0 — the sha1() of a random key: 40
 *             lowercase hex characters, so each byte of the key takes one of 16
 *             values. Use SimpleGenerator (setLength() for a shorter key).
 */
class Sha1Generator extends SimpleGenerator
{
    protected function generatePublicKey(): string
    {
        return sha1(parent::generatePublicKey());
    }
}
