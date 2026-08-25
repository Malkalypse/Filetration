<?php

require_once __DIR__ . '/dependency_loader.php';

use Filetration\DirectoryWalker;
$walker = new DirectoryWalker( __DIR__ . '/test' );
$walker->scan();