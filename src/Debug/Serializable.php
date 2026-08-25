<?php

namespace Debug;

trait Serializable {

	public function jsonSerialize(): mixed {
		$props = ( array )$this;
		$clean = [];

		// Remove PHP's private/protected prefixes
		foreach( $props as $key => $value ) {
			$cleanKey = preg_replace( '/^\x00.*\x00/', '', $key );
			$clean[$cleanKey] = $value;
		}

		return [
			basename( str_replace( '\\', '/', static::class ) ) => $clean
		];
	}
}