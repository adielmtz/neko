<?php declare(strict_types=1);
namespace Neko\Collections;

use Countable;
use IteratorAggregate;
use Neko\InvalidOperationException;
use Override;
use Traversable;
use function array_last;
use function array_pop;
use function array_reverse;
use function count;
use function in_array;
use function iterator_to_array;

/**
 * Represents a last-in-first-out (LIFO) collection.
 */
final class Stack implements Countable, IteratorAggregate
{
    private array $items = [];
    private int $version = 0;

    /**
     * Stack constructor.
     *
     * @param iterable|null $items If not null, the items to initialize the stack with.
     */
    public function __construct(?iterable $items = null)
    {
        if ($items !== null) {
            $this->items = iterator_to_array($items, preserve_keys: false);
        }
    }

    /**
     * Determines whether the stack is empty.
     */
    public function isEmpty(): bool
    {
        return $this->items === [];
    }

    /**
     * Determines whether the stack contains a specific item.
     *
     * @param mixed $item The item to search for.
     */
    public function contains(mixed $item): bool
    {
        return in_array($item, $this->items, strict: true);
    }

    /**
     * Returns the number of items in the stack.
     */
    #[Override]
    public function count(): int
    {
        return count($this->items);
    }

    /**
     * Removes all items from the stack.
     */
    public function clear(): void
    {
        $this->items = [];
        $this->version++;
    }

    /**
     * Returns an iterator over the items in the stack, in last-in-first-out order.
     *
     * @throws ConcurrentMutationException If the stack is modified during iteration.
     */
    #[Override]
    public function getIterator(): Traversable
    {
        $version = $this->version;
        for ($i = count($this->items) - 1; $i >= 0; $i--) {
            yield $this->items[$i];

            if ($version !== $this->version) {
                throw new ConcurrentMutationException('Stack was modified');
            }
        }
    }

    /**
     * Pushes an item onto the top of the stack.
     *
     * @param mixed $item The item to push.
     */
    public function push(mixed $item): void
    {
        $this->items[] = $item;
        $this->version++;
    }

    /**
     * Removes and returns the item at the top of the stack.
     *
     * @throws InvalidOperationException If the stack is empty.
     */
    public function pop(): mixed
    {
        if ($this->items === []) {
            throw new InvalidOperationException('Stack is empty');
        }

        $item = array_pop($this->items);
        $this->version++;
        return $item;
    }

    /**
     * Returns the item at the top of the stack without removing it.
     *
     * @throws InvalidOperationException If the stack is empty.
     */
    public function peek(): mixed
    {
        if ($this->items === []) {
            throw new InvalidOperationException('Stack is empty');
        }

        return array_last($this->items);
    }

    /**
     * Determines whether the stack is not empty and, if so, removes the top item and assigns it to `$result`.
     *
     * @param mixed $result [out] The top item, or null if the stack is empty.
     *
     * @return bool True if an item was removed; otherwise, false.
     */
    public function tryPop(mixed &$result): bool
    {
        if ($this->items === []) {
            $result = null;
            return false;
        }

        $result = array_pop($this->items);
        $this->version++;
        return true;
    }

    /**
     * Determines whether the stack is not empty and, if so, assigns the top item to `$result`.
     *
     * @param mixed $result [out] The top item, or null if the stack is empty.
     *
     * @return bool True if the stack is not empty; otherwise false.
     */
    public function tryPeek(mixed &$result): bool
    {
        if ($this->items === []) {
            $result = null;
            return false;
        }

        $result = array_last($this->items);
        return true;
    }

    /**
     * Returns an array containing all the items of the stack.
     * The items are copied in last-in-first-out order.
     */
    public function toArray(): array
    {
        return array_reverse($this->items);
    }
}
