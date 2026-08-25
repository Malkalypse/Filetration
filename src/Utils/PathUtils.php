<?php

namespace Utils;

class PathUtils {

	/** Resolve path relative to specified base path
	 * @param string $absolute Absolute path
	 * @param string $base     Base path
	 * @return string Relative path
	 */
	public static function relativePath( string $absolute, string $base ): string {

		// Normalize slashes
		$absolute = self::normalizeSlashes( $absolute );
		$base     = rtrim( self::normalizeSlashes( $base ), '/' );

		// If already relative, return as-is
		if( $absolute[0] !== '/' && !preg_match( '#^[A-Za-z]:/#', $absolute ) ) {
			return self::normalizePath( $absolute );
		}

		// If the absolute path does not start with the base, return normalized absolute
		if( strpos( $absolute, $base ) !== 0) {
			return self::normalizePath( $absolute );
		}

		$relative = substr( $absolute, strlen( $base ) ); // strip base directory
		$relative = ltrim( $relative, '/' );              // remove leading slash

		return self::normalizePath( $relative );
	}
	/** Normalize path structure
	 * @param string $path Path to normalize
	 * @return string Normalized path
	 */
	public static function normalizePath( string $path ): string {
		$path		= self::normalizeSlashes( $path );	// normalize slashes
		$parts	= explode( '/', $path );						// explode path
		$stack	= [];																// initalize stack

		// Loop through path parts and normalize path structure
		foreach( $parts as $part ) {
			if( $part === '' || $part === '.' ) {
				continue;
			}
			if( $part === '..' ) {
				if( !empty( $stack ) && end( $stack ) !== '..' ) {
					array_pop( $stack );
					continue;
				}
			}
			$stack[] = $part;
		}

		$normalized = implode( '/', $stack ); // implode normalized path

		// Preserve leading slash
		if( $path[0] === '/' ) {
			return '/' . $normalized;
		}

		return $normalized;
	}
	public static function normalizeSlashes( string $path ): string {
		$path = str_replace( '\\', '/', $path );
		return preg_replace( '#/+#', '/', $path );
	}
}