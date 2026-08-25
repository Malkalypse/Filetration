<?php

namespace Filetration\Rules;

use Filetration\Interfaces\FilterRuleInterface;

/** Only allow files under a specific size */
class FileSizeUnder implements FilterRuleInterface {
	public function __construct( private int $bytes ) {}

	public function matches( string $absolute, string $relative, bool $isDir ): bool {
		if( $isDir ) return true;
		return filesize( $absolute ) < $this->bytes;
	}
}