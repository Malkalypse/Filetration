<?php

// Utilities
require_once __DIR__ . '/src/Utils/PathUtils.php';
require_once __DIR__ . '/src/Utils/FileUtils.php';

// Console
require_once __DIR__ . '/src/Enums/Color.php';
require_once __DIR__ . '/src/Utils/IO/ConsoleIO.php';
require_once __DIR__ . '/src/Utils/IO/Printable.php';

// Debugging
require_once __DIR__ . '/src/Debug/Debuggable.php';
require_once __DIR__ . '/src/Debug/Json/JsonUtils.php';
require_once __DIR__ . '/src/Debug/Serializable.php';

// Filter Interface
require_once __DIR__ . '/src/Filetration/Interfaces/FilterRuleInterface.php';

// Abstract Filters
require_once __DIR__ . '/src/Filetration/Abstract/AbstractFilterRule.php';
require_once __DIR__ . '/src/Filetration/Abstract/AbstractPrefixRule.php';
require_once __DIR__ . '/src/Filetration/Abstract/AbstractItemCountRule.php';

// Classes
require_once __DIR__ . '/src/Filetration/FileFilter.php';
require_once __DIR__ . '/src/Filetration/DirectoryWalker.php';
require_once __DIR__ . '/src/Filetration/FileIndex.php';