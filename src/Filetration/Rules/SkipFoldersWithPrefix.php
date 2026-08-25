<?php

namespace Filetration\Rules;

use Filetration\Abstract\AbstractPrefixRule;

/** Skip folders with specific prefixes */
class SkipFoldersWithPrefix extends AbstractPrefixRule {

	public function matches(string $absolute, string $relative, bool $isDir): bool {

		// Split the relative path into segments
		$segments = explode('/', $relative);

		foreach ($segments as $segment) {
			// If ANY segment starts with the prefix, skip the entire path
			if ($this->startsWithPrefix($segment)) {
				return false;
			}
		}

		return true;
	}
}
