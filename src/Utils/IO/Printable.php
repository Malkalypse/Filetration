<?php

namespace Utils\IO;

use Utils\IO\ConsoleIO;

use Enums\Color;

/** Print formatted messages */
trait Printable {

	/** Return a value from property if it exists (falling back to constant)
   * @param string $prop  Property name
   * @param string $const Constant name
   */
	protected static function resolve( string $prop, string $const ) {
		return property_exists( static::class, $prop )
			? static::$$prop
			: ( defined( "static::{$const}" ) ? constant( "static::{$const}" ) : null );
	}

	/** Print a formatted message */
	protected static function print(
		string	$message,
		int			$tabs     = 0,
		int			$newlines = 0,
		?string	$prefix   = null,
		?Color	$color		= null,
	) {
		$colorCase = $color ?? Color::DEFAULT;
		$prefixStr = $prefix ?? '';
		$prefixStr = ConsoleIO::buildprefix( null, $prefixStr );

		echo ConsoleIO::format(
			$message,
			$tabs,
			$newlines,
			$prefixStr,
			$colorCase
		);
	}

  // Print messages for various purposes
	public static function info(
		string $msg, int $tabs = 0, int $newlines = 0
	): void {
		self::print( $msg, $tabs, $newlines, 'info', Color::CYAN );
	}
	public static function warn(
		string $msg, int $tabs = 0, int $newlines = 0
	): void {
		self::print( $msg, $tabs, $newlines, 'warning', Color::YELLOW );
	}
	public static function error(
		string $msg, int $tabs = 0, int $newlines = 0
	): void {
		self::print( $msg, $tabs, $newlines, 'error', Color::RED );
	}
}
