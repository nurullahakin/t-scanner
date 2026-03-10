<?php

/**
 * Dumps the variable into a local file.
 * The file will be created if it doesn't exist, and its permissions will be set to 0666 (readable and writable by everyone).
 * 
 * @param string $method json, serialize, export, stringify
 * @param bool $append whether to append to the file (true) or overwrite it (false)
 * @param bool $add_space whether to add a newline before the dumped content
 * @return int|bool the number of bytes written to the file, or false on failure
 */
function dump(
    $var,
    string $file = "debug-dump.txt",
    string $method = "json",
    bool $append = true,
    bool $add_space = true,
): int|bool {
    if ($method === "json") {
        if (!is_string($var)) {
            $var = json_encode($var, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
    } else if ($method === "serialize") {
        $var = serialize($var);
    } else if ($method === "export") {
        $var = var_export($var, true);
    } else if ($method === "stringify") {
        $var = (string) $var;
    } else {
        throw new InvalidArgumentException("Invalid method: $method");
    }
    $timestamp = date2("Y-m-d H:i:s.u");
    $var = "[$timestamp]" . PHP_EOL . $var;
    if ($append) {
        $var = PHP_EOL . $var;
    }
    if ($add_space) {
        $var = PHP_EOL . $var;
    }
    $contents = file_put_contents($file, $var, $append ? FILE_APPEND : 0);
    @chmod($file, 0666); // chmod 666 debug-dump.txt
    return $contents;
}
