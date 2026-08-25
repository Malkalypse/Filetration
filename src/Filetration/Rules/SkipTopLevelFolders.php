<?php

namespace Filetration\Rules;

use Filetration\Interfaces\FilterRuleInterface;

/** Skip specific top-level folders */
class SkipTopLevelFolders implements FilterRuleInterface {
	public function __construct( private array $folders ) {
		$this->folders = array_map( fn( $f ) => trim( $f, '/' ), $folders );
	}

	public function matches( string $absolute, string $relative, bool $isDir ): bool {
		$firstSegment = explode( '/', $relative )[0];
		return !in_array( $firstSegment, $this->folders, true );
	}
}