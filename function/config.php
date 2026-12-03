<?php
/**
 * Centralized Environment & Configuration Loader
 */
if (!function_exists('gp_load_env')) {
    function gp_load_env(string $path): void
    {
        if (!is_readable($path)) {
            return;
        }
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            $pos = strpos($line, '=');
            if ($pos === false) {
                continue;
            }
            $key = trim(substr($line, 0, $pos));
            $val = trim(substr($line, $pos + 1));
            if (strlen($val) >= 2 && (($val[0] === '"' && $val[-1] === '"') || ($val[0] === "'" && $val[-1] === "'"))) {
                $val = substr($val, 1, -1);
            }
            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $val;
            }
        }
    }
}

if (!function_exists('gp_env')) {
    function gp_env(string $key, $default = null)
    {
        if (array_key_exists($key, $_ENV)) {
            return $_ENV[$key];
        }
        $val = getenv($key);
        return ($val !== false) ? $val : $default;
    }
}

gp_load_env(dirname(__DIR__) . '/.env');

if (PHP_SAPI !== 'cli' && strtolower((string)gp_env('APP_DEBUG', 'false')) !== 'true') {
    @ini_set('display_errors', '0');
    @ini_set('display_startup_errors', '0');
}
