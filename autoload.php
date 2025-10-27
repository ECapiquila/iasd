<?php
spl_autoload_register(function ($class) {
    $prefixes = [
        'Core\\' => __DIR__ . '/core/',
        'App\\Controllers\\' => __DIR__ . '/app/controllers/',
        'App\\Models\\' => __DIR__ . '/app/models/',
        'App\\Policies\\' => __DIR__ . '/app/policies/',
    ];
    foreach ($prefixes as $prefix => $baseDir) {
        if (str_starts_with($class, $prefix)) {
            $relative = substr($class, strlen($prefix));
            $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
            if (file_exists($file)) {
                require_once $file;
            }
        }
    }
});
require_once __DIR__ . '/helpers/str.php';
require_once __DIR__ . '/helpers/date.php';
require_once __DIR__ . '/helpers/money.php';
require_once __DIR__ . '/helpers/upload.php';
