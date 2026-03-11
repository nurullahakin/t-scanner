<?php

/**
 * Removes the surrounding quotes from a string.
 */
function unquote(string $string): string
{
    $quoteChar = $string[0] ?? null;
    if ($quoteChar === "'" || $quoteChar === '"') {
        if (str_starts_with($string, $quoteChar)) {
            $string = substr($string, 1);
        }
        if (str_ends_with($string, $quoteChar)) {
            $string = substr($string, 0, -1);
        }
    }
    return $string;
}
