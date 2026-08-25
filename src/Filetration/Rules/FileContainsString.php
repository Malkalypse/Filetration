<?php

namespace Filetration\Rules;

use Filetration\Interfaces\FilterRuleInterface;

/** Only include files that contain a specific string */
class FileContainsString implements FilterRuleInterface {
	public function __construct( private string $needle ) {}

	public function matches( string $absolute, string $relative, bool $isDir ): bool {
		if( $isDir ) return true;
		return strpos( file_get_contents( $absolute ), $this->needle ) !== false;
	}
}