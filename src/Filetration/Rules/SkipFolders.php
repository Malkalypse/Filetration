<?php

namespace Filetration\Rules;

use Filetration\Interfaces\FilterRuleInterface;

/** Rescursively skip folders with specific names */
class SkipFolders implements FilterRuleInterface {
	public function __construct( private array $folders ) {
		$this->folders = array_map( fn( $f ) => trim( $f, '/' ), $folders );
	}

	public function matches( string $absolute, string $relative, bool $isDir ): bool {
		$segments = explode( '/', $relative );
		foreach( $segments as $segment ) {
			if( in_array( $segment, $this->folders, true ) ) return false;
		}
		return true;
	}
}