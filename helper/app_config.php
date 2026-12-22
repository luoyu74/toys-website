<?php
function app_config(string $key, string $default = ''): string
{
    static $local = null;
    if ($local === null) {
        $path = __DIR__ . '/../config/local.php';
        $local = is_file($path) ? require $path : [];
        if (!is_array($local)) {
            throw new RuntimeException('config/local.php must return an array.');
        }
    }
    $environment = getenv($key);
    return $environment !== false ? $environment : (string) ($local[$key] ?? $default);
}
