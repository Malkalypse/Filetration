<?php

namespace Utils;

class FileUtils {

	/** Check if file is hidden
	 * @param string $path
	 */
	public static function isHidden( string $path ): bool {
		$basename = basename( $path );

		// Unix-style hidden
		if( $basename !== '' && $basename[0] === '.' ) {
			return true;
		}

		// Windows hidden attribute
		if( PHP_OS_FAMILY === 'Windows' ) {
			$escaped	= escapeshellarg( $path );
			$output		= shell_exec( "attrib $escaped" );
			if( $output !== null && strpos( $output, 'H' ) !== false ) {
				return true;
			}
		}

		// macOS chflags hidden
		if( PHP_OS_FAMILY === 'Darwin' ) {
			$escaped	= escapeshellarg( $path );
			$output		= shell_exec( "ls -lO $escaped 2>/dev/null" );
			if( $output !== null && strpos( $output, 'hidden' ) !== false ) {
				return true;
			}
		}

		return false;
	}
}