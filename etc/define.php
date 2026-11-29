<?php

declare(strict_types=1);

use Symfony\Component\Dotenv\Dotenv;

define('WINDWALKER_ROOT', dirname(__DIR__));
const WINDWALKER_BIN = WINDWALKER_ROOT . DIRECTORY_SEPARATOR . 'bin';
const WINDWALKER_ETC = WINDWALKER_ROOT . DIRECTORY_SEPARATOR . 'etc';
const WINDWALKER_LOGS = WINDWALKER_ROOT . DIRECTORY_SEPARATOR . 'logs';
const WINDWALKER_ROUTES = WINDWALKER_ROOT . DIRECTORY_SEPARATOR . 'routes';
const WINDWALKER_RESOURCES = WINDWALKER_ROOT . DIRECTORY_SEPARATOR . 'resources';
const WINDWALKER_SOURCE = WINDWALKER_ROOT . DIRECTORY_SEPARATOR . 'src';
const WINDWALKER_VIEWS = WINDWALKER_ROOT . DIRECTORY_SEPARATOR . 'views';
const WINDWALKER_VENDOR = WINDWALKER_ROOT . DIRECTORY_SEPARATOR . 'vendor';
const WINDWALKER_PUBLIC = WINDWALKER_ROOT . DIRECTORY_SEPARATOR . 'www';
const WINDWALKER_SERVERS = WINDWALKER_ROOT . DIRECTORY_SEPARATOR . 'servers';

const WINDWALKER_MIGRATIONS = WINDWALKER_RESOURCES . DIRECTORY_SEPARATOR . 'migrations';
const WINDWALKER_SEEDERS    = WINDWALKER_RESOURCES . DIRECTORY_SEPARATOR . 'seeders';
const WINDWALKER_LANGUAGES  = WINDWALKER_RESOURCES . DIRECTORY_SEPARATOR . 'languages';

$dotenv = new Dotenv();

// Use load() so real env vars (docker / CLI) take priority over .env files.
// Later .env files can still override earlier ones.
foreach (['.env.base', '.env', '.env.local'] as $file) {
    if (is_file($path = WINDWALKER_ROOT . '/' . $file)) {
        $dotenv->load($path);
    }
}

$appEnv = $_ENV['APP_ENV'] ?? $_SERVER['APP_ENV'] ?? (getenv('APP_ENV') ?: 'prod');

foreach (['.env.' . $appEnv, '.env.' . $appEnv . '.local'] as $file) {
    if (is_file($path = WINDWALKER_ROOT . '/' . $file)) {
        $dotenv->load($path);
    }
}

define('WINDWALKER_DEBUG', (bool) env('APP_DEBUG'));
define('WINDWALKER_CACHE', env('CACHE_PATH') ?? WINDWALKER_ROOT . DIRECTORY_SEPARATOR . 'cache');
define('WINDWALKER_TEMP', env('TEMP_PATH') ?? WINDWALKER_ROOT . DIRECTORY_SEPARATOR . 'tmp');
