<?php

function findFunctionCallsViaToken($content, $functionNames)
{
    $tokens = token_get_all($content);
    $calls = [];
    $tokenCount = count($tokens);
    for ($i = 0; $i < $tokenCount; $i++) {
        if (is_array($tokens[$i]) && $tokens[$i][0] === T_STRING && in_array($tokens[$i][1], $functionNames, true)) {
            // Check if the next non-whitespace token is an opening parenthesis
            $j = $i + 1;
            while ($j < $tokenCount && (is_array($tokens[$j]) && in_array($tokens[$j][0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true))) {
                $j++;
            }
            if ($j < $tokenCount && is_string($tokens[$j]) && $tokens[$j] === '(') {
                // Extract everything between the parentheses
                $parenLevel = 1;
                $argsTokens = [];
                $k = $j + 1;
                while ($k < $tokenCount && $parenLevel > 0) {
                    if (is_string($tokens[$k])) {
                        if ($tokens[$k] === '(') {
                            $parenLevel++;
                        } elseif ($tokens[$k] === ')') {
                            $parenLevel--;
                            if ($parenLevel === 0) {
                                break;
                            }
                        }
                        if ($parenLevel > 0) {
                            $argsTokens[] = $tokens[$k];
                        }
                    } else {
                        if ($parenLevel > 0) {
                            $argsTokens[] = $tokens[$k][1];
                        }
                    }
                    $k++;
                }
                $argsExpr = trim(implode('', $argsTokens));
                $calls[] = [
                    "function" => $tokens[$i][1],
                    "argsExpr" => $argsExpr,
                    "line" => $tokens[$i][2] ?? null,
                ];
            }
        }
    }
    return $calls;
}

function findFunctionCallsViaRegex($content, $functionNames)
{
    $calls = [];
    foreach ($functionNames as $functionName) {
        $pattern = '/
            (?<!->)
            (?<!::)
            (?<!\.)
            (?<!new\s)
            (?<!function\s)
            \b' . preg_quote($functionName, '/') . '\s*
            \(                         # opening
                (
                    (?:                # argument expression
                        [^()]+         # non-parens
                        |
                        \( (?1) \)     # recursive
                    )*
                )
            \)
        /xs';
        if (preg_match_all($pattern, $content, $matches, PREG_OFFSET_CAPTURE)) {
            foreach ($matches[1] as $match) {

                $calls[] = [
                    "function" => $functionName,
                    "argsExpr" => trim($match[0]),
                    "line" => null
                ];
            }
        }
    }
    return $calls;
}

function isSingleTranslationString($str)
{
    return preg_match('/^["\'`].*["\'`]$/', $str);
}
