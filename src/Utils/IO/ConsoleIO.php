<?php

namespace Utils\IO;
use Enums\Color;

class ConsoleIO {

	/** Build output prefix */
	public static function buildprefix( ?string $unique, string $fallback ): string {
		$prefix = $unique ?? $fallback;
		return $prefix === '' ? '' : '[' . strtoupper( $prefix ) . '] ';
	}

	/** Echo a formatted message
	 * @param string			$message		Text to output
	 * @param int					$tabs				Number of preceding tabs
	 * @param int					$newlines		Number of preceding newlines
	 * @param string|null	$prefix			Optional message prefix
	*/
	public static function format(
		string	$message,
		int			$tabs			= 0,
		int			$newlines	= 0,
		?string $prefix		= '',
		?Color	$color		= Color::DEFAULT
	): string {
		$indent  = str_repeat( "  ", $tabs );
		$padding = str_repeat( "\n", $newlines );
		return $padding . $color->value . $prefix . $indent . $message . Color::DEFAULT->value . "\n";
	}
}