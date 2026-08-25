<?php

namespace Filetration\Rules;

use Filetration\Interfaces\FilterRuleInterface;

/** Only include files over a specific size */
class FileSizeOver implements FilterRuleInterface {
	public function __construct( private int $bytes ) {}

	public function matches( string $absolute, string $relative, bool $isDir ): bool {
		if( $isDir ) return true;
		return filesize( $absolute ) > $this->bytes;
	}
}