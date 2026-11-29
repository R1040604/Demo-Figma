<?php

declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $prefix = 'Figma\\';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = __DIR__ . '/classes/Figma/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});
