<?php

namespace Core;

class Mail
{
    public static function send(string $to, string $subject, string $html): bool
    {
        $mailConfig = require __DIR__ . '/../config/mail.php';
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . $mailConfig['from']['name'] . ' <' . $mailConfig['from']['address'] . '>',
            'Reply-To: ' . $mailConfig['from']['address'],
        ];
        return mail($to, $subject, $html, implode("\r\n", $headers));
    }
}
