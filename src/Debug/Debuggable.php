<?php

namespace Debug;

use Utils\IO\Printable;
use Enums\Color;

// TODO: DECIDE IF I WANT THIS IN Utils\IO INSTEAD

/** Print messages if debug is enabled */
trait Debuggable {
	use Printable;

	protected const DEBUG  = true;
	protected const COLOR  = Color::GRAY;
	protected const PREFIX = 'debug';

	/** Print a debug message */
	protected static function debug(
		string	$message,
		int			$tabs			= 0,
		int			$newlines	= 0,
		?string	$prefix		= null,
		?Color	$color		= null
	) {
		// Per-call override > per-class override > global default

		// Determine if debug is enabled
		$enabled = static::resolve(
			'debug',	// check class property
			'DEBUG'		// fall back to trait constant
		);

		if( $enabled ) { // if debug is enabled

			// Determine color
			$colorCase = $color
				?? static::resolve( 'debug_color', 'COLOR' )
				?? self::COLOR;

			// Determine prefix
			$prefixStr = $prefix
				?? static::resolve( 'debug_prefix', 'PREFIX' )
				?? self::PREFIX;

			// Print message
			static::print(
				$message,
				$tabs,
				$newlines,
				$prefixStr,
				$colorCase
			);
		}
	}
}