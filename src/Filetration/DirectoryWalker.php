<?php

namespace Filetration;

use Enums\Color;

use Utils\PathUtils;

use Debug\Debuggable;
use Debug\Json\JsonUtils;

/** Collect filepaths within a directory */
class DirectoryWalker {

	// Debug
	use Debuggable;
	public static bool		$debug				= true;
	public static string	$debug_prefix	= 'WALKER';

	private FileFilter	$filter;

	private string			$root;

	/** Constructor
	 * @param string          $root   Root directory 
	 * @param FileFilter|null $filter File filter
	 */
	public function __construct( string $root, ?FileFilter $filter = null ) {
		$this->root    = PathUtils::normalizeSlashes( $root );
		$this->filter = $filter ?? FileFilter::load();
	}

	/** Recursively scan directory for files that pass filter */
	public function scan(): array {
		$this->debug( "Walking: {$this->root}\n", 0, 1 );

		// Collect filepaths
		$iterator = new \RecursiveIteratorIterator(
			new \RecursiveDirectoryIterator( $this->root, \FilesystemIterator::SKIP_DOTS ),
			\RecursiveIteratorIterator::SELF_FIRST
		);

		$files = []; // list of file paths that pass filter

		foreach( $iterator as $absolute ) { // loop through items
			$isDir		= $absolute->isDir();
			$absolute	= PathUtils::normalizeSlashes( $absolute );						// absolute path
			$relative	= PathUtils::relativePath( $absolute, $this->root );	// relative path

			// Skip files that don't pass filter
			if( !$this->filter->matches( $absolute, $relative, $isDir ) ) continue;

			$files[] = $relative; // add relative path to array
		}

		// Sort and return array of file paths
		sort( $files );
		self::debug(
			"Found files:\n" . JsonUtils::pretty( $files ),
			0, 1, color: Color::WHITE
		);
		return $files;
	}
}