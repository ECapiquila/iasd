<?php

declare(strict_types=1);

date_default_timezone_set('Africa/Luanda');

function format_date_pt(string $date, string $format = 'd \d\e F \d\e Y'): string
{
    $timestamp = strtotime($date);
    $formatter = new IntlDateFormatter('pt_AO', IntlDateFormatter::LONG, IntlDateFormatter::SHORT);
    $formatter->setPattern($format);
    return $formatter->format($timestamp);
}

function is_birthday_today(string $birthday): bool
{
    $date = date('m-d', strtotime($birthday));
    return $date === date('m-d');
}
