<?php

namespace Filetration\Abstract;

abstract class AbstractPrefixRule extends AbstractFilterRule {
	protected array $prefixes;

	public function __construct( array $prefixes ) {
		$this->prefixes = $prefixes;
	}

	protected function startsWithPrefix( string $name ): bool {
		foreach( $this->prefixes as $prefix ) {
			if( $prefix !== '' && str_starts_with( $name, $prefix ) ) {
				return true;
			}
		}
		return false;
	}
}