<?php

require_once __DIR__ . "/utils/file.php";
require_once __DIR__ . "/utils/date.php";
require_once __DIR__ . "/utils/debug.php";
require_once __DIR__ . "/utils/array.php";
require_once __DIR__ . "/utils/string.php";
require_once __DIR__ . "/utils/json.php";

require_once __DIR__ . "/helpers.php";

$scanResult = [];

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
            $scanResult[] = [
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
// dump($scanResult);


$compareResult = [
    "missing" => [],
    "problematic" => [],
];

$dictionaryPath = $scanDir . "/languages/en/dynamic.jsonc";
$dictionaryContent = file_get_contents($dictionaryPath);
$dictionaryContent = removeJsonComments($dictionaryContent);
$dictionary = json_decode($dictionaryContent, true) ?? [];

foreach ($scanResult as $entry) {
    $message = unquote($entry["message"] ?? "");
    if (empty($message)) {
        $compareResult["problematic"][] = $entry;
        continue;
    }
    if (empty($dictionary[$message])) {
        $compareResult["missing"][] = $entry;
        continue;
    }
}

$scanResult = array_group_by($scanResult, "path");
$compareResult["missing"] = array_group_by($compareResult["missing"], "path");
$compareResult["problematic"] = array_group_by($compareResult["problematic"], "path");

dump($scanResult);
dump($dictionary);
dump($compareResult);
