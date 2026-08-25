<?php

namespace Filetration;

use Utils\PathUtils;

use Enums\Color;
use Debug\Debuggable;
use Debug\Json\JsonUtils;

foreach( glob(__DIR__ . '/Rules/*.php' ) as $file ) {
  require_once $file;
}

/** Check whether a filepath passes a filter */
class FileFilter {

  // Debug
	use Debuggable;
	public static bool    $debug = true;
  public static string  $debug_prefix = 'filter';

	public static string $path = __DIR__ . '/../../filetration.rules.json';

	public array $rules = [];

  /** Load FileFilter from JSON file
   * @param string|null $path Path to JSON file
   */
	public static function load( ?string $path = null ): self {

    // Get array of filter rules
    $path = $path ?? PathUtils::normalizeSlashes( self::$path );
		$json = json_decode( file_get_contents( $path ), true );
		self::debug( "Loading FileFilter from " . basename( $path ) . "...\n", 0, 1);

    // Validate JSON as array
		if( !is_array( $json ) ) {
			throw new \Exception( "Invalid JSON in FileFilter file: $path" );
		}

		$cfg = new self(); // create new FileFilter instance
    
		foreach( $json as $key => $value ) {    // loop through filter rules
			$class = "Filetration\\Rules\\$key";  // get rule class from key

      // Add rule to array
			if( class_exists( $class ) ) {
        self::debug( "$key: " . JsonUtils::pretty( $value ) );
				$cfg->rules[] = new $class( $value );
			} else {
				self::warn( "Unknown filter rule: $key" );
			}
		}

		return $cfg;
	}

  /** Check if path matches all rules in filter
   * @param string  $absolute Absolute path
   * @param string  $relative Relative path
   * @param bool    $isDir    True if path is a directory
   * @return bool True if path matches all required rules
   */
	public function matches( string $absolute, string $relative, bool $isDir ): bool {
    if( empty( $this->rules ) ) return true; // skip if no rules

    // Skip if path doesn't match all rules
		foreach( $this->rules as $rule ) { 
			if( !$rule->matches( $absolute, $relative, $isDir ) ) {
        self::debug( "Skip:    $relative" );
				return false;
			}
		}

    self::debug( "Include: $relative", color: Color::WHITE );
		return true;
	}
}