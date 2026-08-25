<?php

namespace Filetration\Rules;

use Filetration\Interfaces\FilterRuleInterface;

/** Only include files that are in a folder with a specific file */
class InFolderWith implements FilterRuleInterface {
  public function __construct( private string $filename ) {}

  public function matches( string $absolute, string $relative, bool $isDir ): bool {
    if( $isDir ) return true;
    $folder = dirname( $absolute );
    return file_exists( $folder . DIRECTORY_SEPARATOR . $this->filename );
  }
}