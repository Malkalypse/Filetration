<?php

namespace Filetration\Abstract;

use Filetration\Interfaces\FilterRuleInterface;

/**
 * Base class for rules that filter files based on the number of items
 * in their parent folder.
 */
abstract class AbstractItemCountRule implements FilterRuleInterface {

    public function __construct(protected int $threshold) {}

    public function matches(string $absolute, string $relative, bool $isDir): bool {

        // Always include directories so traversal continues
        if ($isDir) {
            return true;
        }

        // Count items in the parent folder
        $folder = dirname($absolute);
        $items  = scandir($folder);

        if (!is_array($items)) {
            return false;
        }

        // Exclude "." and ".."
        $count = count(array_filter($items, fn($i) => $i !== '.' && $i !== '..'));

        // Delegate comparison to child class
        return $this->compare($count);
    }

    /**
     * Child classes implement the comparison logic.
     */
    abstract protected function compare(int $count): bool;
}
