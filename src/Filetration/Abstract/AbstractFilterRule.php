<?php

namespace Filetration\Abstract;

use Filetration\Interfaces\FilterRuleInterface;
use Debug\Serializable;

abstract class AbstractFilterRule implements FilterRuleInterface, \JsonSerializable {
  use Serializable;
}