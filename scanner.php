<?php

require_once __DIR__ . "/utils/file.php";
require_once __DIR__ . "/utils/date.php";
require_once __DIR__ . "/utils/debug.php";

require_once __DIR__ . "/helpers.php";

$result = [
    // [
    //     "function" => "t",
    //     "message" => "Merhaba, Dünya!",
    //     "path" => "/path/to/file.php",
    //     "line" => 3,
    // ],
];

$translationFunctions = ["t"];
$targetFileExtensions = ["php", "js", "html", "tpl"];

$scanDir = $argv[1] ?? null;
if (empty($scanDir) || !is_dir($scanDir)) {
    echo "Usage: php scanner.php <directory_to_scan>" . PHP_EOL;
    exit(1);
}

$files = getFiles($scanDir, $targetFileExtensions, true);

foreach ($files as $ext => $extFiles) {
    foreach ($extFiles as $filePath) {
        $content = file_get_contents($filePath);
        if ($ext == "php") {
            $calls = findFunctionCallsViaToken($content, $translationFunctions);
        } else {
            $calls = findFunctionCallsViaRegex($content, $translationFunctions);
        }
        foreach ($calls as $call) {
            $result[] = [
                "function" => $call["function"],
                "argsExpr" => $call["argsExpr"],
                "message" => isSingleTranslationString($call["argsExpr"]) ? $call["argsExpr"] : null,
                "path" => $filePath,
                "line" => $call["line"],
            ];
        }
    }
}

// dump($files);
dump($result);
