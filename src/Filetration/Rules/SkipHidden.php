<?php

namespace Filetration\Rules;

use Filetration\Interfaces\FilterRuleInterface;
use Utils\FileUtils;

/** Skip hidden files */
class SkipHidden implements FilterRuleInterface {
  public function matches( string $absolute, string $relative, bool $isDir ): bool {
    return !FileUtils::isHidden( $absolute );
  }
}