<?php

namespace Filetration\Rules;

use Filetration\Interfaces\FilterRuleInterface;

/** Only include specific file extensions */
class RequireExtensions implements FilterRuleInterface {
	public function __construct( private array $exts ) {}

	public function matches( string $absolute, string $relative, bool $isDir ): bool {
		if( $isDir || empty( $this->exts ) ) return true;
		$ext = pathinfo( $relative, PATHINFO_EXTENSION );
		return in_array( $ext, $this->exts );
	}
}