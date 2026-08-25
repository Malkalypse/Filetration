<?php

namespace Filetration\Interfaces;

interface FilterRuleInterface {
  public function matches( string $absolute, string $relative, bool $isDir ): bool;
}