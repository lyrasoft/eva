<?php

declare(strict_types=1);

use App\Tests\TestApp;
use Windwalker\Core\CliServer\CliServerRuntime;
use Windwalker\Core\Runtime\Runtime;
use Windwalker\Core\Testing\TestAppRegistry;

$root = dirname(__DIR__);

if (!is_file($root . '/vendor/autoload.php')) {
    exit('Please run `composer install` First.');
}

require $root . '/vendor/autoload.php';
require_once $root . '/etc/define.php';

// Prepare environment variables start.
// --------------------------------------------------

// --------------------------------------------------
// Prepare environment variables end.

// Some environment will miss SCRIPT_NAME, we need to set it to make them works.
$_SERVER['SCRIPT_NAME'] = '/index.php';

Runtime::boot($root, $root, debug: false);
CliServerRuntime::boot('test', []);
Runtime::loadConfig($root . '/etc/runtime.config.php');

$container = Runtime::getContainer();
$container->options->lazy = true;

$config = require $root . '/etc/app/main.config.php';
unset($config['error'], $config['whoops']);

$app = TestApp::createInstance($container->createChild(), $config);

// Provide some core services for tests.
TestAppRegistry::use($app);
