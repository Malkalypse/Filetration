<?php

namespace Filetration\Rules;

use Filetration\Abstract\AbstractItemCountRule;

/** Include files only if their parent folder contains at least N items */
class FolderMaxItems extends AbstractItemCountRule {
	protected function compare( int $count ): bool {
		return $count <= $this->threshold;
	}
}
