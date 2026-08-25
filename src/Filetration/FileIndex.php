<?php

namespace Filetration;

use Utils\PathUtils;
use Filetration\DirectoryWalker;

use Debug\Debuggable;

/** Output a list of filepaths within a directory */
class FileIndex {

	// Debug
	use Debuggable;
	public static bool		$debug				= true;
	public static string	$debug_prefix	= 'index';

	public static string $filename = '_fileindex.txt';

	private FileFilter $filter;

	private string  $root;
	private array   $files = [];

	/** Constructor
	 * @param string          $root		Root directory
	 * @param FileFilter|null $filter	File filter
	 */
	public function __construct( $root, $filter = null ) {
		self::debug( "Instantiating FileIndex for $root" );
		$this->filter = $filter ?? FileFilter::load();
		$this->root   = rtrim( $root, "/\\" );
	}

	#region Generate Index File
	/** Write a list of files to disk
	 * @param string				$root				Root directory to build index for
	 * @param FileFilter		$filter			File filter
	 * @param callable|null	$populate		Callback function to populate index
	 * @param string|null		$outputPath	Output path
	 */
	public static function generate(
		$root, $filter = null, $populate = null, $outputPath = null
	) {
		$index = self::build( $root, $filter );									// build FileIndex
		if( $populate !== null ) $index->populate( $populate );	// optional mutation
		$index->write( $outputPath );														// write to file
	}
	/** Build a list of files using DirectoryWalker
	 * @param string					$root		Root directory
	 * @param FileFilter|null	$filter	File filter
	 * @return FileIndex new FileIndex instance
	 */
	public static function build( $root, $filter = null ) {
		$instance = new self( $root, $filter );
		$walker   = new DirectoryWalker( $root, $instance->filter );
		$instance->files = $walker->scan();
		return $instance;
	}
	/** Populate index using callback
	 * @param callable $fn Callback function
	 */
	public function populate( $fn ) {
		$fn( $this );
	}
	/** Write index to file
	 * @param string|null $path Path to write index to
	 */
	public function write( $path = null ) {
		$path ??= $this->root . DIRECTORY_SEPARATOR . self::$filename;
		file_put_contents( $path, implode( "\n", $this->files ) );
	}
	#endregion Generate Index File

	/** Add a single file or folder to list of files
	 * @param string	$path		Path to add
	 * @param bool		$isDir	True if path is a directory
	 */
	public function add( $path, $isDir = false ) {
		$relative = PathUtils::relativePath( $path, $this->root ); // get path relative to root

		// Skip if item does not pass filter
		if( !$this->filter->matches( $path, $relative, $isDir ) ) {
			return;
		}

		$this->files[] = $relative;
	}

	/** Read index file
	 * @param string $path Path to read files from
	 * @return FileIndex new FileIndex instance
	 */
	public static function read( string $path ): self {
		$root			= dirname( $path );		// get root directory
		$instance = new self( $root );	// create new FileIndex instance

		// Collect and return list of files
		$lines						= file( $path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES );
		$instance->files	= array_map( fn( $line ) => trim( $line ), $lines );
		return $instance;
	}

	/** Compare two lists of files
	 * @param FileIndex $expected	Expected index
	 * @param FileIndex $actual		Actual index
	 * @return array Missing/extra files
	 */
	public static function compare( FileIndex $expected, FileIndex $actual ): array {
		$exp = $expected->toArray();
		$act = $actual->toArray();

		return [
			"missing" => array_values( array_diff( $exp, $act ) ),
			"extra"   => array_values( array_diff( $act, $exp ) ),
		];
	}
	/** Array of indexed filepaths */
	public function toArray(): array {
		return $this->files;
	}
}