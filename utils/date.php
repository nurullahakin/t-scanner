<?php

/**
 * Supports U and u/v format characters.
 * - U : seconds since the Unix Epoch
 * - u : microseconds
 * - v : milliseconds
 */
function date2(string $format, ?float $timestamp = null): string
{
    $timestamp = $timestamp ?? microtime(true);
    $dt = DateTime::createFromFormat("U.u", sprintf("%.6F", $timestamp));
    return $dt->format($format);
}
