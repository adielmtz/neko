<?php declare(strict_types=1);
namespace Neko;

/**
 * Defines the common interface for objects that can determine whether they are equal to another value.
 */
interface Equatable
{
    /**
     * Determines whether this object is equal to another value.
     *
     * @param mixed $other The value to compare with this object.
     *
     * @return bool True if this object is equal to the other value; otherwise, false.
     */
    public function equals(mixed $other): bool;
}
