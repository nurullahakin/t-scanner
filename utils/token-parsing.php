<?php

function nameTokenKeys(string|array $token): string|array
{
    if (is_string($token)) {
        return $token;
    }
    if (array_key_exists("id", $token)) {
        return $token;
    }
    return [
        "id" => $token[0],
        "name" => token_name($token[0]),
        "text" => $token[1],
        "line" => $token[2],
    ];
}

function nameTokensKeys(array $tokens): array
{
    return array_map("nameTokenKeys", $tokens);
}

function getTokenList(): array
{
    static $tokenNames = null;
    if ($tokenNames === null) {
        $constants = get_defined_constants(true);
        $tokenConstants = array_filter(
            $constants["tokenizer"] ?? [],
            function ($key) {
                return strpos($key, "T_") === 0;
            },
            ARRAY_FILTER_USE_KEY,
        );
        $tokenNames = array_flip($tokenConstants);
        ksort($tokenNames);
    }
    return $tokenNames;
}
