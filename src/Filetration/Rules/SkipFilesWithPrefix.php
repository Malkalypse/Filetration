<?php

namespace Filetration\Rules;

use Filetration\Abstract\AbstractPrefixRule;

/** Skip files with specific prefixes */
class SkipFilesWithPrefix extends AbstractPrefixRule {
	public function matches( string $absolute, string $relative, bool $isDir ): bool {
		if( $isDir ) return true;
		return !$this->startsWithPrefix( basename( $relative ) );
	}
}