<?php

namespace Filetration\Rules;

use Filetration\Interfaces\FilterRuleInterface;

/** Skip specific files */
class SkipFiles implements FilterRuleInterface {
	public function __construct( private array $filenames ) {}

	public function matches( string $absolute, string $relative, bool $isDir ): bool {
		if( $isDir ) return true;
		return !in_array( $relative, $this->filenames, true );
	}
}