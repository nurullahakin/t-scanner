<?php

function removeJsonComments(string $jsonContent): string
{
    // Remove single-line comments (//...)
    $jsonContent = preg_replace('/\/\/.*$/m', '', $jsonContent);
    // Remove multi-line comments (/*...*/)
    $jsonContent = preg_replace('/\/\*[\s\S]*?\*\//', '', $jsonContent);
    return $jsonContent;
}
