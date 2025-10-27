<?php

declare(strict_types=1);

function str_slug(string $string): string
{
    $string = iconv('UTF-8', 'ASCII//TRANSLIT', $string);
    $string = preg_replace('~[^\pL\d]+~u', '-', $string);
    $string = trim($string, '-');
    $string = preg_replace('~[^-\w]+~', '', $string);
    return strtolower($string ?: 'n-a');
}

function str_limit(string $string, int $limit = 50, string $end = '...'): string
{
    return mb_strlen($string) > $limit ? mb_substr($string, 0, $limit) . $end : $string;
}
