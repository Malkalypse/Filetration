<?php

namespace Filetration\Rules;

use Filetration\Interfaces\FilterRuleInterface;

/** Skip files and folders that match specific patterns */
class SkipPatterns implements FilterRuleInterface {
    public function __construct(private array $patterns) {}

    public function matches(string $absolute, string $relative, bool $isDir): bool {
        $filename = basename($relative);

        foreach ($this->patterns as $pattern) {
            $regex = $this->convertToRegex($pattern);
            if (preg_match($regex, $filename)) {
                return false;
            }
        }
        return true;
    }

    private function convertToRegex(string $pattern): string {
        $pattern = preg_quote($pattern, '/');
        $pattern = str_replace('\*', '.*', $pattern);
        $pattern = str_replace('\?', '.', $pattern);

        return '/^' . $pattern . '$/i';
    }
}
