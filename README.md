# Filetration
A rule‑based filesystem filtering and indexing engine for PHP.

Filetration is a lightweight, extensible library for scanning directories, filtering files using composable rule classes, and generating reproducible file indexes. It is designed for projects that need deterministic file lists, directory validation, build pipelines, or content analysis — without the rigidity of glob patterns or the overhead of large frameworks.



## ✨ Features
### Rule‑based filtering
Filetration uses small, composable rule classes to determine whether each file or directory should be included. Rules receive:

- the absolute path

- the relative path

- whether the item is a directory

This makes rules extremely flexible — they can inspect names, paths, contents, metadata, or directory structure.


### Recursive directory walking
DirectoryWalker performs a full recursive scan using PHP’s RecursiveDirectoryIterator, normalizes paths, applies filters, and returns a sorted list of relative paths.


### JSON‑driven configuration
FileFilter loads rule definitions from a JSON file (filetration.rules.json by default), instantiates rule classes dynamically, and applies them to every scanned item.


### Index generation
FileIndex can:

- build an index from a directory

- optionally mutate it via a callback

- write it to disk

- read an index back

- compare two indexes for missing/extra files

### Zero dependencies
Filetration uses only PHP’s SPL iterators and your own rule classes. No frameworks required.



## 🎯 Practical Use Cases
### Build & Deployment Pipelines
- Generate deterministic file lists for packaging.

- Exclude build artifacts (`dist/`, `vendor/`, `node_modules/`).

- Filter out environment-specific files (logs, caches, temp files).

- Include only files needed for production (e.g., `.php`, `.env`, `config` files).

- Verify directory structure and ensure required files exist before deployment.

- Prevent sensitive files (private keys, credentials, backups) from being included.


### Repository & Project Management
- Skip version‑control folders (e.g. `.git`, `.svn`, `.hg`) when generating file lists.

- Skip build artifacts (`node_modules`, `vendor`, `dist`, `out`, `target`)

- Generate a clean file index for packaging, deployment, or distribution.

- Detect missing module files (e.g., each folder must contain a `config.json`).

- Enforce naming conventions or directory structure.


### Backup & Archiving
- Include only files above/below a certain size (e.g., skip large media files).

- Exclude cache folders recursively.

- Archive only files modified within a time range.

- Create differential indexes between snapshots.


### Code Quality and Analysis
- Find files containing specific strings (e.g., deprecated functions).

- Locate directories missing required files (e.g., missing README.md).

- Identify files with certain extensions or naming patterns.

- Detect oversized files that may indicate accidental binary commits.


### Content Processing
- Process only files containing certain keywords.

- Include only files inside folders with a certain structure.

- Scan only folders containing specific metadata files.

- Filter by MIME type or extension.


### Security & Compliance
- Detect forbidden file types (e.g. `.pem`, `.key`, `.bak`).

- Ensure required legal files exist (`LICENSE`, `NOTICE`).

- Identify files with insecure permissions.


### Data Migration
- Filter files by size to avoid migrating large blobs.

- Include only files matching naming conventions.

- Skip folders that should not be migrated (e.g., temp or cache directories).


### Testing & QA
- Generate file lists for test fixtures.

- Verify test directories contain required files.

- Ensure no unexpected files appear in builds.


### General Utility
- Build custom file indexes for search engines or catalogs.

- Generate lists of files for batch processing.

- Generate human‑readable indexes for documentation.

- Compare directory trees for changes.



## 🚀 Advantages Over Similar Tools
### 1. More flexible than glob patterns
Glob patterns can’t do:

- content inspection

- directory introspection

- metadata checks

- size checks

- MIME checks

- recursive folder skipping

- “folder contains file X” logic

Filetration can.


### 2. More extensible than Symfony Finder
Finder is powerful but rigid.

Filetration is built around tiny rule classes you can write in seconds.


### 3. Rule‑based architecture
Most tools give you filters (extension, size, name).

Filetration gives you rules — tiny, composable classes that express logic cleanly.

This makes Filetration:

- more flexible

- more readable

- more maintainable

- more extensible


### 4. Dual‑path awareness
Rules receive both absolute and relative paths, enabling:

- filesystem operations

- pattern matching

- index‑friendly output


### 5. Extensible by Design
Adding new rules is trivial.

- No inheritance gymnastics.

- No pipeline changes.

- No special registration.


### 6. JSON‑driven configuration
Rules can be defined entirely in JSON:
```json
{
  "SkipFolders": ["node_modules", ".git"],
  "FileSizeUnder": 50000,
  "InFolderWith": "config.json"
}
```

This makes Filetration:

- scriptable

- automatable

- easy to integrate into CI/CD

- easy to expose to end‑users


### 7. Clean separation of concerns
<b>`DirectoryWalker`</b> → traversal

<b>`FileFilter`</b> → rule orchestration

<b>`Rules/`</b> → logic

<b>`FileIndex`</b> → storage, writing, comparison


### 8. Works with any filesystem structure
Filetration doesn’t assume:

- project layout

- naming conventions

- file types

- folder structure

It works on anything.


### 9. Designed for large rule libraries
Hundreds of rule classes? No problem.

They stay isolated in `Rules/`, not cluttering the core API.


### 10. Zero dependencies
Unlike Symfony Finder or Laravel’s filesystem tools, Filetration is portable, lightweight, and easy to embed anywhere.


### 11. Human-readable output
FileIndex produces clean, relative paths — perfect for:

- logs

- manifests

- diffs

- documentation

- debugging



## 📦 Core Components
### `DirectoryWalker`
Recursively scans a directory and returns all files that pass the filter.

```php
$walker = new DirectoryWalker( '/project', $filter );
$files  = $walker->scan();
```
<hr>

### `FileFilter`
Loads rule classes from JSON and applies them to each file/directory.

```php
$filter = FileFilter::load( '/path/to/filetration.rules.json' );
$filter->matches( $absolute, $relative, $isDir );
```
<hr>

### `FileIndex`
Builds, writes, reads, and compares file indexes.

```php
$index = FileIndex::build( '/project', $filter );
$index->write( '/project/_fileindex.txt' );
```

Or use the convenience method:

```php
FileIndex::generate('/project', $filter);
```
<br>



## 🛠 Usage Example
### 1. Create a rules file

`filetration.rules.json`:

```json
{
  "SkipFoldersRecursive": ["node_modules", ".git"],
  "FileSizeUnder": 50000,
  "InFolderWith": "config.json"
}
```


### 2. Build and write an index
```php
use Filetration\FileFilter;
use Filetration\FileIndex;

$filter = FileFilter::load();
FileIndex::generate( '/project', $filter );
```

This writes:

```
/project/_fileindex.txt
```

containing a sorted list of all matching files.


### 3. Compare two indexes
```php
$expected = FileIndex::read( '/project/_fileindex.txt' );
$actual   = FileIndex::build( '/project', $filter );

$diff     = FileIndex::compare( $expected, $actual );

print_r( $diff );
```



## 📁 Directory Structure
```
src/Filetration/
    Abstract/
    Interfaces/
    Rules/
    DirectoryWalker.php
    FileFilter.php
    FileIndex.php
```
Rules live in `Rules/`.

Core classes stay clean and uncluttered.



## Sample:

I've included a file named `test_FileIndex.php` which filters a folder named `test` using the following `filetration.rules.json` file:

```json
{
  "FileSizeUnder": 50000,
  "FolderMaxItems": 8,
  "IncludeFolders": false,
  "SkipFiles": ["_fileindex.txt", "skip.txt"],  
  "SkipFilesWithPrefix": ["._"],
  "SkipFolders": ["skip_this_folder"],
  "SkipFoldersWithPrefix": ["_"],
  "SkipHidden": true,
  "SkipPatterns": ["*.log", "*.tmp", "__*__", "__*__.*"],
  "SkipTopLevelFolders": [".git", "_temp"]
}
```


### Entry explanations

#### `"FileSizeUnder": 50000`
Exclude any files 50000 bytes  or higher
<hr>

#### `"FolderMaxItems": 8`
Exclude any files in a folder with more than 8 items
<hr>

#### `"IncludeFolders": false`
Do not include folders themselves
<hr>

#### `"SkipFiles": ["_fileindex.txt", "skip.txt"]`
Skip files named `_fileindex.txt` or `skip.txt`

<b><i>NOTE:</i></b>
- I highly recommend leaving `"SkipFiles": ["_fileindex.txt"]` in place.
- It prevents mismatches between the contents of `_fileindex.txt` and the folder that contains it.
<hr>

#### `"SkipFilesWithPrefix": ["._"]`
Skip files beginning with `._`
<hr>

#### `"SkipFolders": ["skip_this_folder"]`
Skip the contents of any folder named "skip_this_folder"
<hr>

#### `"SkipFoldersWithPrefix": ["_"]`
Skip the contents of any folder whose name begins with an underscore
<hr>

#### `"SkipHidden: true"`
Skip hidden files and folders
<hr>

#### `"SkipPatterns": ["*.log", "*.tmp", "__*__", "__*__.*"]`
Skip files or folders that
- end in `.log`,
- end in `.tmp`,
- or have base names that both begin and end with `__`, with or without an extension
<hr>

#### `"SkipTheseTopLevelFolders": [".git", "_temp"]`
Skip the contents of `.git` and `_temp` folders in the base directory

<hr>

### Other entries to try in `filetration.rules.json`

#### `"FileContainsString": "R2D2"`
Return only files that contain the string "R2D2"
<hr>

#### `"FileSizeOver": 50000`
Exclude any files 50000 bytes or lower
<hr>

#### `"FolderMinItems": 6`
Exclude any files in a folder with fewer than 6 items
<hr>

#### `"InFolderWith": "config.json"`
Return only files that share a folder with a file named `config.json`
<hr>

#### `"RequireExtensions": ["jpg", "php", "txt"]`
Return only `JPG`, `PHP`, and `TXT` files