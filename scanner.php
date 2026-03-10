<?php

require_once __DIR__ . "/utils/file.php";
require_once __DIR__ . "/utils/date.php";
require_once __DIR__ . "/utils/debug.php";

$translationFunctions = ["t"];
$targetFileExtensions = ["php", "js", "html", "tpl"];

$scanDir = $argv[1] ?? null;
if (empty($scanDir) || !is_dir($scanDir)) {
    echo "Usage: php scanner.php <directory_to_scan>" . PHP_EOL;
    exit(1);
}

$files = getFiles($scanDir, $targetFileExtensions, true);

dump($files);
