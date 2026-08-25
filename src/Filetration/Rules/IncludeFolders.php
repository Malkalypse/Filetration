<?php

namespace Filetration\Rules;

use Filetration\Interfaces\FilterRuleInterface;

/** Allow or disallow the inclusion of folders */
class IncludeFolders implements FilterRuleInterface {
	public function __construct( private bool $include ) {}

	public function matches( string $absolute, string $relative, bool $isDir ): bool {
		return !$isDir || $this->include;
	}
}