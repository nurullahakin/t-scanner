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

foreach ($files["php"] as $filePath) {
    $content = file_get_contents($filePath);
    $calls = findFunctionCallsViaToken($content, $translationFunctions);
    foreach ($calls as $call) {
        $result[] = [
            "function" => $call["function"],
            "message" => $call["argsExpr"],
            "path" => $filePath,
            "line" => $call["line"],
        ];
    }
}

foreach ($files["js"] as $filePath) {
    $content = file_get_contents($filePath);
    $calls = findFunctionCallsViaRegex($content, $translationFunctions);
    foreach ($calls as $call) {
        $result[] = [
            "function" => $call["function"],
            "message" => $call["argsExpr"],
            "path" => $filePath,
            "line" => $call["line"],
        ];
    }
}

foreach ($files["tpl"] as $filePath) {
    $content = file_get_contents($filePath);
    $calls = findFunctionCallsViaRegex($content, $translationFunctions);
    foreach ($calls as $call) {
        $result[] = [
            "function" => $call["function"],
            "message" => $call["argsExpr"],
            "path" => $filePath,
            "line" => $call["line"],
        ];
    }
}

foreach ($files["html"] as $filePath) {
    $content = file_get_contents($filePath);
    $calls = findFunctionCallsViaRegex($content, $translationFunctions);
    foreach ($calls as $call) {
        $result[] = [
            "function" => $call["function"],
            "message" => $call["argsExpr"],
            "path" => $filePath,
            "line" => $call["line"],
        ];
    }
}

// dump($files);
dump($result);
