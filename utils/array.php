<?php

/**
 * Groups an array of associative arrays by a specified key.
 * If an item is missing the specified key, it will be grouped under a fallback group.
 *
 * @param array $array The input array to group.
 * @param string $key The key to group by.
 * @param string|null $missing_key_group Optional group name for items with a missing key. Defaults to 'undefined' if not provided.
 * @param callable|null $item_transformer Optional transformer function to apply to each item before grouping.
 * @return array The grouped array.
 */
function array_group_by(
    array $array,
    string|callable $key,
    string $missing_key_group = "undefined",
    ?callable $item_transformer = null,
    bool $preserve_keys = true,
): array {
    $result = [];
    $is_key_callable = is_callable($key);
    $is_assoc = !array_is_list($array);
    foreach ($array as $array_key => $item) {
        $transformed = $item;
        if ($item_transformer) {
            $transformed = $item_transformer($item);
        }
        $group_key = null;
        if ($is_key_callable) {
            $group_key = $key($item, $array_key);
        } else if (isset($item[$key])) {
            $group_key = $item[$key];
        }
        $group_key ??= $missing_key_group;
        if ($is_assoc && $preserve_keys) {
            $result[$group_key][$array_key] = $transformed;
        } else {
            $result[$group_key][] = $transformed;
        }
    }
    return $result;
}
