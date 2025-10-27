<?php

declare(strict_types=1);

function format_kz($value): string
{
    return 'Kz ' . number_format((float)$value, 2, ',', '.');
}
