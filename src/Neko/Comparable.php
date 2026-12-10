<?php declare(strict_types=1);
namespace Neko;

/**
 * Defines the common interface for objects that impose a total order on instances of their type.
 */
interface Comparable extends Equatable
{
    /**
     * Compares this object with another value to determine their relative order.
     *
     * @param mixed $other The value to compare with this object.
     *
     * @return int A value less than zero if this object precedes the other value, zero if both occupy the same
     * position in the order, or a value greater than zero if this object follows the other value.
     *
     * @throws \InvalidArgumentException If the other value is not null and cannot be compared with this object.
     */
    public function compareTo(mixed $other): int;
}
