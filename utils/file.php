<?php

function getFiles(string $dirPath, string|array|null $exts = null, bool $groupByExtension = false): array
{
    if (is_string($exts)) {
        $exts = [$exts];
    }
    $exts ??= [];

    $files = [];
    $rii = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dirPath, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($rii as $file) {
        if ($file->isDir()) {
            continue;
        }
        if (empty($exts) || in_array($file->getExtension(), $exts, true)) {
            if ($groupByExtension) {
                $files[$file->getExtension()][] = $file->getPathname();
            } else {
                $files[] = $file->getPathname();
            }
        }
    }
    // Sort files to achieve folders-first, depth-first order similar to UI
    if ($groupByExtension) {
        foreach ($files as &$group) {
            usort($group, function ($a, $b) {
                // Count directory depth
                $aDepth = substr_count($a, DIRECTORY_SEPARATOR);
                $bDepth = substr_count($b, DIRECTORY_SEPARATOR);
                // Primary sort: deeper paths (folders) first
                if ($aDepth !== $bDepth) {
                    return $bDepth - $aDepth;
                }
                // Secondary sort: alphabetical
                return strcasecmp($a, $b);
            });
        }
        unset($group);
    } else {
        usort($files, function ($a, $b) {
            // Count directory depth
            $aDepth = substr_count($a, DIRECTORY_SEPARATOR);
            $bDepth = substr_count($b, DIRECTORY_SEPARATOR);
            // Primary sort: deeper paths (folders) first
            if ($aDepth !== $bDepth) {
                return $bDepth - $aDepth;
            }
            // Secondary sort: alphabetical
            return strcasecmp($a, $b);
        });
    }
    return $files;
}
