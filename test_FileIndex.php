<?php

require_once __DIR__ . '/dependency_loader.php';

use Filetration\FileIndex;
FileIndex::generate( __DIR__ . '/test' );