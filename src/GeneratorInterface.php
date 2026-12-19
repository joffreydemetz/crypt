<?php

/**
 * @author    Joffrey Demetz <joffrey.demetz@gmail.com>
 * @license   MIT License; <https://opensource.org/licenses/MIT>
 */

namespace JDZ\Crypt;

use JDZ\Crypt\Key;

/**
 * Makes a new random Key.
 */
interface GeneratorInterface
{
    public function generateKey(): Key;
}
